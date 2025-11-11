@extends('layouts.app')
@section('title','Dashboard - SISDAK')
@section('page_title','Dashboard')

@section('content')
<div class="row gy-3">
  <div class="col-12">
    <div class="card card-blue p-4">
      <h3>Sistem Digitalisasi Administrasi ORMAWA FMIPA Unila</h3>
      <p>Platform terintegrasi untuk mengelola administrasi dan agenda kegiatan organisasi mahasiswa.</p>
      <a href="#" class="btn btn-light btn-sm">+ Tambah Kegiatan</a>
      <a href="#" class="btn btn-outline-light btn-sm">Lihat Kalender</a>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3">
      <div>Total Kegiatan</div>
      <h4>{{ $totals['total_kegiatan'] }}</h4>
      <small class="text-success">12% dari bulan lalu</small>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div>Menunggu Verifikasi</div>
      <h4>{{ $totals['menunggu'] }}</h4>
      <small class="text-danger">5% dari bulan lalu</small>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div>Disetujui</div>
      <h4>{{ $totals['disetujui'] }}</h4>
      <small class="text-success">20% dari bulan lalu</small>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div>ORMAWA Aktif</div>
      <h4>{{ $totals['ormawa_aktif'] }}</h4>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card p-3">
      <div class="d-flex justify-content-between">
        <h5>Kegiatan Terbaru</h5>
        <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
      </div>
      <hr>
      @foreach($keg_terbaru as $k)
        <div class="mb-3">
          <strong>{{ $k->nama }}</strong>
          <div class="small text-muted">{{ $k->tanggal_mulai->format('d F Y') ?? $k->tanggal_mulai }}</div>
          <div class="badge bg-warning text-dark">{{ ucfirst($k->status) }}</div>
          <p class="small">{{ optional($k->ormawa)->nama }}</p>
        </div>
      @endforeach
      @if($keg_terbaru->isEmpty())
        <p class="text-muted">Belum ada kegiatan</p>
      @endif
    </div>
  </div>

  <div class="col-md-4">
    <div class="card p-3">
      <h5>Kalender Kegiatan</h5>
      <!-- placeholder kalender sederhana -->
      <div id="calendar" class="mt-3">
        <div class="border p-3 text-center text-muted">[Kalender - integrasikan FullCalendar / Google Calendar API]</div>
      </div>
    </div>
  </div>
</div>
@endsection
