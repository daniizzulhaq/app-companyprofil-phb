<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advantages', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 50)->default('sparkles');
            foreach (['id', 'en', 'zh'] as $l) {
                $table->string("title_{$l}")->nullable();
                $table->text("description_{$l}")->nullable();
            }
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advantages');
    }
};
