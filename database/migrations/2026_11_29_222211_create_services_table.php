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
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('supplier_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('service_categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price_amount', 10, 2)->nullable();
            $table->enum('price_type', ['fixed', 'quote'])->default('quote');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'suspended'])->default('draft')->index();
            $table->text('rejection_reason')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->index(['status', 'category_id']);
            $table->index(['supplier_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
