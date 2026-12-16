@extends('layouts.app')
@section('title', 'Detail '.$jadwal->nama_kereta)
@section('content')
<div class="mb-3"><a href="{{ route('projects') }}" class="text-decoration-none">← Kembali ke Projects</a></div>
<article class="card overflow-hidden">
  <div class="row g-0">
    <div class="col-lg-6"><img src="{{ asset('uploads/'.$jadwal->gambar) }}" alt="Kereta {{ $jadwal->nama_kereta }}" class="w-100 h-100" style="min-height:300px;max-height:440px;object-fit:cover"></div>
    <div class="col-lg-6 p-4 p-lg-5 d-flex flex-column justify-content-center">
      <div class="small fw-bold text-uppercase text-primary mb-2">Detail Jadwal · ID {{ $jadwal->id_jadwal }}</div>
      <h1 class="display-6 fw-bold mb-2">{{ $jadwal->nama_kereta }}</h1>
      <p class="lead text-secondary mb-4">{{ $jadwal->stasiun_awal }} <span aria-hidden="true">→</span> {{ $jadwal->stasiun_tujuan }}</p>
      <div class="row g-3">
        <div class="col-sm-6"><div class="p-3 rounded-3" style="background:#f3f6fb"><div class="small text-secondary">Stasiun Awal</div><strong>{{ $jadwal->stasiun_awal }}</strong></div></div>
        <div class="col-sm-6"><div class="p-3 rounded-3" style="background:#f3f6fb"><div class="small text-secondary">Stasiun Tujuan</div><strong>{{ $jadwal->stasiun_tujuan }}</strong></div></div>
        <div class="col-sm-6"><div class="p-3 rounded-3" style="background:#f3f6fb"><div class="small text-secondary">Waktu Keberangkatan</div><strong>{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</strong></div></div>
        <div class="col-sm-6"><div class="p-3 rounded-3" style="background:#f3f6fb"><div class="small text-secondary">Waktu Kedatangan</div><strong>{{ substr($jadwal->waktu_kedatangan, 0, 5) }}</strong></div></div>
      </div>
      <a href="{{ route('projects') }}" class="btn btn-primary align-self-start mt-4 px-4">Kembali ke Projects</a>
    </div>
  </div>
</article>
@endsection
