<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donation_records', function (Blueprint $table) {
            $table->id();
            $table->text('donor');
            $table->decimal('amount', 12, 2);
            $table->date('given_on');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_records');
    }
};
