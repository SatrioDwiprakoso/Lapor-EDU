<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-[#0D2D1E]">📄 Detail Surat</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#E7EFDA]/30">
            <!-- Status Badge -->
            <div class="mb-4">
                @if($surat->status == 'menunggu')
                    <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-sm">Menunggu Verifikasi</span>
                @elseif($surat->status == 'disetujui')
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Disetujui</span>
                @else
                    <span class="px-3 py-1 bg-rose-100 text-rose-800 rounded-full text-sm">Ditolak</span>
                @endif
            </div>

            <!-- Jenis Surat -->
            <h3 class="text-lg font-bold text-[#0D2D1E] mb-2">{{ $surat->jenis_surat }}</h3>

            <!-- Keperluan -->
            <div class="mb-4">
                <p class="text-gray-700">{{ $surat->keperluan }}</p>
            </div>

            <!-- Timeline -->
            <div class="text-sm text-gray-500 mb-6">
                Diajukan pada: {{ $surat->created_at->format('d M Y H:i') }}
            </div>

            <!-- Aksi -->
            @if($surat->status == 'disetujui')
                <a href="{{ route('surat.download', $surat->id) }}" 
                   class="inline-flex items-center text-[#0D2D1E] hover:underline">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh Surat (PDF)
                </a>
            @endif

            <!-- Kembali -->
            <div class="mt-6">
                <a href="{{ route('masyarakat.dashboard') }}" class="text-gray-600 hover:text-gray-800">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>