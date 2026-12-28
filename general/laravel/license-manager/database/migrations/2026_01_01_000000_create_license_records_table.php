<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('license_records', function (Blueprint $table) {
            $table->id();
            $table->text('product');
            $table->text('license_key');
            $table->date('expires_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('license_records');
    }
};
