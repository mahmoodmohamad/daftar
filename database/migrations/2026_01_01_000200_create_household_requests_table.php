<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('household_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 160);
            $table->decimal('estimated_amount', 12, 2)->nullable();
            $table->char('currency', 3)->default('EGP');
            $table->string('status', 20)->default('needed');
            $table->string('assignee', 80)->nullable();
            $table->date('needed_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'needed_by']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('household_requests');
    }
};
