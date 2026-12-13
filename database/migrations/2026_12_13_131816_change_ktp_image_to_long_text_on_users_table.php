<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'ktp_image')) {
                $table->longText('ktp_image')->nullable()->change();
            } else {
                $table->longText('ktp_image')->nullable()->after('id_card_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'ktp_image')) {
                $table->string('ktp_image')->nullable()->change();
            }
        });
    }
};
