<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('meal_records', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->decimal('calories', 12, 2);
            $table->date('eaten_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_records');
    }
};
