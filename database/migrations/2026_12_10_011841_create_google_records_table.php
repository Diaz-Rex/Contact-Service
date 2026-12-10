<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('google_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_by')
                ->constrained('users');

            $table->foreignId('companies_id')
                ->constrained('companies');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('address')->nullable();
            $table->string('google_place_id')->nullable();

            $table->dateTime('created_when');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('google_records');
    }
};