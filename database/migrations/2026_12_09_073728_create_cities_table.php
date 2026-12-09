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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('province_id')->constrained();  //kolom id, auto increment, primary key
            $table->string('code', 10)->unique();    //kolom code, panjang maksimal 10 karakter, harus unik
            $table->string('name', 100);              //kolom name, panjang maksimal 100 karakter        //kolom province_id, foreign key ke tabel provinces              //jika data di tabel provinces dihapus, maka data di tabel cities tidak bisa dihapus
            $table->timestamps();                    //kolom created_at dan updated_at, otomatis diisi oleh Laravel
            $table->softDeletes();                   //kolom deleted_at, otomatis diisi oleh Laravel
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
