<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('score_records', function (Blueprint $table) {
            $table->id();
            $table->text('player');
            $table->decimal('points', 12, 2);
            $table->date('scored_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_records');
    }
};
