<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\Rating;
use App\Models\UnlockedDocument;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentsView extends Component
{
    #[Locked]
    public int $id;

    public int|string|null $rating = null;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $document = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('document_types', 'document_types.id', '=', 'documents.document_type')
            ->join('semesters', 'semesters.id', '=', 'documents.semester')
            ->select(
                'documents.id',
                'documents.title',
                'documents.description',
                'documents.credits',
                'documents.user',
                'documents.approved',
                'documents.rejected',
                'documents.hidden',
                'documents.created_at',
                'modules.id as module_id',
                'modules.title as module',
                'semesters.title_de as semester_de',
                'semesters.title_en as semester_en',
                'document_types.title_de as doctype_de',
                'document_types.title_en as doctype_en',
            )
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->first();

        abort_if(! $document || (! $document->isAvailable() && $document->user !== auth()->id()), 404);

        $unlocked = false;
        $unlockedCount = UnlockedDocument::where('document', $this->id)->where('user', auth()->id())->count();
        if ($unlockedCount > 0) {
            $unlocked = true;
        }

        $hasRated = true;
        $ratingsCount = Rating::where('document', $this->id)->where('user', auth()->id())->count();
        if ($ratingsCount === 0) {
            $hasRated = false;
        }

        $user = User::where('id', $document->user)->where('visibility_public', true)
            ->select('name')
            ->first();

        return view('livewire.documents.documents-view', [
            'document' => $document,
            'user' => $user,
            'unlocked' => $unlocked,
            'hasRated' => $hasRated,
        ]);
    }

    public function unlockDocument(): void
    {
        DB::transaction(function (): void {
            // The lock serializes parallel requests of the same user
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $document = Document::findOrFail($this->id);

            if (! $document->isAvailable()
                || $document->user === $user->id
                || $user->credits < $document->credits
                || $this->isUnlockedBy($user)) {
                return;
            }

            UnlockedDocument::create([
                'document' => $document->id,
                'user' => $user->id,
            ]);
            $user->decrement('credits', $document->credits);
            $document->increment('downloads');
        }, attempts: 3);
    }

    public function downloadDocument(): ?StreamedResponse
    {
        $document = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('files', 'files.document', '=', 'documents.id')
            ->select(
                'documents.title',
                'documents.user',
                'documents.approved',
                'documents.rejected',
                'documents.hidden',
                'files.filename',
                'modules.title as module'
            )
            ->firstOrFail();

        $user = User::findOrFail(auth()->id());

        if ($user->id === $document->user
            || Gate::allows('editor')
            || ($document->isAvailable() && $this->isUnlockedBy($user))) {
            $filename = Document::downloadName($document->module.'_'.$document->title);

            return Storage::download('documents/'.$document->filename, $filename);
        }

        // TODO Toast Error
        return null;
    }

    public function sendRating(): void
    {
        $this->validate(['rating' => 'required|integer|between:1,5']);

        DB::transaction(function (): void {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $document = Document::findOrFail($this->id);

            if (! $document->isAvailable()
                || $document->user === $user->id
                || ! $this->isUnlockedBy($user)
                || Rating::where('document', $document->id)->where('user', $user->id)->exists()) {
                return;
            }

            Rating::create([
                'document' => $document->id,
                'rating' => (int) $this->rating,
                'user' => $user->id,
            ]);

            $user->increment('credits', 0.1);

            if ((int) $this->rating >= 3) {
                User::findOrFail($document->user)->increment('credits', 0.2);
            }
        }, attempts: 3);
    }

    private function isUnlockedBy(User $user): bool
    {
        return UnlockedDocument::where('document', $this->id)->where('user', $user->id)->exists();
    }
}
