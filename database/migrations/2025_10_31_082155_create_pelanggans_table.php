<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('pelanggans', function (Blueprint $table) {
        $table->id();
        $table->string('nama', 100)->nullable(false);
        $table->text('alamat')->nullable(false);
        $table->string('email', 100)->unique()->nullable(false);
        $table->string('no_telepon', 20)->nullable(false);
        $table->timestamps();
    });
}
};