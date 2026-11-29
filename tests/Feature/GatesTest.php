<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Gate;

beforeEach(function (): void {
    config([
        'auth.groups.admin' => 'admin',
        'auth.groups.editor' => 'fsr-ei, fsr-ia',
        'auth.groups.student' => 'student,sgis',
    ]);
});

function userInGroups(string ...$groups): User
{
    $user = new User;
    $user->groups = json_encode($groups) ?: '[]';

    return $user;
}

it('grants roles hierarchically based on OIDC groups', function (array $groups, bool $admin, bool $editor, bool $student): void {
    $user = userInGroups(...$groups);

    expect(Gate::forUser($user)->allows('admin'))->toBe($admin)
        ->and(Gate::forUser($user)->allows('editor'))->toBe($editor)
        ->and(Gate::forUser($user)->allows('student'))->toBe($student);
})->with([
    'admin' => [['admin'], true, true, true],
    'editor (whitespace in config is trimmed)' => [['fsr-ia'], false, true, true],
    'student' => [['sgis'], false, false, true],
    'unknown group' => [['other'], false, false, false],
    'no groups' => [[], false, false, false],
]);

it('does not grant a role whose group list is empty', function (): void {
    config(['auth.groups.editor' => '']);

    expect(Gate::forUser(userInGroups(''))->allows('editor'))->toBeFalse();
});
