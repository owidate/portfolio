<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('income_records', function (Blueprint $table) {
            $table->id();
            $table->text('source');
            $table->decimal('amount', 12, 2);
            $table->date('received_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('income_records');
    }
};
