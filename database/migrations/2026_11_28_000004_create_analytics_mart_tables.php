<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fact_occupancy', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('period', 7);
            $table->unsignedInteger('rooms_total')->default(0);
            $table->unsignedInteger('rooms_occupied')->default(0);
            $table->decimal('occupancy_rate', 5, 2)->default(0);
            $table->timestamp('computed_at')->nullable();

            $table->unique(['property_id', 'period']);
        });

        Schema::create('fact_revenue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('period', 7);
            $table->decimal('revenue', 14, 2)->default(0);
            $table->decimal('expenses', 14, 2)->default(0);
            $table->decimal('profit', 14, 2)->default(0);
            $table->timestamp('computed_at')->nullable();

            $table->unique(['property_id', 'period']);
        });

        Schema::create('fact_receivables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('period', 7);
            $table->decimal('billed', 14, 2)->default(0);
            $table->decimal('paid', 14, 2)->default(0);
            $table->decimal('outstanding', 14, 2)->default(0);
            $table->timestamp('computed_at')->nullable();

            $table->unique(['property_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fact_receivables');
        Schema::dropIfExists('fact_revenue');
        Schema::dropIfExists('fact_occupancy');
    }
};
