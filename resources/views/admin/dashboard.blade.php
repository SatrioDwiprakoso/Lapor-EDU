@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    
    <!-- Header Admin -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 animate-fade-in">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Dashboard Admin <i class="bi bi-shield-check text-primary"></i></h2>
            <p class="text-gray-600">Kelola dan verifikasi pengajuan surat dari warga.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-light transition">
                <i class="bi bi-grid"></i> Semua
            </a>
            <a href="?status=menunggu" class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg text-sm font-medium hover:bg-yellow-200 transition">
                <i class="bi bi-hourglass"></i> Menunggu
            </a>
            <a href="?status=disetujui" class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg text-sm font-medium hover:bg-blue-200 transition">
                <i class="bi bi-check"></i> Disetujui
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-card total card-elegant">
            <div class="stat-icon bg-green-200 text-green-700"><i class="bi bi-file-earmark-text"></i></div>
            <div>
                <p class="text-2xl font-bold">{{ $stats['total'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Total Surat</p>
            </div>
        </div>
        <div class="stat-card pending card-elegant">
            <div class="stat-icon bg-yellow-200 text-yellow-700"><i class="bi bi-hourglass"></i></div>
            <div>
                <p class="text-2xl font-bold">{{ $stats['pending'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Perlu Verifikasi</p>
            </div>
        </div>
        <div class="stat-card approved card-elegant">
            <div class="stat-icon bg-blue-200 text-blue-700"><i class="bi bi-check-circle"></i></div>
            <div>
                <p class="text-2xl font-bold">{{ $stats['approved'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Disetujui</p>
            </div>
        </div>
        <div class="stat-card rejected card-elegant">
            <div class="stat-icon bg-red-200 text-red-700"><i class="bi bi-x-circle"></i></div>
            <div>
                <p class="text-2xl font-bold">{{ $stats['rejected'] ?? 0 }}</p>
                <p class="text-xs text-gray-600">Ditolak</p>
            </div>
        </div>
    </div>

    <!-- Chart Section (Bonus) -->
    <div class="card-elegant p-6 mb-6 animate-fade-in">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-bar-chart text-primary"></i>
            Statistik Pengajuan
        </h3>
        <canvas id="suratChart" height="100"></canvas>
    </div>

    <!-- Verification Table -->
    <div class="card-elegant p-6 animate-fade-in">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-list-check text-primary"></i>
            Daftar Pengajuan Surat
        </h3>

        @if(isset($surats) && $surats->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs font-medium text-gray-500 uppercase border-b border-gray-100">
                        <th class="pb-3 pl-2">Warga</th>
                        <th class="pb-3">Jenis Surat</th>
                        <th class="pb-3">Keperluan</th>
                        <th class="pb-3">Tanggal</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 pr-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($surats as $s)
                    <tr class="table-row-hover">
                        <td class="py-4 pl-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i class="bi bi-person text-gray-500"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800 text-sm">{{ $s->user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $s->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4">
                            <span class="inline-flex items-center gap-1 text-sm text-gray-700">
                                @php
                                    $icons = ['KTP'=>'bi-person-vcard','Domisili'=>'bi-house','SKTM'=>'bi-cash-stack','Kelahiran'=>'bi-heart-fill','Kematian'=>'bi-cross'];
                                    $icon = collect($icons)->first(fn($v,$k)=>str_contains($s->jenis_surat,$k)) ?? 'bi-file-text';
                                @endphp
                                <i class="bi {{ $icon }} text-primary"></i>
                                {{ Str::limit($s->jenis_surat, 20) }}
                            </span>
            </td>
                        <td class="py-4">
                            <p class="text-sm text-gray-600 line-clamp-2 max-w-xs">{{ $s->keperluan }}</p>
                        </td>
                        <td class="py-4 text-sm text-gray-500 whitespace-nowrap">
                            {{ $s->created_at->format('d M Y') }}
                        </td>
                        <td class="py-4">
                            <span class="badge-status badge-{{ $s->status }}">
                                @if($s->status=='menunggu')<i class="bi bi-hourglass"></i>
                                @elseif($s->status=='disetujui')<i class="bi bi-check"></i>
                                @else<i class="bi bi-x"></i>@endif
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>
                        <td class="py-4 pr-2 text-right">
                            @if($s->status == 'menunggu')
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('surat.approve', $s->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Setujui"
                                        onclick="return confirm('Setujui surat ini?')">
                                        <i class="bi bi-check-circle-fill text-lg"></i>
                                    </button>
                                </form>
                                <form action="{{ route('surat.reject', $s->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Tolak"
                                        onclick="return confirm('Tolak surat ini?')">
                                        <i class="bi bi-x-circle-fill text-lg"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="text-xs text-gray-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12 text-gray-500">
            <i class="bi bi-check2-all text-5xl text-green-500 mb-4"></i>
            <p class="font-medium">Semua surat telah diverifikasi!</p>
            <p class="text-sm">Tidak ada pengajuan yang menunggu.</p>
        </div>
        @endif
    </div>
</div>

<!-- Chart.js Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('suratChart');
    if(ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Total', 'Menunggu', 'Disetujui', 'Ditolak'],
                datasets: [{
                    label: 'Jumlah Surat',
                    data: [
                        {{ $stats['total'] ?? 0 }},
                        {{ $stats['pending'] ?? 0 }},
                        {{ $stats['approved'] ?? 0 }},
                        {{ $stats['rejected'] ?? 0 }}
                    ],
                    backgroundColor: ['#145A32', '#F4B400', '#2E86DE', '#E74C3C'],
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f1f1' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endsection