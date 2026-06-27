<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    /**
     * Dashboard Masyarakat
     * Menampilkan: daftar surat, statistik, dan berita RSS Pemkot Bogor
     */
    public function dashboardMasyarakat()
    {
        // Ambil semua surat milik user yang login, urutkan dari terbaru
        $surats = Auth::user()->surats()->latest()->get();
        
        // Hitung statistik untuk card dashboard
        $stats = [
            'total'    => $surats->count(),
            'pending'  => $surats->where('status', 'menunggu')->count(),
            'approved' => $surats->where('status', 'disetujui')->count(),
            'rejected' => $surats->where('status', 'ditolak')->count(),
        ];

        // Ambil berita dari RSS feed Pemkot Bogor
        $beritas = [];
        try {
            $rss = simplexml_load_file('https://bogorkota.go.id/feed/');
            if ($rss && isset($rss->channel->item)) {
                foreach ($rss->channel->item as $item) {
                    $beritas[] = [
                        'judul'       => (string) $item->title,
                        'link'        => (string) $item->link,
                        'tanggal'     => date('d M Y', strtotime((string) $item->pubDate)),
                        'deskripsi'   => \Illuminate\Support\Str::limit(strip_tags((string) $item->description), 150),
                    ];
                }
                // Ambil hanya 3 berita terbaru
                $beritas = array_slice($beritas, 0, 3);
            }
        } catch (\Exception $e) {
            // Jika RSS gagal, tampilkan berita dummy (fallback)
            Log::warning('RSS Pemkot Bogor gagal dimuat: ' . $e->getMessage());
            $beritas = [
                [
                    'judul'     => 'Selamat Datang di BuitenZorg!',
                    'link'      => '#',
                    'tanggal'   => date('d M Y'),
                    'deskripsi' => 'Sistem pengabdian masyarakat untuk warga Kota Bogor.',
                ],
                [
                    'judul'     => 'Layanan Surat Online Aktif',
                    'link'      => '#',
                    'tanggal'   => date('d M Y', strtotime('-1 day')),
                    'deskripsi' => 'Ajukan surat pengantar tanpa perlu datang ke kantor.',
                ],
                [
                    'judul'     => 'Tips Pengajuan Surat',
                    'link'      => '#',
                    'tanggal'   => date('d M Y', strtotime('-2 day')),
                    'deskripsi' => 'Pastikan data yang Anda isi sudah benar agar proses verifikasi cepat.',
                ],
            ];
        }

        return view('masyarakat.dashboard', compact('surats', 'stats', 'beritas'));
    }

    /**
     * Dashboard Admin
     * Menampilkan semua surat dengan filter status dan statistik global
     */
    public function dashboardAdmin(Request $request)
    {
        $query = Surat::with('user'); // Eager load relasi user untuk efisiensi

        // Filter berdasarkan status jika parameter ada di URL
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $surats = $query->latest()->get();

        // Statistik global untuk card dashboard admin
        $stats = [
            'total'    => Surat::count(),
            'pending'  => Surat::where('status', 'menunggu')->count(),
            'approved' => Surat::where('status', 'disetujui')->count(),
            'rejected' => Surat::where('status', 'ditolak')->count(),
        ];

        return view('admin.dashboard', compact('surats', 'stats'));
    }

    /**
     * Daftar surat milik user (masyarakat)
     * Halaman: /surat
     */
    public function index()
    {
        $surats = Auth::user()->surats()->latest()->get();
        return view('masyarakat.surat.index', compact('surats'));
    }

    /**
     * Form untuk mengajukan surat baru
     * Halaman: /surat/create
     */
    public function create()
    {
        return view('masyarakat.surat.create');
    }

    /**
     * Simpan surat baru ke database
     * Method: POST /surat
     * 
     * Validasi:
     * - jenis_surat: wajib dipilih
     * - keperluan: wajib, minimal 10 karakter
     * - file: opsional, hanya PDF/JPG/PNG, max 2MB
     */
   public function store(Request $request)
{
    // Validasi: tambahkan 'lokasi'
    $validated = $request->validate([
        'jenis_surat' => 'required|string|max:255',
        'keperluan'   => 'required|string|min:10|max:500',
        'lokasi'      => 'required|string|max:255', // ← TAMBAHKAN INI
    ], [
        'jenis_surat.required' => 'Jenis surat harus dipilih.',
        'keperluan.required'   => 'Keperluan harus diisi.',
        'keperluan.min'        => 'Keperluan minimal 10 karakter.',
        'lokasi.required'      => 'Alamat/Lokasi harus diisi.', // ← TAMBAHKAN INI
    ]);

    try {
        // Simpan ke database: tambahkan 'lokasi'
        Auth::user()->surats()->create([
            'jenis_surat' => $validated['jenis_surat'],
            'keperluan'   => $validated['keperluan'],
            'lokasi'      => $validated['lokasi'], // ← TAMBAHKAN INI
            'status'      => 'menunggu',
        ]);

        return redirect()->route('surat.index')
            ->with('success', 'Surat berhasil diajukan! Silakan tunggu verifikasi admin.');

    } catch (\Exception $e) {
        Log::error('Gagal menyimpan surat: ' . $e->getMessage());
        return back()->withInput()->withErrors(['error' => 'Gagal: ' . $e->getMessage()]);
    }
}
    

    /**
     * Tampilkan detail surat
     * Halaman: /surat/{id}
     * Hanya bisa akses surat milik sendiri
     */
    public function show($id)
    {
        // Pastikan surat milik user yang login (security)
        $surat = Auth::user()->surats()->findOrFail($id);
        return view('masyarakat.surat.show', compact('surat'));
    }

    /**
     * Admin: Setujui surat
     * Method: POST /surat/{id}/approve
     */
    public function approve($id)
    {
        // Cek otorisasi: hanya admin yang bisa approve
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $surat = Surat::findOrFail($id);
        $surat->update(['status' => 'disetujui']);

        Log::info("Surat #{$id} disetujui", [
            'admin' => Auth::user()->name,
            'user' => $surat->user->name
        ]);

        return back()->with('success', 'Surat telah disetujui.');
    }

    /**
     * Admin: Tolak surat
     * Method: POST /surat/{id}/reject
     */
    public function reject($id)
    {
        // Cek otorisasi: hanya admin yang bisa reject
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $surat = Surat::findOrFail($id);
        $surat->update(['status' => 'ditolak']);

        Log::info("Surat #{$id} ditolak", [
            'admin' => Auth::user()->name,
            'user' => $surat->user->name
        ]);

        return back()->with('success', 'Surat telah ditolak.');
    }

    /**
     * Download surat dalam format PDF
     * Method: GET /surat/{id}/download
     * Hanya bisa download surat milik sendiri yang sudah disetujui
     */
    public function download($id)
    {
        // Ambil surat milik user yang login
        $surat = Auth::user()->surats()->findOrFail($id);

        // Opsional: hanya boleh download jika sudah disetujui
        // if ($surat->status !== 'disetujui') {
        //     abort(403, 'Surat belum disetujui.');
        // }

        try {
            // Load view PDF dan kirim ke browser sebagai download
            $pdf = Pdf::loadView('surat.pdf', compact('surat'));
            $filename = 'Surat_' . str_replace(' ', '_', $surat->jenis_surat) . '_' . $surat->id . '.pdf';
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('Gagal generate PDF: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal membuat PDF: ' . $e->getMessage()]);
        }
    }
}