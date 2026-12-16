<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20)->default('software'); // ai | software
            $table->string('icon', 50)->default('sparkles');
            foreach (['id', 'en', 'zh'] as $l) {
                $table->string("title_{$l}")->nullable();
                $table->text("description_{$l}")->nullable();
                $table->json("features_{$l}")->nullable();
            }
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'category', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
