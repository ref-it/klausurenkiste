<?php

declare(strict_types=1);

use App\Models\User;

it('parses the OIDC groups of a user', function (string $groups, array $expected): void {
    $user = new User;
    $user->groups = $groups;

    expect($user->groupList())->toBe($expected);
})->with([
    'list of groups' => ['["admin","student"]', ['admin', 'student']],
    'empty list' => ['[]', []],
    'invalid json' => ['not json', []],
    'non-string entries are dropped' => ['["admin",1,null,["x"]]', ['admin']],
]);

it('checks membership in any of the given groups', function (): void {
    $user = new User;
    $user->groups = '["fsr-ia","student"]';

    expect($user->inAnyGroup(['fsr-ia', 'fsr-ei']))->toBeTrue()
        ->and($user->inAnyGroup(['admin']))->toBeFalse()
        ->and($user->inAnyGroup([]))->toBeFalse();
});
