@extends('layouts.app')
@section('title', 'Jadwal Perjalanan')
@section('content')
<section id="experience" class="home-intro text-center">
  <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-4 text-md-start">
    <img class="intro-avatar" src="{{ asset('uploads/gambar-kereta/foto-contact.png') }}" alt="Foto perjalanan di Candi Borobudur">
    <div class="intro-copy">
      <div class="eyebrow mb-2">PERJALANAN ANDA DIMULAI DI SINI</div>
      <h1 class="mb-2">Jadwal Kereta Api</h1>
      <p class="text-secondary mb-3">Temukan perjalanan yang sesuai dan rencanakan perjalanan Anda dengan mudah.</p>
      <a class="btn btn-primary px-4" href="#projects">Lihat Jadwal <span aria-hidden="true">→</span></a>
    </div>
  </div>
  <div class="search-panel mt-4">
    <form method="GET" action="{{ route('beranda') }}" class="row g-2">
      <div class="col"><input class="form-control form-control-lg border-0" name="cari" value="{{ $cari }}" placeholder="Cari nama kereta atau stasiun..."></div>
      <div class="col-auto"><button class="btn btn-primary btn-lg px-4">Cari Jadwal</button></div>
      @if($cari)<div class="col-auto"><a class="btn btn-light btn-lg" href="{{ route('beranda') }}">Reset</a></div>@endif
    </form>
  </div>
</section>

<section id="projects" class="mt-4">
  <div class="section-heading"><div><div class="small fw-bold text-uppercase text-primary mb-1">Informasi perjalanan</div><h2 class="h3 mb-0">Daftar Jadwal</h2></div><span class="badge rounded-pill text-bg-light px-3 py-2">{{ $jadwals->count() }} jadwal</span></div>
  <div class="table-wrap bg-white overflow-hidden"><div class="table-responsive"><table class="table mb-0 align-middle"><thead><tr><th>ID Jadwal</th><th>Gambar</th><th>Nama Kereta</th><th>Stasiun Awal</th><th>Stasiun Tujuan</th><th>Keberangkatan</th><th>Kedatangan</th></tr></thead><tbody>
  @forelse ($jadwals as $jadwal)
  <tr><td>{{ $jadwal->id_jadwal }}</td><td><img class="train-thumb" src="{{ asset('uploads/'.$jadwal->gambar) }}" alt="Kereta {{ $jadwal->nama_kereta }}"></td><td class="fw-semibold">{{ $jadwal->nama_kereta }}</td><td>{{ $jadwal->stasiun_awal }}</td><td>{{ $jadwal->stasiun_tujuan }}</td><td><span class="badge rounded-pill text-bg-primary-subtle text-primary px-3 py-2">{{ substr($jadwal->waktu_keberangkatan,0,5) }}</span></td><td>{{ substr($jadwal->waktu_kedatangan,0,5) }}</td></tr>
  @empty<tr><td colspan="7" class="text-center py-5 text-secondary">Belum ada jadwal yang cocok.</td></tr>@endforelse
  </tbody></table></div></div>
</section>
<section id="about" class="card p-4 mt-4">
  <div class="small fw-bold text-uppercase text-primary mb-1">About</div>
  <h2 class="h4 fw-bold">Tentang Haris Railways</h2>
  <p class="text-secondary mb-0">Haris Railways membantu melihat informasi perjalanan kereta melalui jadwal keberangkatan, kedatangan, dan stasiun tujuan dalam satu halaman.</p>
</section>
@endsection
