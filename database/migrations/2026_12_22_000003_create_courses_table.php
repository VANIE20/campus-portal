<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 20)->unique();
            $table->string('title', 160);
            $table->unsignedTinyInteger('credits')->default(3);
            $table->unsignedSmallInteger('capacity')->default(30);
            $table->string('level', 20)->default('undergraduate');
            $table->date('start_date');
            $table->boolean('is_published')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
