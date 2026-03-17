<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrSchema extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id('region_id');
            $table->string('region_name', 25);
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->char('country_id', 2)->primary();
            $table->string('country_name', 40);
            $table->unsignedBigInteger('region_id');

            $table->foreign('region_id')->references('region_id')->on('regions')->cascadeOnDelete();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id('location_id');
            $table->string('street_address', 40)->nullable();
            $table->string('postal_code', 12)->nullable();
            $table->string('city', 30);
            $table->string('state_province', 25)->nullable();
            $table->char('country_id', 2);

            $table->foreign('country_id')->references('country_id')->on('countries')->cascadeOnDelete();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id('department_id');
            $table->string('department_name', 30);
            $table->unsignedBigInteger('location_id')->nullable();

            $table->foreign('location_id')->references('location_id')->on('locations')->nullOnDelete();
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id('job_id');
            $table->string('job_title', 35);
            $table->decimal('min_salary', 8, 2)->nullable();
            $table->decimal('max_salary', 8, 2)->nullable();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id('employee_id');
            $table->string('first_name', 20)->nullable();
            $table->string('last_name', 25);
            $table->string('email', 100)->unique();
            $table->string('phone_number', 20)->nullable();
            $table->date('hire_date');
            $table->unsignedBigInteger('job_id');
            $table->decimal('salary', 8, 2);
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();

            $table->foreign('job_id')->references('job_id')->on('jobs')->cascadeOnDelete();
            $table->foreign('manager_id')->references('employee_id')->on('employees')->nullOnDelete();
            $table->foreign('department_id')->references('department_id')->on('departments')->nullOnDelete();
        });

        Schema::create('dependents', function (Blueprint $table) {
            $table->id('dependent_id');
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('relationship', 25);
            $table->unsignedBigInteger('employee_id');

            $table->foreign('employee_id')->references('employee_id')->on('employees')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dependents');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('regions');
    }
}