<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('infaq', function (Blueprint $table) {
            $table->string('snap_token')->nullable()->after('kode_pembayaran');
            $table->string('redirect_url', 500)->nullable()->after('snap_token');
        });
    }

    public function down(): void
    {
        Schema::table('infaq', function (Blueprint $table) {
            $table->dropColumn(['snap_token', 'redirect_url']);
        });
    }
};
