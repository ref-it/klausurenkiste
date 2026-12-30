<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table => [column => [referenced table, action when it is deleted]]
     */
    private const array FOREIGN_KEYS = [
        'modules' => [
            'faculty' => ['faculties', 'restrict'],
        ],
        'documents' => [
            'module' => ['modules', 'restrict'],
            'semester' => ['semesters', 'restrict'],
            'document_type' => ['document_types', 'restrict'],
            // Users are anonymized, not deleted
            'user' => ['users', 'restrict'],
        ],
        'files' => [
            'document' => ['documents', 'cascade'],
        ],
        'ratings' => [
            'document' => ['documents', 'cascade'],
            'user' => ['users', 'cascade'],
        ],
        'unlocked_documents' => [
            'document' => ['documents', 'cascade'],
            'user' => ['users', 'cascade'],
        ],
        'edited_documents' => [
            'document' => ['documents', 'cascade'],
            'module' => ['modules', 'restrict'],
            'semester' => ['semesters', 'restrict'],
            'document_type' => ['document_types', 'restrict'],
            'user' => ['users', 'cascade'],
        ],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Before any change, as MariaDB cannot roll back schema changes
        $this->abortOnOrphans();

        foreach (self::FOREIGN_KEYS as $name => $columns) {
            // The type has to match the referenced id
            Schema::table($name, function (Blueprint $table) use ($columns) {
                foreach (array_keys($columns) as $column) {
                    $table->unsignedBigInteger($column)->change();
                }
            });

            Schema::table($name, function (Blueprint $table) use ($columns) {
                foreach ($columns as $column => [$references, $onDelete]) {
                    $table->foreign($column)->references('id')->on($references)->onDelete($onDelete);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (array_reverse(self::FOREIGN_KEYS) as $name => $columns) {
            Schema::table($name, function (Blueprint $table) use ($columns) {
                foreach (array_keys($columns) as $column) {
                    $table->dropForeign([$column]);
                }
            });

            Schema::table($name, function (Blueprint $table) use ($columns) {
                foreach (array_keys($columns) as $column) {
                    $table->integer($column)->change();
                }
            });
        }
    }

    private function abortOnOrphans(): void
    {
        $problems = [];

        foreach (self::FOREIGN_KEYS as $table => $columns) {
            foreach ($columns as $column => [$references]) {
                $ids = DB::table($table)
                    ->leftJoin($references.' as referenced', 'referenced.id', '=', $table.'.'.$column)
                    ->whereNull('referenced.id')
                    ->orderBy($table.'.id')
                    ->pluck($table.'.id');

                if ($ids->isNotEmpty()) {
                    $problems[] = sprintf(
                        '%s.%s: %d row(s) without a match in %s (id %s)',
                        $table, $column, $ids->count(), $references, $ids->take(10)->implode(', '),
                    );
                }
            }
        }

        throw_if($problems !== [], RuntimeException::class, "Fix these rows before adding the foreign keys, nothing has been changed:\n".implode("\n", $problems));
    }
};
