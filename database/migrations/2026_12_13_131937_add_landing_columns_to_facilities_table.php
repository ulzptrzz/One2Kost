<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            if (! Schema::hasColumn('facilities', 'description')) {
                $table->text('description')->nullable()->after('category');
            }

            if (! Schema::hasColumn('facilities', 'show_on_landing')) {
                $table->boolean('show_on_landing')->default(false)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            if (Schema::hasColumn('facilities', 'show_on_landing')) {
                $table->dropColumn('show_on_landing');
            }

            if (Schema::hasColumn('facilities', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
