<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('match_records', function (Blueprint $table) {
            $table->id();
            $table->text('home');
            $table->text('away');
            $table->date('played_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_records');
    }
};
