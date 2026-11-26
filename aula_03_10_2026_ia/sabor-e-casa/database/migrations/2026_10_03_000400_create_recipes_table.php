<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('description', 600);
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('prep_time')->default(0);
            $table->unsignedSmallInteger('cook_time')->default(0);
            $table->unsignedSmallInteger('total_time')->default(0)->index();
            $table->unsignedTinyInteger('servings')->default(1);
            $table->string('difficulty', 10)->index();
            $table->string('type', 10)->index();
            $table->json('instructions');
            $table->text('tips')->nullable();
            $table->boolean('featured')->default(false)->index();
            $table->boolean('published')->default(false)->index();
            $table->timestamp('published_at')->nullable();
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->unsignedInteger('ratings_count')->default(0);
            $table->unsignedInteger('favorites_count')->default(0);
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Listagens públicas: publicadas ordenadas por data / destaque / popularidade
            $table->index(['published', 'published_at']);
            $table->index(['published', 'featured']);
            $table->index(['published', 'favorites_count']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
