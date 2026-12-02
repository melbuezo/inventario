<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('customers', 'contract')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropUnique(['contract']);
                $table->dropColumn('contract');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('customers', 'contract')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('contract')->nullable()->unique();
            });
        }
    }
};
