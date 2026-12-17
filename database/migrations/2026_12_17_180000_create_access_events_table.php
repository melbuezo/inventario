<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_events', function (Blueprint $table) {
            $table->id();
            $table->boolean('successful');
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->ipAddress('ip')->nullable()->index();
            $table->string('reference', 16)->nullable();
            $table->unsignedInteger('attempts')->nullable();
            $table->dateTime('occurred_at');
            $table->index(['successful', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_events');
    }
};
