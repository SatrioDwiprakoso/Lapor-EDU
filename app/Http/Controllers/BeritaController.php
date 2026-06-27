<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        // Coba ambil dari RSS Pemkot Bogor
        try {
            $rss = simplexml_load_file('https://bogorkota.go.id/feed/');
            $beritas = [];
            
            foreach ($rss->channel->item as $item) {
                $beritas[] = [
                    'judul' => (string) $item->title,
                    'link' => (string) $item->link,
                    'tanggal' => date('d M Y', strtotime((string) $item->pubDate)),
                    'deskripsi' => Str::limit(strip_tags((string) $item->description), 150)
                ];
            }
        } catch (\Exception $e) {
            // Jika RSS error, tampilkan berita dummy
            $beritas = [
                [
                    'judul' => 'Selamat Datang di BuitenZorg!',
                    'link' => '#',
                    'tanggal' => date('d M Y'),
                    'deskripsi' => 'Sistem pengabdian masyarakat untuk warga Kota Bogor.'
                ],
                [
                    'judul' => 'Pengumuman: Layanan Surat Online',
                    'link' => '#',
                    'tanggal' => date('d M Y', strtotime('-2 days')),
                    'deskripsi' => 'Kini Anda bisa mengajukan surat pengantar secara online.'
                ]
            ];
        }

        return view('masyarakat.berita.index', compact('beritas'));
    }
}