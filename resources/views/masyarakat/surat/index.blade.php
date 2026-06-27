<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-2xl font-bold text-[#0D2D1E]">📄 Laporan Surat Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-600">Semua surat pengantar yang Anda ajukan</p>
                <a href="{{ route('surat.create') }}" 
                   class="bg-[#0D2D1E] text-[#E7EFDA] px-4 py-2 rounded-lg hover:bg-[#1a3a2a] transition shadow-md">
                    Ajukan Surat Baru
                </a>
            </div>

            @if($surats->count())
                <div class="space-y-6">
                    @foreach($surats as $surat)
                        <div class="bg-white rounded-2xl p-6 border border-[#E7EFDA]/30 shadow-sm">
                            <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-4">
                                <div>
                                    <h3 class="font-bold text-lg text-[#0D2D1E]">{{ $surat->jenis_surat }}</h3>
                                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($surat->keperluan, 80) }}</p>
                                </div>
                                <span class="mt-2 md:mt-0 inline-block px-3 py-1 rounded-full text-xs font-medium
                                    @if($surat->status == 'menunggu') bg-amber-100 text-amber-800
                                    @elseif($surat->status == 'disetujui') bg-green-100 text-green-800
                                    @else bg-rose-100 text-rose-800 @endif">
                                    {{ ucfirst($surat->status) }}
                                </span>
                            </div>

                            <!-- Timeline Status -->
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <span class="w-6 h-6 rounded-full bg-[#0D2D1E] flex items-center justify-center text-white text-xs mr-2">✓</span>
                                Diajukan pada {{ $surat->created_at->format('d M Y') }}
                            </div>

                            @if($surat->status == 'menunggu')
                                <div class="flex items-center text-sm text-amber-600">
                                    <span class="w-6 h-6 rounded-full bg-amber-100 flex items-center justify-center text-amber-800 text-xs mr-2">⏳</span>
                                    Menunggu verifikasi oleh admin
                                </div>
                            @elseif($surat->status == 'disetujui')
                                <div class="flex items-center text-sm text-green-600">
                                    <span class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-800 text-xs mr-2">✓</span>
                                    Disetujui — siap diunduh
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('surat.download', $surat->id) }}" 
                                       class="inline-flex items-center text-[#0D2D1E] hover:underline">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Unduh Surat (PDF)
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-5xl mb-4">📭</div>
                    <h3 class="font-bold text-lg text-gray-800 mb-2">Belum Ada Surat</h3>
                    <p class="text-gray-600 mb-6">Anda belum mengajukan surat pengantar.</p>
                    <a href="{{ route('surat.create') }}" 
                       class="bg-[#0D2D1E] text-[#E7EFDA] px-6 py-3 rounded-lg hover:bg-[#1a3a2a] transition">
                        Ajukan Surat Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>