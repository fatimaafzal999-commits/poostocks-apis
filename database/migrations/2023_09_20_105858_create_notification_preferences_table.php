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
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->boolean('mentions')->default(1);
            $table->boolean('upvotes_posts')->default(1);
            $table->boolean('upvotes_comments')->default(1);
            $table->boolean('replies_comments')->default(1);
            $table->boolean('activity_comments')->default(1);
            $table->boolean('activity_threads')->default(1);
            $table->boolean('activity_chat_posts')->default(1);
            $table->boolean('new_followers')->default(1);
            $table->boolean('posts_you_follow')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
