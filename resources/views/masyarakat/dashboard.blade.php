@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    
    <!-- Welcome Section -->
    <div class="mb-6 animate-fade-in">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-gray-600">Kelola pengajuan surat Anda dengan mudah dan cepat.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <!-- Total -->
        <div class="stat-card total card-elegant animate-fade-in" style="animation-delay: 0.1s">
            <div class="stat-icon bg-green-200 text-green-700">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Total Surat</p>
            </div>
        </div>
        
        <!-- Menunggu -->
        <div class="stat-card pending card-elegant animate-fade-in" style="animation-delay: 0.2s">
            <div class="stat-icon bg-yellow-200 text-yellow-700">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['pending'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Menunggu</p>
            </div>
        </div>
        
        <!-- Disetujui -->
        <div class="stat-card approved card-elegant animate-fade-in" style="animation-delay: 0.3s">
            <div class="stat-icon bg-blue-200 text-blue-700">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['approved'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Disetujui</p>
            </div>
        </div>
        
        <!-- Ditolak -->
        <div class="stat-card rejected card-elegant animate-fade-in" style="animation-delay: 0.4s">
            <div class="stat-icon bg-red-200 text-red-700">
                <i class="bi bi-x-circle-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['rejected'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Ditolak</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid lg:grid-cols-3 gap-6">
        
        <!-- Surat Saya -->
        <div class="lg:col-span-2">
            <div class="card-elegant p-6 animate-fade-in">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class="bi bi-clock-history text-primary"></i>
                        Riwayat Pengajuan
                    </h3>
                    <a href="{{ route('surat.create') }}" class="btn-primary-elegant flex items-center gap-2 text-sm">
                        <i class="bi bi-plus-lg"></i> Ajukan Baru
                    </a>
                </div>

                @if(isset($surats) && $surats->count() > 0)
                <div class="space-y-3">
                    @foreach($surats as $s)
                    <div class="border border-gray-100 rounded-lg p-4 hover:border-primary/30 transition table-row-hover">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    {{-- Icon sesuai jenis surat --}}
                                    @php
                                        $icons = [
                                            'KTP' => 'bi-person-vcard',
                                            'Domisili' => 'bi-house',
                                            'SKTM' => 'bi-cash-stack',
                                            'Kelahiran' => 'bi-heart-fill',
                                            'Kematian' => 'bi-cross',
                                        ];
                                        $icon = $icons[$s->jenis_surat] ?? 'bi-file-text';
                                    @endphp
                                    <i class="bi {{ $icon }} text-primary"></i>
                                    <span class="font-medium text-gray-800">{{ $s->jenis_surat }}</span>
                                </div>
                                <p class="text-sm text-gray-600 line-clamp-2">{{ $s->keperluan ?? '-' }}</p>
                                <p class="text-xs text-gray-400 mt-2">
                                    <i class="bi bi-calendar"></i> {{ $s->created_at->format('d M Y') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="badge-status badge-{{ $s->status }}">
                                    @if($s->status == 'menunggu') <i class="bi bi-hourglass"></i>
                                    @elseif($s->status == 'disetujui') <i class="bi bi-check"></i>
                                    @else <i class="bi bi-x"></i> @endif
                                    {{ ucfirst($s->status) }}
                                </span>
                                @if($s->status == 'disetujui')
                                <a href="{{ route('surat.download', $s->id) }}" class="block mt-2 text-xs text-primary hover:underline">
                                    <i class="bi bi-download"></i> Download PDF
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 text-gray-500">
                    <i class="bi bi-inbox text-4xl mb-3 block"></i>
                    <p>Belum ada pengajuan surat.</p>
                    <a href="{{ route('surat.create') }}" class="text-primary hover:underline text-sm mt-2 inline-block">
                        Ajukan surat pertama Anda →
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar: Berita & Info -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="card-elegant p-5 animate-fade-in">
                <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="bi bi-lightning-charge text-yellow-500"></i>
                    Aksi Cepat
                </h4>
                <div class="space-y-2">
                    <a href="{{ route('surat.create') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition group">
                        <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center group-hover:bg-primary/20 transition">
                            <i class="bi bi-send text-primary"></i>
                        </div>
                        <span class="text-sm font-medium">Ajukan Surat Baru</span>
                    </a>
                    <a href="{{ route('surat.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition group">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                            <i class="bi bi-list-ul text-blue-600"></i>
                        </div>
                        <span class="text-sm font-medium">Lihat Semua Surat</span>
                    </a>
                   <a href="{{ url('/profile') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition group">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition">
                            <i class="bi bi-gear text-purple-600"></i>
                        </div>
                        <span class="text-sm font-medium">Pengaturan Profil</span>
                    </a>
                </div>
            </div>

            <!-- Berita Pemkot Bogor -->
            <div class="card-elegant p-5 animate-fade-in">
                <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="bi bi-newspaper text-primary"></i>
                    Berita Terkini
                </h4>
                <div class="space-y-3">
                    @if(isset($beritas) && count($beritas) > 0)
                        @foreach($beritas as $berita)
                        <a href="{{ $berita['link'] }}" target="_blank" class="block p-3 rounded-lg hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                            <p class="text-sm font-medium text-gray-800 line-clamp-2">{{ $berita['judul'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $berita['tanggal'] }}</p>
                        </a>
                        @endforeach
                    @else
                        <p class="text-sm text-gray-500">Memuat berita...</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection