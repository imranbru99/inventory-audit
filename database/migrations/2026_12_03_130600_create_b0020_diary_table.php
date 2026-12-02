<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0020_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->date('happened_on')->nullable();
            $table->string('witness_name');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->text('diary_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0020_diary');
    }
};
