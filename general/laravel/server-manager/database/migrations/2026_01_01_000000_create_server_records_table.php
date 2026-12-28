<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('server_records', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->text('ip_address');
            $table->text('region');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_records');
    }
};
