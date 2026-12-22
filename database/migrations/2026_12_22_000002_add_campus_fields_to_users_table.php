<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('department_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('role', 20)->default('student')->after('password');
            $table->string('student_code', 32)->nullable()->unique()->after('role');
            $table->string('phone', 30)->nullable()->after('student_code');
            $table->date('joined_at')->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('joined_at');
            $table->text('bio')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('department_id');
            $table->dropUnique(['student_code']);
            $table->dropColumn([
                'role',
                'student_code',
                'phone',
                'joined_at',
                'is_active',
                'bio',
            ]);
        });
    }
};
