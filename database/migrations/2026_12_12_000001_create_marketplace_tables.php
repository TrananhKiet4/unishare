<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('school', 150)->nullable();
        });

        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->text('description');
            $table->string('category', 32);
            $table->string('region', 100);
            $table->string('condition', 32);
            $table->string('type', 16);
            $table->unsignedInteger('price')->nullable();
            $table->string('rental_unit', 8)->nullable();
            $table->string('swap_for', 200)->nullable();
            $table->json('images');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->index(['closed_at', 'created_at']);
            $table->index(['category', 'closed_at']);
            $table->index(['type', 'closed_at']);
        });

        Schema::create('saved_listings', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['user_id', 'listing_id']);
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('last_message_at');
            $table->timestamps();
            $table->unique(['listing_id', 'buyer_id']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['conversation_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('saved_listings');
        Schema::dropIfExists('listings');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('school'));
    }
};
