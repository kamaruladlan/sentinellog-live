<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 20)->nullable()->unique(); // e.g. INC-2026-0001, set after insert
            $table->string('title', 150);
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->enum('severity', ['Low', 'Medium', 'High', 'Critical']);
            $table->enum('status', ['Open', 'Investigating', 'Resolved', 'Closed'])->default('Open');
            $table->string('affected_asset', 100);
            $table->date('date_detected');
            $table->text('description');
            $table->text('action_taken')->nullable();
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['status', 'severity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
