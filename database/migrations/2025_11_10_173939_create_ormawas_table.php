<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrmawasTable extends Migration {
    public function up(){
        Schema::create('ormawas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('kontak')->nullable();
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('ormawas');
    }
}
