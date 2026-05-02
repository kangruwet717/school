<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->year('graduation_year')->nullable();
            $table->string('class_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('current_activity')->nullable();
            $table->longText('message')->nullable();
            $table->string('status')->default('new')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_submissions');
    }
};
