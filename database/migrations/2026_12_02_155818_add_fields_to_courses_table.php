<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('code')->nullable()->after('id');
            $table->decimal('biaya', 10, 2)->nullable()->after('description');
            $table->integer('kuota')->nullable()->after('biaya');
            $table->date('mulai')->nullable()->after('kuota');
            $table->enum('status', ['Open', 'Draft'])->default('Draft')->after('mulai');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['code', 'biaya', 'kuota', 'mulai', 'status']);
        });
    }
};