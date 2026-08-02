<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // PK = id
            $table->string('name');
            $table->text('synopsis')->nullable();
            $table->text('passage')->nullable();
            $table->text('review')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->string('cover')->nullable();
            $table->timestamps(); // created_at e updated_at

            // Chave estrangeira padronizada
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Unique composto (nome do livro + usuário)
            $table->unique(['name', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};