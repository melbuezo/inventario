<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('purchases', 'invoice')) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->dropColumn('invoice');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('purchases', 'invoice')) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('invoice')->nullable();
            });
        }
    }
};
