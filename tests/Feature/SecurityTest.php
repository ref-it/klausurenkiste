<?php

declare(strict_types=1);

use App\Enums\ReviewStatus;
use App\Http\Middleware\RequireRecentOidcLogin;
use App\Livewire\Admin\Users;
use App\Livewire\Documents\DocumentsCheck;
use App\Livewire\Documents\DocumentsCheckChanges;
use App\Livewire\Documents\DocumentsEdit;
use App\Livewire\Documents\DocumentsView;
use App\Livewire\Documents\MyPendingChanges;
use App\Livewire\FileUpload;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\EditedDocument;
use App\Models\Faculty;
use App\Models\File;
use App\Models\Module;
use App\Models\OidcSession;
use App\Models\Rating;
use App\Models\Semester;
use App\Models\UnlockedDocument;
use App\Models\User;
use App\Support\FileMetadata;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Livewire\Livewire;
use SocialiteProviders\Manager\OAuth2\User as OidcUser;
use SocialiteProviders\OpenIDConnect\Provider;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\withHeader;
use function Pest\Laravel\withoutVite;
use function Pest\Laravel\withSession;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    withoutVite();
    config([
        'auth.groups.admin' => 'admin',
        'auth.groups.editor' => 'editor',
        'auth.groups.student' => 'student',
        'auth.oidc_max_age' => 60,
    ]);
    Storage::fake('local');
    Faculty::create(['title_de' => 'F', 'title_en' => 'F']);
    Module::create(['title' => 'M', 'faculty' => 1]);
    Semester::create(['title_de' => 'S', 'title_en' => 'S']);
    DocumentType::create(['title_de' => 'T', 'title_en' => 'T', 'default_credits' => 1]);
});

/** @param array<string, mixed> $attributes */
function makeUser(string $name, string $group = 'student', array $attributes = []): User
{
    return User::create([
        'name' => $name,
        'email' => $name.'@example.com',
        'username' => $name,
        'firstname' => $name,
        'lastname' => $name,
        'oidc_sub' => 'sub-'.$name,
        'groups' => json_encode([$group]),
        'credits' => 0,
        ...$attributes,
    ])->refresh();
}

/** @param array<string, mixed> $attributes */
function makeDocument(User $owner, array $attributes = []): Document
{
    $document = Document::create([
        'title' => 'Doc',
        'description' => '<p>text</p>',
        'module' => 1,
        'semester' => 1,
        'document_type' => 1,
        'user' => $owner->id,
        'credits' => 1,
        'approved' => true,
        ...$attributes,
    ]);
    File::create(['document' => $document->id, 'filename' => 'f.pdf', 'mimetype' => 'application/pdf']);
    Storage::put('documents/f.pdf', 'content');

    return $document->refresh();
}

/** @param array<string, mixed> $claims */
function fakeOidcLogin(array $claims): void
{
    $user = (new OidcUser)->setRaw($claims)->map(['name' => 'Name', 'email' => $claims['email'] ?? null]);
    $user->token = 't';
    $user->refreshToken = 't';
    $user->accessTokenResponseBody = ['id_token' => 'id'];

    $provider = Mockery::mock(Provider::class);
    $provider->shouldReceive('user')->andReturn($user);
    Socialite::shouldReceive('driver')->andReturn($provider);
}

const XSS = '<p x-init="alert(1)" onclick="alert(2)">ok</p><img src=x onerror=alert(3)><script>alert(4)</script><a href="javascript:alert(5)">link</a>';

it('sanitizes descriptions, including rows stored before', function (): void {
    $document = makeDocument(makeUser('owner'));
    DB::table('documents')->where('id', $document->id)->update(['description' => XSS]);
    EditedDocument::create(['document' => $document->id, 'title' => 'T', 'description' => 'x', 'module' => 1, 'semester' => 1, 'document_type' => 1, 'user' => 1]);
    DB::table('edited_documents')->update(['description' => XSS]);

    actingAs(makeUser('ed', 'editor'));

    foreach (["/documents/{$document->id}", "/documents/{$document->id}/check-changes"] as $url) {
        get($url)->assertOk()->assertSeeHtml('<p>ok</p>')->assertDontSeeHtml('alert(');
    }
});

it('keeps the formatting of the editor', function (): void {
    $html = '<p><strong>a</strong> <em>b</em> <u>c</u> <s>d</s> x<sup>2</sup> y<sub>1</sub></p><ul><li><p>e</p></li></ul><ol><li><p>f</p></li></ol>';

    expect(makeDocument(makeUser('owner'), ['description' => $html])->description)->toBe($html);
});

it('only accepts one valid rating per unlocked document', function (): void {
    $owner = makeUser('owner');
    $student = makeUser('student');
    $document = makeDocument($owner);
    $component = Livewire::actingAs($student)->test(DocumentsView::class, ['id' => $document->id]);

    $component->set('rating', 5)->call('sendRating');
    expect(Rating::count())->toBe(0);

    UnlockedDocument::create(['document' => $document->id, 'user' => $student->id]);

    foreach ([0, 6, 1000000, null] as $invalid) {
        $component->set('rating', $invalid)->call('sendRating');
        expect($component->errors()->has('rating'))->toBeTrue('accepted: '.var_export($invalid, true));
    }

    $component->set('rating', 5)->call('sendRating')->call('sendRating')->assertHasNoErrors();

    expect(Rating::count())->toBe(1)
        ->and((float) $student->refresh()->credits)->toEqualWithDelta(0.1, 0.0001)
        ->and((float) $owner->refresh()->credits)->toEqualWithDelta(0.2, 0.0001);
});

it('charges only once for unlocking', function (): void {
    $student = makeUser('student', attributes: ['credits' => 3]);
    $document = makeDocument(makeUser('owner'));

    Livewire::actingAs($student)->test(DocumentsView::class, ['id' => $document->id])
        ->call('unlockDocument')
        ->call('unlockDocument');

    expect((float) $student->refresh()->credits)->toBe(2.0)
        ->and(UnlockedDocument::count())->toBe(1)
        ->and($document->refresh()->downloads)->toBe(1);
});

it('does not unlock without enough credits', function (): void {
    Livewire::actingAs(makeUser('student'))
        ->test(DocumentsView::class, ['id' => makeDocument(makeUser('owner'))->id])
        ->call('unlockDocument');

    expect(UnlockedDocument::count())->toBe(0);
});

it('enforces uniqueness in the database', function (): void {
    makeDocument(makeUser('owner'));
    UnlockedDocument::create(['document' => 1, 'user' => 1]);

    expect(fn () => UnlockedDocument::create(['document' => 1, 'user' => 1]))
        ->toThrow(UniqueConstraintViolationException::class);
});

it('removes duplicates when adding the unique indexes', function (): void {
    makeDocument(makeUser('owner'));
    makeUser('student');
    $migration = require database_path('migrations/2026_12_30_000001_add_unique_indexes_to_ratings_and_unlocked_documents.php');
    // The foreign keys use the unique indexes
    $foreignKeys = require database_path('migrations/2026_12_30_000004_add_foreign_keys.php');
    $foreignKeys->down();
    $migration->down();
    foreach ([[1, 1, 5], [1, 1, 1], [1, 2, 3]] as [$document, $user, $rating]) {
        Rating::create(['document' => $document, 'user' => $user, 'rating' => $rating]);
    }

    $migration->up();
    $foreignKeys->up();

    expect(Rating::orderBy('id')->pluck('id')->all())->toBe([1, 3]);
});

it('blocks documents that are rejected or hidden after approval', function (string $column): void {
    $owner = makeUser('owner');
    $student = makeUser('student', attributes: ['credits' => 5]);
    $document = makeDocument($owner);
    UnlockedDocument::create(['document' => $document->id, 'user' => $student->id]);
    $open = Livewire::actingAs($student)->test(DocumentsView::class, ['id' => $document->id]);

    DB::table('documents')->update([$column => true]);

    $download = $open->instance();
    expect($download)->toBeInstanceOf(DocumentsView::class)
        ->and($download instanceof DocumentsView ? $download->downloadDocument() : false)->toBeNull();
    actingAs($student)->get('/documents/'.$document->id)->assertNotFound();
    actingAs($owner)->get('/documents/'.$document->id)->assertOk();
})->with(['rejected', 'hidden']);

it('grants credits once and stores the corrections of the editor', function (): void {
    $owner = makeUser('owner');
    $document = makeDocument($owner, ['approved' => false, 'credits' => 5]);
    $check = fn () => Livewire::actingAs(User::where('username', 'ed')->first() ?? makeUser('ed', 'editor'))
        ->test(DocumentsCheck::class, ['id' => $document->id]);

    $check()->set('title', 'Fixed')->set('description', '<p>clean</p>')->call('approve')->assertHasNoErrors();
    $check()->call('reject');
    expect($document->refresh()->isAvailable())->toBeFalse();
    $check()->call('approve');

    $document->refresh();
    expect($document->title)->toBe('Fixed')
        ->and($document->description)->toBe('<p>clean</p>')
        ->and($document->isAvailable())->toBeTrue()
        ->and((float) $owner->refresh()->credits)->toBe(5.0);
});

it('does not let editors approve their own documents', function (): void {
    $editor = makeUser('ed', 'editor');
    $document = makeDocument($editor, ['approved' => false]);

    Livewire::actingAs($editor)->test(DocumentsCheck::class, ['id' => $document->id])->call('approve')->assertForbidden();

    expect((bool) $document->refresh()->approved)->toBeFalse();
});

it('anonymizes users completely', function (): void {
    $users = [makeUser('a', attributes: ['avatar' => 'https://example.com/a.png']), makeUser('b')];
    $component = Livewire::actingAs(makeUser('root', 'admin'))->test(Users::class);

    foreach ($users as $user) {
        DB::table('sessions')->insert(['id' => 's'.$user->id, 'user_id' => $user->id, 'payload' => '', 'last_activity' => 0]);
        OidcSession::create(['user_id' => $user->id, 'sub' => 'x', 'session_id' => 's'.$user->id]);
        $component->call('anonymizeUser', $user->id);

        $user->refresh();
        expect($user->oidc_sub)->toBeNull()
            ->and($user->avatar)->toBeNull()
            ->and($user->email)->toEndWith('@deleted.invalid');
    }

    expect(DB::table('sessions')->count())->toBe(0)->and(OidcSession::count())->toBe(0);
});

it('links accounts without sub only if username and email match', function (string $email, bool $linked): void {
    $legacy = makeUser('legacy', attributes: ['oidc_sub' => null]);
    fakeOidcLogin(['sub' => 'new', 'preferred_username' => 'legacy', 'given_name' => 'A', 'family_name' => 'B', 'email' => $email]);

    get('/auth/callback')->assertRedirect('/');

    assertAuthenticated();
    expect($legacy->refresh()->oidc_sub === 'new')->toBe($linked);
})->with([['legacy@example.com', true], ['other@example.com', false]]);

it('only logs out via POST and never redirects to other sites', function (): void {
    actingAs(makeUser('student'));

    get('/auth/logout')->assertMethodNotAllowed();
    withHeader('referer', 'https://evil.example/x')->post('/auth/logout')->assertRedirect(url('/'));
    assertGuest();
});

it('keeps local previous urls', function (): void {
    actingAs(makeUser('student'))
        ->withHeader('referer', url('/modules'))->post('/auth/logout')->assertRedirect(url('/modules'));
});

it('sends users through the provider again after the maximum age', function (): void {
    actingAs(makeUser('student'));
    $at = fn (int $minutes): array => [RequireRecentOidcLogin::SESSION_KEY => now()->subMinutes($minutes)->getTimestamp()];

    withSession($at(59))->get('/profile')->assertOk();
    withSession($at(61))->get('/profile')->assertRedirect(route('login'));
    withSession($at(61))->get('/profile', ['X-Livewire-Navigate' => '1'])->assertOk()->assertSeeHtml('window.location.replace');
    withSession($at(121))->post('/auth/logout')->assertRedirect();
});

it('validates edits and uploads', function (): void {
    $owner = makeUser('owner');

    Livewire::actingAs($owner)->test(DocumentsEdit::class, ['id' => makeDocument($owner)->id])
        ->set('title', '')->set('module', 99)->set('semester', 99)->set('documentType', 99)
        ->call('save')->assertHasErrors(['title', 'module', 'semester', 'documentType']);
    expect(EditedDocument::count())->toBe(0);

    Livewire::actingAs($owner)->test(FileUpload::class)
        ->set('credits', -5)->set('module', 99)
        ->call('save')->assertHasErrors(['credits', 'module']);
});

it('stores uploads and strips their metadata', function (): void {
    Process::fake();

    Livewire::actingAs(makeUser('owner'))->test(FileUpload::class)
        ->set('title', 'T')->set('description', '<p>d</p>')
        ->set('module', 1)->set('semester', 1)->set('documentType', 1)->set('terms', true)
        ->set('file', UploadedFile::fake()->image('a.jpg'))
        ->call('save')->assertHasNoErrors();

    Process::assertRan(fn ($process): bool => in_array('-all=', (array) $process->command, true));
    Storage::assertExists('documents/'.File::firstOrFail()->filename);
});

it('removes metadata with exiftool', function (): void {
    $path = sys_get_temp_dir().'/'.uniqid('meta').'.jpg';
    file_put_contents($path, UploadedFile::fake()->image('a.jpg')->getContent());

    try {
        Process::run(['exiftool', '-Artist=Jane Doe', '-Orientation#=6', '-overwrite_original', $path])->throw();
        expect(FileMetadata::strip($path))->toBeTrue()
            ->and(Process::run(['exiftool', '-s3', '-Artist', $path])->output())->toBe('')
            ->and(trim(Process::run(['exiftool', '-s3', '-n', '-Orientation', $path])->output()))->toBe('6');
    } finally {
        Illuminate\Support\Facades\File::delete($path);
    }
})->skip(fn (): bool => Process::run(['which', 'exiftool'])->failed(), 'exiftool is not installed');

it('downloads documents with slashes in the title', function (string $component): void {
    $document = makeDocument(makeUser('owner'), ['title' => 'WS 23/24 \ B']);

    Livewire::actingAs(makeUser('ed', 'editor'))->test($component, ['id' => $document->id])
        ->call('downloadDocument')
        ->assertFileDownloaded('m_ws-23-24---b');
})->with([DocumentsView::class, DocumentsCheck::class]);

/** @param array<string, mixed> $attributes */
function makeEdit(Document $document, array $attributes = []): EditedDocument
{
    return EditedDocument::create([
        'document' => $document->id,
        'title' => 'New',
        'description' => '<p>new</p>',
        'module' => 2,
        'semester' => 2,
        'document_type' => 2,
        'user' => $document->user,
        ...$attributes,
    ]);
}

it('applies approved changes and discards rejected ones, one at a time', function (): void {
    Module::create(['title' => 'M2', 'faculty' => 1]);
    Semester::create(['title_de' => 'S2', 'title_en' => 'S2']);
    DocumentType::create(['title_de' => 'T2', 'title_en' => 'T2', 'default_credits' => 1]);
    $document = makeDocument(makeUser('owner'));
    makeEdit($document);
    $second = makeEdit($document, ['title' => 'Unwanted']);
    $editor = makeUser('ed', 'editor');
    $review = fn () => Livewire::actingAs($editor)->test(DocumentsCheckChanges::class, ['id' => $document->id]);

    $review()->assertSee('S2')->call('approve')->assertRedirect('/review/edited');

    expect($document->refresh()->only(['title', 'description', 'module', 'semester', 'document_type']))->toBe([
        'title' => 'New', 'description' => '<p>new</p>', 'module' => 2, 'semester' => 2, 'document_type' => 2,
    ])->and(EditedDocument::query()->pending()->pluck('id')->all())->toBe([$second->id]);

    $review()->assertSee('Unwanted')->call('reject')->assertRedirect('/review/edited');

    expect($document->refresh()->title)->toBe('New')
        ->and(EditedDocument::orderBy('id')->pluck('status')->all())->toBe([ReviewStatus::Approved, ReviewStatus::Rejected]);

    actingAs($editor)->get("/documents/{$document->id}/check-changes")->assertNotFound();
});

it('keeps only the id token, in the session, and uses it for the logout', function (): void {
    expect(array_filter(Schema::getColumnListing('users'), fn (string $column): bool => str_contains($column, 'oidc') && str_contains($column, 'token')))->toBe([]);

    $user = (new OidcUser)->setRaw(['sub' => 's', 'preferred_username' => 'n', 'given_name' => 'A', 'family_name' => 'B'])
        ->map(['name' => 'N', 'email' => 'n@example.com']);
    $user->token = 'secret-access';
    $user->refreshToken = 'secret-refresh';
    $user->accessTokenResponseBody = ['id_token' => 'the-id-token'];
    $provider = Mockery::mock(Provider::class);
    $provider->shouldReceive('user')->andReturn($user);
    $provider->shouldReceive('logout')->once()->with('the-id-token', Mockery::type('string'))->andReturn(redirect('https://idp.example/logout'));
    Socialite::shouldReceive('driver')->andReturn($provider);

    get('/auth/callback')->assertSessionHas('oidc_id_token', 'the-id-token');
    expect(json_encode(session()->all()))->not->toContain('secret-');

    post('/auth/logout')->assertRedirect('https://idp.example/logout')->assertSessionMissing('oidc_id_token');
    assertGuest();
});

it('keeps one pending change per user and continues editing it', function (): void {
    $owner = makeUser('owner');
    // Different IDs for the document and the change
    makeDocument($owner);
    $document = makeDocument($owner);
    $edit = fn () => Livewire::actingAs($owner)->test(DocumentsEdit::class, ['id' => $document->id]);

    $edit()->assertSet('hasPendingChange', false)->set('title', 'First')->call('save')->assertRedirect('/profile/documents/my/changes');

    $review = Livewire::actingAs(makeUser('ed', 'editor'))->test(DocumentsCheckChanges::class, ['id' => $document->id]);

    $edit()->assertSet('hasPendingChange', true)->assertSet('title', 'First')->set('title', 'Second')->call('save');

    actingAs(User::where('username', 'ed')->firstOrFail());
    $review->call('approve')->assertNotFound();

    expect(EditedDocument::pluck('title')->all())->toBe(['Second'])
        ->and($document->refresh()->title)->toBe('Doc');

    actingAs($owner)->get('/profile/documents/my/changes')->assertOk()
        ->assertSee('Second')
        ->assertSee(route('documents.edit', ['id' => $document->id]))
        ->assertSee(route('documents.view', ['id' => $document->id]));
    actingAs($owner)->get('/profile/documents/my')->assertOk();
    actingAs(User::where('username', 'ed')->firstOrFail())->get('/review/edited')->assertOk()->assertSee('Second');
});

it('lets users withdraw only their own pending changes', function (): void {
    $owner = makeUser('owner');
    $edit = makeEdit(makeDocument($owner), ['module' => 1, 'semester' => 1, 'document_type' => 1]);

    Livewire::actingAs(makeUser('other'))->test(MyPendingChanges::class)->call('withdraw', $edit->id)->call('dismiss', $edit->id);
    Livewire::actingAs($owner)->test(MyPendingChanges::class)->call('dismiss', $edit->id);
    expect(EditedDocument::count())->toBe(1);

    Livewire::actingAs($owner)->test(MyPendingChanges::class)
        ->assertSee(__('documents.withdraw'))
        ->call('withdraw', $edit->id)
        ->assertDontSee('New');
    expect(EditedDocument::count())->toBe(0);
});

it('shows the result of a review until it is dismissed', function (string $action, string $label): void {
    $owner = makeUser('owner');
    $document = makeDocument($owner);
    $edit = makeEdit($document, ['module' => 1, 'semester' => 1, 'document_type' => 1]);

    $editor = makeUser('ed', 'editor');
    Livewire::actingAs($editor)->test(DocumentsCheckChanges::class, ['id' => $document->id])->call($action);
    actingAs($editor)->get('/review/edited')->assertOk()->assertDontSee('/check-changes');

    Livewire::actingAs($owner)->test(DocumentsEdit::class, ['id' => $document->id])->assertSet('hasPendingChange', false);

    $list = Livewire::actingAs($owner)->test(MyPendingChanges::class)
        ->assertSee(__($label))
        ->assertDontSee(__('documents.withdraw'))
        ->call('withdraw', $edit->id);
    expect(EditedDocument::count())->toBe(1);

    $list->call('dismiss', $edit->id);
    expect(EditedDocument::count())->toBe(0);
})->with([['approve', 'documents.approved'], ['reject', 'documents.rejected']]);
