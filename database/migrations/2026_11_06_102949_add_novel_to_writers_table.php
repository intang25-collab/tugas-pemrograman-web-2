<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('writers', 'novel')) {
            Schema::table('writers', function (Blueprint $table) {
                $table->text('novel')->nullable();
            });  
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('writers', 'novel')) {
            Schema::table('writers', function (Blueprint $table) {
                $table->dropColumn('novel');
            });
        }
    }
};