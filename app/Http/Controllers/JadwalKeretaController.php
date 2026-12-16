<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class JadwalKeretaController extends Controller
{
    public function dashboard()
    {
        $jadwals = JadwalKereta::orderByDesc('id_jadwal')->get();
        $jadwalTerbaru = $jadwals->take(5);
        $jumlahJadwal = $jadwals->count();
        $jumlahStasiunAwal = $jadwals->pluck('stasiun_awal')->filter()->unique()->count();
        $jumlahStasiunTujuan = $jadwals->pluck('stasiun_tujuan')->filter()->unique()->count();
        $jumlahGambar = $jadwals->filter(fn (JadwalKereta $jadwal) => filled($jadwal->gambar))->count();

        return view('admin.dashboard', compact(
            'jadwalTerbaru',
            'jumlahJadwal',
            'jumlahStasiunAwal',
            'jumlahStasiunTujuan',
            'jumlahGambar'
        ));
    }

    public function publicIndex(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $jadwals = JadwalKereta::query()
            ->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama_kereta', 'like', "%{$cari}%")
                        ->orWhere('stasiun_awal', 'like', "%{$cari}%")
                        ->orWhere('stasiun_tujuan', 'like', "%{$cari}%");
                });
            })
            ->orderBy('waktu_keberangkatan')
            ->get();

        return view('jadwal.index', compact('jadwals', 'cari'));
    }

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $jadwals = JadwalKereta::query()
            ->when($cari, function ($query, $cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama_kereta', 'like', "%{$cari}%")
                        ->orWhere('stasiun_awal', 'like', "%{$cari}%")
                        ->orWhere('stasiun_tujuan', 'like', "%{$cari}%");
                });
            })
            ->orderBy('waktu_keberangkatan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jadwal.index', compact('jadwals', 'cari'));
    }

    public function create()
    {
        return view('admin.jadwal.form', ['jadwal' => new JadwalKereta()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['gambar'] = $request->file('gambar')->store('gambar-kereta', 'public');
        JadwalKereta::create($data);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal kereta berhasil ditambahkan.');
    }

    public function edit(JadwalKereta $jadwal)
    {
        return view('admin.jadwal.form', compact('jadwal'));
    }

    public function update(Request $request, JadwalKereta $jadwal)
    {
        $data = $this->validatedData($request, false);

        if ($request->hasFile('gambar')) {
            $gambarLama = $jadwal->gambar;
            $data['gambar'] = $request->file('gambar')->store('gambar-kereta', 'public');
            $jadwal->update($data);
            Storage::disk('public')->delete($gambarLama);
            return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal kereta berhasil diperbarui.');
        }

        $jadwal->update($data);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal kereta berhasil diperbarui.');
    }

    public function destroy(JadwalKereta $jadwal)
    {
        Storage::disk('public')->delete($jadwal->gambar);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal kereta berhasil dihapus.');
    }

    public function print()
    {
        $jadwals = JadwalKereta::orderBy('waktu_keberangkatan')->get();
        return view('admin.jadwal.print', compact('jadwals'));
    }

    public function downloadPdf()
    {
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
        ];

        $jadwals = JadwalKereta::orderBy('waktu_keberangkatan')->get()->map(
            function (JadwalKereta $jadwal) use ($mimeTypes): JadwalKereta {
                $path = public_path('uploads/'.$jadwal->gambar);
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $jadwal->setAttribute('gambar_pdf', is_file($path)
                    ? 'data:'.($mimeTypes[$extension] ?? 'image/png').';base64,'.base64_encode(file_get_contents($path))
                    : null);

                return $jadwal;
            }
        );

        return Pdf::loadView('admin.jadwal.pdf', compact('jadwals'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-jadwal-kereta.pdf');
    }

    private function validatedData(Request $request, bool $gambarWajib = true): array
    {
        return $request->validate([
            'nama_kereta' => ['required', 'string', 'max:100'],
            'stasiun_awal' => ['required', 'string', 'max:100'],
            'stasiun_tujuan' => ['required', 'string', 'max:100', Rule::notIn([$request->input('stasiun_awal')])],
            'waktu_keberangkatan' => ['required', 'date_format:H:i'],
            'waktu_kedatangan' => ['required', 'date_format:H:i'],
            'gambar' => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'stasiun_tujuan.not_in' => 'Stasiun tujuan harus berbeda dari stasiun awal.',
            'gambar.required' => 'Gambar kereta wajib diunggah.',
            'gambar.image' => 'File gambar harus berupa gambar yang valid.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
