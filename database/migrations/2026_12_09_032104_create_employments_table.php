<?php

use App\Constants\AppConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employments', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('company_email');
            $table->string('company_phone');
            $table->string('job_title');
            $table->string('department');
            $table->text('address');
            $table->string('contact_person_name');
            $table->string('contact_person_email');
            $table->string('contact_person_phone');
            $table->text('job_description');
            $table->enum('sector', array_values(AppConstants::SECTOR));
            $table->enum('employment_type', array_values(AppConstants::EMPLOYMENT_TYPE));
            $table->unsignedInteger('start_month');
            $table->unsignedInteger('start_year');
            $table->unsignedInteger('end_month')->nullable();
            $table->unsignedInteger('end_year')->nullable();
            $table->timestamps();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employments');
    }
};
