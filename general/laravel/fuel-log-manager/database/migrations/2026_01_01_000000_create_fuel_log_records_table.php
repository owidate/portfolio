<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fuel_log_records', function (Blueprint $table) {
            $table->id();
            $table->text('plate');
            $table->decimal('liters', 12, 2);
            $table->date('filled_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_log_records');
    }
};
