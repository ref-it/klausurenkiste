<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array TABLES = ['ratings', 'unlocked_documents'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (self::TABLES as $name) {
            // Keep the oldest row of each document/user pair
            $keep = DB::table($name)->selectRaw('MIN(id) as id')->groupBy('document', 'user')->pluck('id')->flip();

            DB::table($name)->select('id')->orderBy('id')->pluck('id')
                ->reject(fn ($id): bool => $keep->has($id))
                ->chunk(500)
                ->each(fn ($ids) => DB::table($name)->whereIn('id', $ids->all())->delete());

            Schema::table($name, function (Blueprint $table) {
                $table->unique(['document', 'user']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropUnique(['document', 'user']);
            });
        }
    }
};
