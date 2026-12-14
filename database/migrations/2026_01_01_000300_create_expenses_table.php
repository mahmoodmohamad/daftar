<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 160);
            $table->decimal('amount', 12, 2);
            $table->char('currency', 3)->default('EGP');
            $table->date('spent_at');
            $table->string('payment_method', 40)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('household_request_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'spent_at']);
            $table->index(['user_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
