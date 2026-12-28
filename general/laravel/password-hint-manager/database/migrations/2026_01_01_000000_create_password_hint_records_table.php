<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('password_hint_records', function (Blueprint $table) {
            $table->id();
            $table->text('site');
            $table->text('username');
            $table->text('hint');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_hint_records');
    }
};
