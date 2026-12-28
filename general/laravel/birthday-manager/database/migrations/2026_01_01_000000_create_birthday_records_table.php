<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('birthday_records', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->date('date');
            $table->text('gift_idea');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birthday_records');
    }
};
