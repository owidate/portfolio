<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('deal_records', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->decimal('value', 12, 2);
            $table->text('stage');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deal_records');
    }
};
