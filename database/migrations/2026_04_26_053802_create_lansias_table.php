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
        Schema::create('lansias', function (Blueprint $table) {
            $table->id();
$table->string('nik');
$table->string('nama');
$table->integer('umur');
$table->text('alamat');
$table->string('desa');
$table->string('kecamatan');
$table->string('kabupaten');
$table->string('provinsi');
$table->double('latitude');
$table->double('longitude');
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lansias');
    }
};
