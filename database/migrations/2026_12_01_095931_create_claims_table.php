<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number')->unique();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('admission_date');
            $table->date('discharge_date');
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignId('process_stage_id')->constrained('process_stages')->restrictOnDelete();
            $table->boolean('is_transmitted')->default(false);
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('discharge_date');
            $table->index('is_transmitted');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};