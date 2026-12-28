<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('packing_item_records', function (Blueprint $table) {
            $table->id();
            $table->text('item');
            $table->decimal('quantity', 12, 2);
            $table->text('category');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packing_item_records');
    }
};
