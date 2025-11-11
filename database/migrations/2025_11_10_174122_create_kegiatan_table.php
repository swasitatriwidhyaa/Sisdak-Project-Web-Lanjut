<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKegiatanTable extends Migration {
    public function up(){
        Schema::create('kegiatan', function (Blueprint $table){
            $table->id();
            $table->string('nama');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->foreignId('ormawa_id')->constrained('ormawas')->onDelete('cascade');
            $table->foreignId('jenis_id')->constrained('jenis_kegiatan')->onDelete('cascade');
            $table->enum('status',['menunggu','disetujui','ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('kegiatan');
    }
}
