<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

/** One row in every table, all with the id 1 except the reviewing user (2). */
beforeEach(function (): void {
    foreach (['faculties', 'semesters'] as $table) {
        DB::table($table)->insert(['id' => 1, 'title_de' => 'T', 'title_en' => 'T']);
    }
    DB::table('document_types')->insert(['id' => 1, 'title_de' => 'T', 'title_en' => 'T', 'default_credits' => 1]);
    foreach ([1, 2] as $id) {
        DB::table('users')->insert(['id' => $id, 'name' => 'N', 'email' => $id.'@example.com', 'username' => 'n', 'firstname' => 'N', 'lastname' => 'N', 'groups' => '[]']);
    }
    DB::table('modules')->insert(['id' => 1, 'title' => 'M', 'faculty' => 1]);
    $document = ['title' => 'D', 'description' => 'd', 'module' => 1, 'semester' => 1, 'document_type' => 1];
    DB::table('documents')->insert([...$document, 'id' => 1, 'user' => 1, 'credits' => 1]);
    DB::table('files')->insert(['document' => 1, 'filename' => 'f', 'mimetype' => 'm']);
    DB::table('ratings')->insert(['document' => 1, 'user' => 2, 'rating' => 5]);
    DB::table('unlocked_documents')->insert(['document' => 1, 'user' => 2]);
    DB::table('edited_documents')->insert([...$document, 'document' => 1, 'user' => 2]);
});

const DEPENDENT_TABLES = ['ratings', 'unlocked_documents', 'edited_documents'];

it('does not delete rows that are still in use', function (string $table): void {
    expect(fn () => DB::table($table)->where('id', 1)->delete())->toThrow(QueryException::class);
})->with(['faculties', 'modules', 'semesters', 'document_types', 'users']);

it('deletes dependent rows', function (string $table, int $id, array $emptied): void {
    DB::table($table)->where('id', $id)->delete();

    foreach ($emptied as $name) {
        expect(DB::table($name)->count())->toBe(0);
    }
})->with([
    'of a document' => ['documents', 1, ['files', ...DEPENDENT_TABLES]],
    'of a user without documents' => ['users', 2, DEPENDENT_TABLES],
]);

it('rejects references to missing rows', function (): void {
    expect(fn () => DB::table('documents')->update(['module' => 99]))->toThrow(QueryException::class);
});

it('names orphaned rows and changes nothing', function (): void {
    $migration = require database_path('migrations/2026_12_30_000004_add_foreign_keys.php');
    $migration->down();
    DB::table('documents')->update(['module' => 99]);

    expect(fn () => $migration->up())->toThrow(RuntimeException::class, 'documents.module: 1 row(s) without a match in modules (id 1)');

    DB::table('documents')->update(['module' => 1]);
    $migration->up();
    expect(DB::table('documents')->count())->toBe(1)->and(DB::table('ratings')->count())->toBe(1);
});
