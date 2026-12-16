@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<section class="admin-dashboard-hero">
  <div class="admin-dashboard-copy">
    <div class="admin-dashboard-eyebrow">PUSAT KONTROL HARIS RAILWAYS</div>
    <h1>Dashboard</h1>
    <p>Selamat datang, Administrator. Kelola jadwal kereta dari satu tempat.</p>
  </div>
  <div class="admin-dashboard-actions">
    <div class="fw-semibold mb-3">{{ now()->format('d/m/Y') }}</div>
    <a class="btn btn-outline-light px-4 py-2" href="{{ route('admin.jadwal.pdf') }}"><span aria-hidden="true">⇩</span> Unduh Laporan PDF</a>
  </div>
</section>

<section class="row g-4 mt-1">
  <div class="col-sm-6 col-xl-3"><a class="card admin-stat-card admin-stat-link" href="{{ route('admin.jadwal.index') }}"><div class="admin-stat-icon" style="background:#fff0f1;color:#d42643">▤</div><div class="admin-stat-label">Jadwal terdaftar</div><div class="admin-stat-value">{{ $jumlahJadwal }}</div><span class="small text-secondary">Kelola data jadwal →</span></a></div>
  <div class="col-sm-6 col-xl-3"><a class="card admin-stat-card admin-stat-link" href="{{ route('admin.jadwal.index') }}"><div class="admin-stat-icon" style="background:#edf4ff;color:#3972c8">⌂</div><div class="admin-stat-label">Stasiun asal</div><div class="admin-stat-value">{{ $jumlahStasiunAwal }}</div><span class="small text-secondary">Nama stasiun keberangkatan →</span></a></div>
  <div class="col-sm-6 col-xl-3"><a class="card admin-stat-card admin-stat-link" href="{{ route('admin.jadwal.index') }}"><div class="admin-stat-icon" style="background:#fff5df;color:#b87900">↗</div><div class="admin-stat-label">Stasiun tujuan</div><div class="admin-stat-value">{{ $jumlahStasiunTujuan }}</div><span class="small text-secondary">Nama stasiun kedatangan →</span></a></div>
  <div class="col-sm-6 col-xl-3"><a class="card admin-stat-card admin-stat-link" href="{{ route('admin.jadwal.index') }}"><div class="admin-stat-icon" style="background:#eaf8f1;color:#25865d">▧</div><div class="admin-stat-label">Gambar jadwal</div><div class="admin-stat-value">{{ $jumlahGambar }}</div><span class="small text-secondary">Gambar pada data kereta →</span></a></div>
</section>
<style>.admin-stat-link{color:inherit;text-decoration:none;transition:transform .18s ease,box-shadow .18s ease}.admin-stat-link:hover,.admin-stat-link:focus-visible{color:inherit;transform:translateY(-3px);box-shadow:0 14px 34px #23385c1c}.admin-stat-link:focus-visible{outline:3px solid #3154b7;outline-offset:3px}</style>

<section class="row g-4 mt-1">
  <div class="col-lg-8">
    <div class="card p-4 h-100">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><div class="small fw-bold text-uppercase text-danger">Jadwal kereta</div><h2 class="h4 fw-bold mb-0">Data terbaru</h2></div>
        <a class="btn btn-danger" href="{{ route('admin.jadwal.create') }}">+ Tambah Jadwal</a>
      </div>
      <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>ID</th><th>Kereta</th><th>Rute</th><th>Berangkat</th><th></th></tr></thead><tbody>
        @forelse($jadwalTerbaru as $jadwal)
          <tr><td>{{ $jadwal->id_jadwal }}</td><td class="fw-semibold">{{ $jadwal->nama_kereta }}</td><td>{{ $jadwal->stasiun_awal }} → {{ $jadwal->stasiun_tujuan }}</td><td>{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.jadwal.edit', $jadwal) }}">Edit</a></td></tr>
        @empty
          <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal. Tambahkan data pertama Anda.</td></tr>
        @endforelse
      </tbody></table></div>
      <a href="{{ route('admin.jadwal.index') }}" class="small mt-3">Lihat semua jadwal →</a>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card p-4 h-100">
      <div class="small fw-bold text-uppercase text-danger">Akses cepat</div><h2 class="h4 fw-bold mb-3">Kelola Haris Railways</h2>
      <a class="btn btn-danger w-100 mb-2" href="{{ route('admin.jadwal.create') }}">Tambah Jadwal Kereta</a>
      <a class="btn btn-outline-secondary w-100 mb-2" href="{{ route('admin.jadwal.index') }}">Buka Data Jadwal</a>
      <a class="btn btn-outline-secondary w-100" href="{{ route('beranda') }}" target="_blank">Lihat Website ↗</a>
      <p class="small text-secondary mt-3 mb-0">Perubahan jadwal dan gambar akan tampil di halaman publik.</p>
    </div>
  </div>
</section>
@endsection
