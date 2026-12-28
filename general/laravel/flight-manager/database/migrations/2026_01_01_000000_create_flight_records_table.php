<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flight_records', function (Blueprint $table) {
            $table->id();
            $table->text('code');
            $table->text('destination');
            $table->date('departs_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flight_records');
    }
};
