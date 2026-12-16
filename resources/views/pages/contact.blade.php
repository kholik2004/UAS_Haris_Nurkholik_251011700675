@extends('layouts.app')
@section('title', 'Contact Haris Railways')
@section('content')
<style>
  .contact-panel { border:1px solid #e3e6ec; border-radius:20px; overflow:hidden; box-shadow:0 18px 48px #1b2a4212; }
  .contact-art { position:relative; min-height:600px; overflow:hidden; background:linear-gradient(180deg,#fff 0%,#fffdf8 70%,#fff2d4 100%); }
  .contact-orb { position:absolute; width:330px; height:330px; top:-92px; left:-100px; border-radius:50%; background:#3154b7; }
  .contact-train { position:absolute; top:31%; left:0; width:100%; height:60%; object-fit:cover; object-position:center 45%; }
  .contact-brand { position:absolute; left:42px; bottom:38px; }
  .contact-brand-name { color:#3154b7; font-size:1.65rem; font-weight:850; letter-spacing:.07em; }
  .contact-content { padding:clamp(28px,5vw,72px); }
  .contact-title { font-family:Georgia,"Times New Roman",serif; font-size:clamp(2.6rem,5vw,4.4rem); font-weight:700; line-height:1.05; }
  .contact-row { display:flex; align-items:center; gap:15px; padding:18px 0; border-bottom:1px solid #e1e4ea; }
  .contact-icon { display:grid; place-items:center; flex:0 0 32px; color:#5e6673; font-size:1.2rem; }
  @media(max-width:991.98px) { .contact-art { min-height:420px; } .contact-train { top:25%; } .contact-brand { left:26px; bottom:24px; } }
</style>
<section class="contact-panel bg-white">
  <div class="row g-0">
    <div class="col-lg-5 contact-art">
      <div class="contact-orb"></div>
      <img class="contact-train" src="{{ asset('uploads/gambar-kereta/foto-contact.png') }}" alt="Foto perjalanan di Candi Borobudur">
      <div class="contact-brand"><div class="contact-brand-name">HARIS RAILWAYS</div><div>Jadwal Kereta Api</div></div>
    </div>
    <div class="col-lg-7 contact-content">
      <h1 class="contact-title mb-4">Hubungi Kami</h1>
      <p class="lead text-secondary mb-4">Untuk melihat jadwal kereta, buka Dashboard. Jika ada data yang perlu diperbarui, pengelola dapat masuk ke halaman Admin.</p>
      <h2 class="h4 fw-bold mt-4">Informasi</h2>
      <div class="contact-row">
        <span class="contact-icon" aria-hidden="true">☎</span>
        <div class="flex-grow-1"><div class="fw-semibold">Telepon</div><a class="text-secondary text-decoration-none" href="tel:+6285161342107">0851 6134 2107</a></div>
      </div>
      <div class="contact-row">
        <span class="contact-icon" aria-hidden="true">◉</span>
        <div class="flex-grow-1"><div class="fw-semibold">WhatsApp</div><a class="text-secondary text-decoration-none" href="https://wa.me/6285161342107" target="_blank" rel="noopener">0851 6134 2107</a></div>
      </div>
      <div class="contact-row">
        <span class="contact-icon" aria-hidden="true">▤</span>
        <div class="flex-grow-1"><div class="fw-semibold">Jadwal perjalanan</div><div class="text-secondary small">Lihat rute, stasiun, dan waktu perjalanan kereta.</div></div>
        <a class="text-primary" href="{{ route('beranda') }}" aria-label="Buka Dashboard">→</a>
      </div>
      <div class="contact-row">
        <span class="contact-icon" aria-hidden="true">⌂</span>
        <div class="flex-grow-1"><div class="fw-semibold">Pengelola Haris Railways</div><div class="text-secondary small">Masuk untuk mengelola jadwal dan gambar kereta.</div></div>
        <a class="text-primary" href="{{ route('login') }}" aria-label="Login Admin">→</a>
      </div>
      <a class="btn btn-primary px-4 mt-4" href="{{ route('login') }}">Login Admin</a>
    </div>
  </div>
</section>
@endsection
