<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusTable extends Migration
{
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Menu (e.g., Nasi Ayam Geprek)
            $table->string('code')->unique(); // Kode Menu Unik (e.g., MNU-001)
            $table->string('category'); // Kategori (e.g., Modern, Tradisional)
            $table->integer('price'); // Harga per porsi
            $table->text('description')->nullable(); // Deskripsi Menu
            $table->string('image')->nullable(); // Path untuk Foto Menu
            $table->string('nutrition_file')->nullable(); // Path untuk File Nilai Gizi
            $table->string('status')->default('Published'); // Status: Published/Draft/Habis
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('menus');
    }
}