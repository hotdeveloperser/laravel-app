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
        Schema::create('support_requests', function (Blueprint $table) {

            $table->id();

            // Хто створив заявку
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Тип звернення
            $table->string('type'); 
            // courier | restaurant | payment | problem

            // Заголовок
            $table->string('title');

            // Повний опис
            $table->text('message');

            // Статус обробки
            $table->string('status')->default('new');
            // new | in_progress | approved | rejected | closed

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_requests');
    }
};
