<?php

/**
 * MIGRATION: Create favorites pivot table
 * 
 * This creates the junction/pivot table for many-to-many relationship
 * between users and comps.
 * 
 * Key concepts for exam:
 * - Pivot tables connect two tables in many-to-many relationships
 * - Foreign keys with cascade delete
 * - Unique constraints to prevent duplicates
 * - Migration up() and down() methods
 * 
 * Run with: php artisan migrate
 * Rollback with: php artisan migrate:rollback
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migration (create table)
     * 
     * This method runs when you execute: php artisan migrate
     */
    public function up()
    {
        Schema::create('favorites', function (Blueprint $table) {
            // Primary key (auto-incrementing ID)
            $table->id();
            
            // Foreign key to users table
            // constrained() automatically references 'users.id'
            // onDelete('cascade') means: if user is deleted, delete their favorites too
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Foreign key to comps table
            // onDelete('cascade') means: if comp is deleted, delete all favorites of it
            $table->foreignId('comp_id')->constrained()->onDelete('cascade');
            
            // Timestamps: created_at and updated_at (Laravel automatically manages these)
            $table->timestamps();
            
            // Unique constraint: prevents same user from favoriting same comp twice
            // ['user_id', 'comp_id'] means the combination must be unique
            $table->unique(['user_id', 'comp_id']);
        });
    }

    /**
     * Reverse the migration (drop table)
     * 
     * This method runs when you execute: php artisan migrate:rollback
     */
    public function down()
    {
        // Drop the favorites table (undoes the migration)
        Schema::dropIfExists('favorites');
    }
};