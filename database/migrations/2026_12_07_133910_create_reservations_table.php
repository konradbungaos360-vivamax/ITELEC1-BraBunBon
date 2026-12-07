<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('accommodation_id')
                ->constrained('accommodations')
                ->restrictOnDelete();

            $table->string('reference_no', 50)->unique();
            $table->string('student_name', 150);
            $table->string('email');
            $table->string('contact_number', 20);
            $table->date('move_in_date');

            $table->enum('status', [
                'Pending',
                'Approved',
                'Rejected',
                'Completed',
                'Cancelled'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};