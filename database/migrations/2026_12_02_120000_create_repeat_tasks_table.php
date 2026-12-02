<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repeat_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->string('cadence');
            $table->date('last_done')->nullable();
            $table->date('next_on')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repeat_tasks');
    }
};
