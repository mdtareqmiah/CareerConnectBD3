<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->string('location')->nullable()->after('headline');
            $table->string('phone')->nullable()->after('location');
            $table->string('email')->nullable()->after('phone');
            $table->text('education')->nullable()->after('experience');
            $table->text('certifications')->nullable()->after('education');
            $table->string('portfolio_url')->nullable()->after('certifications');
        });
    }

    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->dropColumn(['location', 'phone', 'email', 'education', 'certifications', 'portfolio_url']);
        });
    }
};
