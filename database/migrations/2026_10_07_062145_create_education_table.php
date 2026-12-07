<?php

use App\Constants\AppConstants;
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
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->enum('degree', AppConstants::DEGREE);
            $table->unsignedInteger('start_month')->nullable();
            $table->unsignedInteger('start_year');
            $table->unsignedInteger('end_month')->nullable();
            $table->unsignedInteger('end_year');
            $table->decimal('cgpa', 3, 2)->default(0.00);
            $table->enum('verification_status', AppConstants::VERIFICATION_STATUS)->default(AppConstants::VERIFICATION_STATUS['PENDING']);
            $table->timestamps();
            $table->foreignId('programme_id')->constrained('programmes')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
