<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medicine_stock_records', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->decimal('quantity', 12, 2);
            $table->date('expires_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_stock_records');
    }
};
