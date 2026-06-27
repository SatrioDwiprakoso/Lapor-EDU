@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="card-elegant p-6 animate-fade-in">
        
        <!-- Header Form -->
        <div class="mb-6 pb-4 border-b border-gray-100">
            <a href="{{ route('masyarakat.dashboard') }}" class="text-sm text-gray-500 hover:text-primary flex items-center gap-1 mb-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                    <i class="bi bi-file-earmark-text text-2xl text-primary"></i>
                </div>
                <span>Ajukan Surat Baru</span>
            </h2>
            <p class="text-gray-600 mt-1">Lengkapi formulir berikut untuk mengajukan surat.</p>
        </div>

        <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Jenis Surat -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-list-check text-primary mr-1"></i>
                    Jenis Surat <span class="text-red-500">*</span>
                </label>
                <select name="jenis_surat" class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition bg-white" required>
                    <option value="">-- Pilih Jenis Surat --</option>
                    <option value="Surat Keterangan Tidak Mampu" {{ old('jenis_surat') == 'Surat Keterangan Tidak Mampu' ? 'selected' : '' }}>
                        <i class="bi bi-cash-stack"></i> Surat Keterangan Tidak Mampu (SKTM)
                    </option>
                    <option value="Surat Domisili" {{ old('jenis_surat') == 'Surat Domisili' ? 'selected' : '' }}>
                        <i class="bi bi-house"></i> Surat Keterangan Domisili
                    </option>
                    <option value="Surat Pengantar KTP" {{ old('jenis_surat') == 'Surat Pengantar KTP' ? 'selected' : '' }}>
                        <i class="bi bi-person-vcard"></i> Surat Pengantar KTP
                    </option>
                    <option value="Surat Keterangan Usaha" {{ old('jenis_surat') == 'Surat Keterangan Usaha' ? 'selected' : '' }}>
                        <i class="bi bi-briefcase"></i> Surat Keterangan Usaha
                    </option>
                    <option value="Surat Kelahiran" {{ old('jenis_surat') == 'Surat Kelahiran' ? 'selected' : '' }}>
                        <i class="bi bi-heart-fill"></i> Surat Keterangan Kelahiran
                    </option>
                    <option value="Surat Kematian" {{ old('jenis_surat') == 'Surat Kematian' ? 'selected' : '' }}>
                        <i class="bi bi-cross"></i> Surat Keterangan Kematian
                    </option>
                </select>
            </div>

            <!-- Keperluan -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-card-text text-primary mr-1"></i>
                    Keperluan <span class="text-red-500">*</span>
                </label>
                <textarea name="keperluan" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition resize-none" 
                    placeholder="Jelaskan keperluan pengajuan surat Anda secara detail (minimal 10 karakter)..." required minlength="10">{{ old('keperluan') }}</textarea>
                <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                    <i class="bi bi-info-circle"></i> Minimal 10 karakter
                </p>
            </div>

            <!-- Lokasi -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-geo-alt text-primary mr-1"></i>
                    Alamat / Lokasi <span class="text-red-500">*</span>
                </label>
                <input type="text" name="lokasi" class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition" 
                    placeholder="Contoh: Jl. Pajajaran No. 10, Bogor Tengah" required value="{{ old('lokasi') }}">
            </div>

            <!-- Lampiran (Opsional) -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-100">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-paperclip text-primary mr-1"></i>
                    Lampiran Dokumen (Opsional)
                </label>
                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" 
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 file:transition cursor-pointer">
                <p class="text-xs text-gray-400 mt-2">
                    <i class="bi bi-info-circle"></i> Format: PDF, JPG, PNG | Maksimal 2MB
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="btn-primary-elegant flex items-center justify-center gap-2 flex-1">
                    <i class="bi bi-send"></i>
                    Kirim Permohonan
                </button>
                <a href="{{ route('masyarakat.dashboard') }}" class="px-6 py-3 border border-gray-200 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Preview Icon Script -->
<script>
document.querySelector('select[name="jenis_surat"]').addEventListener('change', function(e) {
    const icons = {
        'Surat Keterangan Tidak Mampu': 'bi-cash-stack',
        'Surat Domisili': 'bi-house',
        'Surat Pengantar KTP': 'bi-person-vcard',
        'Surat Keterangan Usaha': 'bi-briefcase',
        'Surat Kelahiran': 'bi-heart-fill',
        'Surat Kematian': 'bi-cross',
    };
    // Bisa dikembangkan untuk preview icon
});
</script>
@endsection