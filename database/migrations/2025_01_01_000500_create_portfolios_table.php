<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 20)->default('web'); // web | mobile
            $table->string('client')->nullable();
            $table->string('image')->nullable();
            foreach (['id', 'en', 'zh'] as $l) {
                $table->string("title_{$l}")->nullable();
                $table->text("excerpt_{$l}")->nullable();
                $table->longText("description_{$l}")->nullable();
            }
            $table->string('demo_url')->nullable();
            $table->json('technologies')->nullable();
            $table->date('project_date')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('portfolio_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_images');
        Schema::dropIfExists('portfolios');
    }
};
