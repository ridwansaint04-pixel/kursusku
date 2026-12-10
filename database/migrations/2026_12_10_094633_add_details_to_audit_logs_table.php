<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('role')->nullable()->after('user_id');
            $table->string('module')->nullable()->after('action');
            $table->unsignedBigInteger('record_id')->nullable()->after('module');
            $table->string('ip_address', 45)->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'module',
                'record_id',
                'ip_address',
            ]);
        });
    }
};