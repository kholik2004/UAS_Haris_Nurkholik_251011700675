@extends('layouts.app')
@section('title', 'Projects')
@section('content')
<section class="card p-4 p-lg-5 mb-4" style="background:linear-gradient(120deg,#e7f5ff,#f0edff)">
  <div class="small fw-bold text-uppercase text-primary mb-2">Projects</div>
  <h1 class="display-6 fw-bold mb-2">Rute Kereta Pilihan</h1>
  <p class="text-secondary mb-0">Jelajahi perjalanan yang tersedia di Haris Railways.</p>
</section>
<div class="row g-4">
  @forelse($jadwals as $jadwal)
    <div class="col-md-6 col-xl-4">
      <a class="project-card-link" href="{{ route('projects.show', $jadwal) }}" aria-label="Lihat detail {{ $jadwal->nama_kereta }}">
      <article class="card h-100 overflow-hidden project-card">
        <img src="{{ asset('uploads/'.$jadwal->gambar) }}" alt="Kereta {{ $jadwal->nama_kereta }}" style="height:190px;object-fit:cover">
        <div class="card-body p-4">
          <div class="small text-primary fw-semibold mb-2">ID JADWAL {{ $jadwal->id_jadwal }}</div>
          <h2 class="h5 fw-bold">{{ $jadwal->nama_kereta }}</h2>
          <p class="text-secondary mb-3">{{ $jadwal->stasiun_awal }} <span aria-hidden="true">→</span> {{ $jadwal->stasiun_tujuan }}</p>
          <div class="d-flex justify-content-between border-top pt-3 small"><span>Berangkat <strong>{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</strong></span><span>Tiba <strong>{{ substr($jadwal->waktu_kedatangan, 0, 5) }}</strong></span></div>
          <div class="text-primary fw-semibold small mt-3">Lihat detail <span aria-hidden="true">→</span></div>
        </div>
      </article>
      </a>
    </div>
  @empty
    <div class="col-12"><div class="card p-5 text-center text-secondary">Belum ada rute yang dapat ditampilkan.</div></div>
  @endforelse
</div>
@if($jadwals->hasPages())
  <div class="d-flex justify-content-center mt-4">
    {{ $jadwals->onEachSide(1)->links('pagination::bootstrap-5') }}
  </div>
@endif
@endsection
