<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['oidc_token', 'oidc_refresh_token', 'oidc_id_token']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->longText('oidc_token')->nullable();
            $table->longText('oidc_refresh_token')->nullable();
            $table->longText('oidc_id_token')->nullable();
        });
    }
};
