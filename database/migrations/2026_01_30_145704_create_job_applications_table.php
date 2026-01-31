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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('remote_id')->nullable();
            $table->string('title');
            $table->string('company_name');
            $table->string('location')->nullable();
            $table->string('job_url')->nullable();
            $table->enum('status', ['saved', 'applied', 'interview', 'offer', 'rejected'])->default('saved');
            $table->text('personal_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
