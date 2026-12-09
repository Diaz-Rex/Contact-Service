<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_urls', function (Blueprint $table) {
            $table->id();
            $table->string('linkName')->unique();
        });

        Schema::create('authority', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('linkName_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('linkName_id')->references('id')->on('table_urls')->onDelete('cascade');
            $table->unique(['user_id', 'linkName_id']);
        });

        DB::table('table_urls')->insert(['linkName' => 'superadmin']);
    }

    public function down(): void
    {
        Schema::dropIfExists('authority');
        Schema::dropIfExists('table_urls');
    }
};
