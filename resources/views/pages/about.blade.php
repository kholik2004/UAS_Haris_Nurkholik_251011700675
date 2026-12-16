@extends('layouts.app')
@section('title', 'About Haris Railways')
@section('content')
<section class="card p-4 p-lg-5" style="background:linear-gradient(120deg,#e7f5ff,#f0edff)">
  <div class="small fw-bold text-uppercase text-primary mb-2">About</div>
  <h1 class="display-6 fw-bold mb-3">Tentang Haris Railways</h1>
  <p class="lead text-secondary mb-0">Haris Railways menampilkan jadwal perjalanan kereta dalam satu tempat. Pengunjung bisa melihat nama kereta, rute, waktu berangkat, dan waktu tiba, lalu mencari jadwal berdasarkan nama kereta atau stasiun.</p>
</section>
<section class="row g-4 mt-2">
  <div class="col-md-4"><div class="card h-100 p-4"><div class="brand-icon mb-3">1</div><h2 class="h5 fw-bold">Lihat perjalanan</h2><p class="text-secondary mb-0">Periksa stasiun keberangkatan, stasiun tujuan, serta jam perjalanan kereta.</p></div></div>
  <div class="col-md-4"><div class="card h-100 p-4"><div class="brand-icon mb-3">2</div><h2 class="h5 fw-bold">Cari jadwal</h2><p class="text-secondary mb-0">Ketik nama kereta atau stasiun untuk menemukan jadwal yang dicari.</p></div></div>
  <div class="col-md-4"><div class="card h-100 p-4"><div class="brand-icon mb-3">3</div><h2 class="h5 fw-bold">Kelola data</h2><p class="text-secondary mb-0">Admin dapat menambah, mengubah, atau menghapus jadwal dan gambar kereta.</p></div></div>
</section>
@endsection
