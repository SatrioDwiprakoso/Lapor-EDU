<x-app-layout>
    <x-buitenzorg-header />

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Masyarakat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif
<!-- 🔥 NOTIFIKASI REAL-TIME (SIMULASI) -->
<div id="notification" class="fixed top-4 right-4 z-50 hidden">
    <div class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
        </svg>
        <span id="notifMessage">Surat Anda telah disetujui!</span>
    </div>
</div>

<!-- 🔥 SCRIPT NOTIFIKASI (SIMULASI SETIAP 30 DETIK) -->
<script>
    // Simulasi notifikasi real-time
    setInterval(() => {
        const messages = [
            "Surat Anda telah disetujui!",
            "Ada pengumuman baru dari admin!",
            "Jangan lupa cek berita terkini!"
        ];
        const randomMsg = messages[Math.floor(Math.random() * messages.length)];
        
        const notif = document.getElementById('notification');
        document.getElementById('notifMessage').textContent = randomMsg;
        notif.classList.remove('hidden');
        
        setTimeout(() => {
            notif.classList.add('hidden');
        }, 5000);
    }, 30000); // Setiap 30 detik
</script>
            <!-- 🔥 STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-4 rounded-lg shadow border border-[#E7EFDA]">
                    <h3 class="text-gray-500 text-sm">Total Surat</h3>
                    <p class="text-2xl font-bold text-[#0D2D1E]">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border border-yellow-200">
                    <h3 class="text-gray-500 text-sm">Menunggu</h3>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border border-green-200">
                    <h3 class="text-gray-500 text-sm">Disetujui</h3>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['approved'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border border-red-200">
                    <h3 class="text-gray-500 text-sm">Ditolak</h3>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['rejected'] }}</p>
                </div>
            </div>

            <!-- 🔥 MENU CEPAT -->
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-lg font-medium text-gray-800">Kelola Surat Pengantar</h3>
                <a href="{{ route('surat.create') }}" 
                   class="bg-[#0D2D1E] text-[#E7EFDA] px-4 py-2 rounded-md hover:bg-[#1a3a2a] transition">
                    Ajukan Surat Baru
                </a>
            </div>

            <!-- 🔥 DAFTAR SURAT -->
            @if($surats->count())
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-[#E7EFDA] mb-12">
                    <table class="min-w-full divide-y divide-[#E7EFDA]">
                        <thead class="bg-[#0D2D1E]">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-[#E7EFDA] uppercase tracking-wider">Jenis Surat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-[#E7EFDA] uppercase tracking-wider">Keperluan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-[#E7EFDA] uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-[#E7EFDA] uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#E7EFDA]">
                            @foreach($surats as $surat)
                                <tr class="hover:bg-[#f8faf5]">
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $surat->jenis_surat }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ Str::limit($surat->keperluan, 50) }}</td>
                                    <td class="px-6 py-4">
                                        @if($surat->status == 'menunggu')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                        @elseif($surat->status == 'disetujui')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Disetujui</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($surat->status == 'disetujui')
                                            <a href="{{ route('surat.download', $surat->id) }}" 
                                               class="text-[#0D2D1E] hover:text-[#1a3a2a] font-medium">
                                                Download PDF
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-white shadow-sm sm:rounded-lg p-8 text-center border border-[#E7EFDA] mb-12">
                    <p class="text-gray-600 mb-4">Belum ada surat yang diajukan.</p>
                    <a href="{{ route('surat.create') }}" 
                       class="bg-[#0D2D1E] text-[#E7EFDA] px-4 py-2 rounded-md hover:bg-[#1a3a2a] transition">
                        Ajukan Surat Pertama Anda
                    </a>
                </div>
            @endif

            <!-- 🔥 BERITA TERKINI -->
            <div class="mb-12">
                <h3 class="text-xl font-bold text-gray-800 mb-4">📰 Berita Terkini Bogor</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($beritas as $berita)
                        <div class="bg-white p-4 rounded-lg shadow border border-[#E7EFDA] hover:shadow-md transition">
                            <p class="text-gray-600 text-sm mb-2">{{ $berita['tanggal'] }}</p>
                            <h4 class="font-bold text-[#0D2D1E] mb-2">{{ $berita['judul'] }}</h4>
                            <p class="text-gray-700 text-sm mb-3">{{ $berita['deskripsi'] }}</p>
                            <a href="{{ $berita['link'] }}" target="_blank" 
                               class="text-[#0D2D1E] text-sm font-medium hover:underline">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 🔥 LOGO PETA (BUKAN IFRAME LANGSUNG) -->
<div class="text-center mb-6">
    <button id="openMapModal" class="inline-flex items-center gap-2 bg-[#0D2D1E] text-[#E7EFDA] px-4 py-2 rounded-lg hover:bg-[#1a3a2a] transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
        </svg>
        Lihat Peta Kota Bogor
    </button>
</div>

<!-- 🔥 MODAL PETA (TERSEMBUNYI AWALNYA) -->
<div id="mapModal" class="fixed inset-0 z-50 hidden bg-black/70 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
        <div class="flex justify-between items-center p-4 border-b">
            <h3 class="text-lg font-bold text-[#0D2D1E]">🗺️ Peta Kota Bogor</h3>
            <button id="closeMapModal" class="text-gray-500 hover:text-gray-700">
                ✕
            </button>
        </div>
        <div class="p-2">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.304303882348!2d106.80138887511614!3d-6.59711799343023!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5d5f1e5e5e5%3A0x5e5e5e5e5e5e5e5e!2sKota%20Bogor!5e0!3m2!1sid!2sid!4v1705150000000!5m2!1sid!2sid" 
                width="100%" 
                height="500" 
                style="border:0; border-radius: 0.5rem;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</div>

<!-- 🔥 SCRIPT MODAL -->
<script>
    document.getElementById('openMapModal').addEventListener('click', () => {
        document.getElementById('mapModal').classList.remove('hidden');
    });
    document.getElementById('closeMapModal').addEventListener('click', () => {
        document.getElementById('mapModal').classList.add('hidden');
    });
    // Tutup modal jika klik di luar
    document.getElementById('mapModal').addEventListener('click', (e) => {
        if (e.target.id === 'mapModal') {
            e.target.classList.add('hidden');
        }
    });
</script>

        </div>
    </div>
</x-app-layout>