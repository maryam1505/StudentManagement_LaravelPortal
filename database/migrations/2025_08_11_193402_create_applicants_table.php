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
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('phone_no')->nullable();
            $table->string('cnic')->nullable();
            $table->enum('gender',['M', 'F'])->default('M');
            $table->date('DOB');
            $table->string('gar_name');
            $table->string('gar_cnic');
            $table->string('gar_phone_no');
            $table->string('postal_address');
            $table->string('permanent_address');
            $table->foreignId('board_id')->constrained('boards')->onDelete('cascade');
            $table->integer('t_marks')->notNull();
            $table->integer('o_marks')->notNull();
            $table->foreignId('campus_id')->constrained('campuses')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->foreignId('slot_id')->constrained('slots')->onDelete('cascade');
            $table->enum('status',['approved', 'pending', 'deleted', 'rejected'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
