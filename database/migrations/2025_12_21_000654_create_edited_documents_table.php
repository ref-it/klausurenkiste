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
        Schema::create('edited_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('document');
            $table->string('title');
            $table->longText('description');
            $table->integer('module');
            $table->integer('semester');
            $table->integer('document_type');
            $table->integer('user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('edited_documents');
    }
};
