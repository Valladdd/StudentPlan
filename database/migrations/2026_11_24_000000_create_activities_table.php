<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->string('category', 30);
            $table->text('description')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('due_at')->nullable();
            $table->string('priority', 10)->default('Normal');
            $table->boolean('is_done')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'is_done', 'due_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('activities'); }
};
