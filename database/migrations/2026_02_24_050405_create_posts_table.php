<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * DATABASE SCHEMA DEFINITION
     *
     * Migrations define the structure of database tables.
     * This creates a 'posts' table with columns for storing blog posts.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            // Primary key (unique identifier)
            $table->id();

            // Post data columns
            $table->string('title');        // Post title
            $table->text('content');        // Post content/body
            $table->string('author');       // Post author name

            // Automatic timestamps (created_at, updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migration (rollback)
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

