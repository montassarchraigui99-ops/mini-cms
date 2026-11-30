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
        Schema::create('quotes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained('service_requests')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('price', 10, 2);
            $table->text('description');
            $table->unsignedSmallInteger('duration_days')->nullable();
            $table->date('available_from')->nullable();
            $table->date('valid_until');
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending')->index();
            $table->timestamps();

            $table->unique(['request_id', 'supplier_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
