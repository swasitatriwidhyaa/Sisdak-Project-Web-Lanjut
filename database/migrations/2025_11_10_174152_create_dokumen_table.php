<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDokumenTable extends Migration {
    public function up(){
        Schema::create('dokumen', function (Blueprint $table){
            $table->id();
            $table->string('nama');
            $table->string('file_path');
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('dokumen');
    }
}
