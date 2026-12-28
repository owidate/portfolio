<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('parking_records', function (Blueprint $table) {
            $table->id();
            $table->text('plate');
            $table->text('slot');
            $table->date('entered_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_records');
    }
};
