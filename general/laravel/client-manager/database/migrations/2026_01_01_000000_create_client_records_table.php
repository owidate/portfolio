<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('client_records', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->text('company');
            $table->text('email');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_records');
    }
};
