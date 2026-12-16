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
        Schema::create('friendships', function (Blueprint $table) {
            $table->id();
            
            // User relationships
            $table->unsignedBigInteger('user_id'); // who sent the request
            $table->unsignedBigInteger('friend_id'); // who received the request
            
            // Status of friendship
            $table->enum('status', ['pending', 'accepted', 'rejected', 'blocked'])
                ->default('pending');
            
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            
            $table->foreign('friend_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            
            // Prevent duplicate friend requests
            $table->unique(['user_id', 'friend_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('friendships');
    }
};
