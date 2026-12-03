<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0768_diary', function (Blueprint $table) {
            $table->id();
            $table->string('location_name');
            $table->boolean('closed_flag')->default(false);
            $table->string('attachment_ref');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->string('next_step');
            $table->dateTime('happened_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0768_diary');
    }
};
