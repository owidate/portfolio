<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exam_records', function (Blueprint $table) {
            $table->id();
            $table->text('subject');
            $table->text('room');
            $table->date('held_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_records');
    }
};
