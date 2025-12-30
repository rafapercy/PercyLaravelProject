<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('borrows', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('post_id')->constrained()->cascadeOnDelete();
    $table->timestamp('borrowed_at')->nullable();
    $table->timestamp('returned_at')->nullable();
    $table->enum('status', ['pending', 'approved', 'returned', 'rejected'])->default('pending'); 
    $table->timestamps();
});

    }


    public function down(): void
    {
        Schema::dropIfExists('borrows');
    }
};
