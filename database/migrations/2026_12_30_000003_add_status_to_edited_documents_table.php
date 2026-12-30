<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('edited_documents', function (Blueprint $table) {
            $table->string('status')->default('pending')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Without the status, reviewed changes would become pending again
        DB::table('edited_documents')->where('status', '!=', 'pending')->delete();

        Schema::table('edited_documents', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
