<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BuitenZorg - Pengabdian Masyarakat Kota Bogor</title>

    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom Theme Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#145A32',
                            dark: '#0F3D2E',
                            light: '#1E7A4D',
                        },
                        accent: {
                            gold: '#F4B400',
                            blue: '#2E86DE',
                        }
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                        'fade-in-up': 'fadeInUp 0.6s ease-out',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            overflow-x: hidden;
        }
        
        /* Gradient Background */
        .hero-gradient {
            background: linear-gradient(135deg, #0F3D2E 0%, #145A32 50%, #1E7A4D 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.3;
        }

        /* Card Hover Effect */
        .feature-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(20, 90, 50, 0.1);
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(15, 61, 46, 0.15);
            border-color: #145A32;
        }

        /* Button Styles */
        .btn-primary-gradient {
            background: linear-gradient(135deg, #145A32, #1E7A4D);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(20, 90, 50, 0.4);
            color: white;
        }

        .btn-outline-white {
            border: 2px solid white;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-outline-white:hover {
            background: white;
            color: #0F3D2E;
        }

        /* Floating Elements */
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        .floating-delay {
            animation: float 3s ease-in-out infinite 1.5s;
        }

        /* Section Spacing */
        section {
            padding: 80px 0;
        }

        /* Responsive Fixes */
        @media (max-width: 768px) {
            section { padding: 60px 0; }
            .hero-gradient { min-height: auto; padding: 100px 0 60px; }
        }
    </style>
</head>
<body class="antialiased">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center shadow-lg">
                        <i class="bi bi-house-door-fill text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-800">BuitenZorg</h1>
                        <p class="text-xs text-gray-500">Kota Bogor</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-6">
                    <a href="#fitur" class="text-gray-600 hover:text-primary transition font-medium">Fitur</a>
                    <a href="#cara-kerja" class="text-gray-600 hover:text-primary transition font-medium">Cara Kerja</a>
                    <a href="#tentang" class="text-gray-600 hover:text-primary transition font-medium">Tentang</a>
                    
                    @if (Route::has('login'))
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="text-primary font-semibold hover:text-primary-dark transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn-primary-gradient px-5 py-2.5 rounded-lg font-medium shadow-md">
                                Daftar Gratis
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-600" onclick="toggleMobileMenu()">
                    <i class="bi bi-list text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden hidden bg-white border-t" id="mobileMenu">
            <div class="px-4 py-4 space-y-3">
                <a href="#fitur" class="block text-gray-600 hover:text-primary py-2">Fitur</a>
                <a href="#cara-kerja" class="block text-gray-600 hover:text-primary py-2">Cara Kerja</a>
                <a href="#tentang" class="block text-gray-600 hover:text-primary py-2">Tentang</a>
                <hr>
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="block text-primary font-semibold py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="block btn-primary-gradient text-center py-2.5 rounded-lg font-medium">Daftar Gratis</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient min-h-screen flex items-center relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                
                <!-- Text Content -->
                <div data-aos="fade-right" data-aos-duration="1000">
                    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-white/90 text-sm mb-6">
                        <i class="bi bi-shield-check"></i>
                        <span>Resmi • Aman • Terpercaya</span>
                    </div>
                    
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                        Layanan Surat <span class="text-accent-gold">Online</span><br>
                        Warga Kota Bogor
                    </h1>
                    
                    <p class="text-lg text-white/85 mb-8 leading-relaxed max-w-xl">
                        Ajukan surat keterangan KTP, domisili, SKTM, dan lainnya secara digital. 
                        Proses cepat, tanpa antre, langsung dari rumah.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" class="btn-primary-gradient px-8 py-4 rounded-xl font-semibold text-lg shadow-lg text-center">
                            <i class="bi bi-person-plus me-2"></i>
                            Mulai Sekarang
                        </a>
                        <a href="#cara-kerja" class="btn-outline-white px-8 py-4 rounded-xl font-semibold text-lg text-center">
                            <i class="bi bi-play-circle me-2"></i>
                            Pelajari Lebih Lanjut
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4 mt-12 pt-8 border-t border-white/20">
                        <div>
                            <p class="text-3xl font-bold text-white">5K+</p>
                            <p class="text-sm text-white/70">Warga Terdaftar</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">98%</p>
                            <p class="text-sm text-white/70">Kepuasan</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">24/7</p>
                            <p class="text-sm text-white/70">Akses Online</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Image/Illustration -->
                <div class="relative hidden lg:block" data-aos="fade-left" data-aos-duration="1000">
                    <div class="relative">
                        <!-- Main Card -->
                        <div class="bg-white rounded-2xl shadow-2xl p-6 floating">
                            <div class="flex items-center gap-3 mb-4 pb-4 border-b">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-file-earmark-text text-primary text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Surat Domisili</p>
                                    <p class="text-xs text-gray-500">No: BZ/0234/202606</p>
                                </div>
                                <span class="ml-auto px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">
                                    <i class="bi bi-check-circle"></i> Disetujui
                                </span>
                            </div>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Nama</span>
                                    <span class="font-medium">Ahmad Fauzi</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Alamat</span>
                                    <span class="font-medium">Jl. Pajajaran No. 10</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Tanggal</span>
                                    <span class="font-medium">20 Jun 2026</span>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t flex justify-between items-center">
                                <span class="text-xs text-gray-400">Diterbitkan oleh BuitenZorg</span>
                                <i class="bi bi-qrcode text-3xl text-gray-300"></i>
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute -top-8 -right-8 bg-white rounded-xl shadow-xl p-4 floating-delay">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-clock-history text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Proses</p>
                                    <p class="font-semibold text-gray-800">&lt; 1 Hari</p>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl p-4 floating">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-shield-check text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Keamanan</p>
                                    <p class="font-semibold text-gray-800">Terverifikasi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#fitur" class="text-white/60 hover:text-white transition">
                <i class="bi bi-arrow-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary rounded-full text-sm font-medium mb-4">
                    ✨ Fitur Unggulan
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Layanan Lengkap untuk Warga Bogor
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Semua jenis surat administrasi kependudukan dapat diajukan melalui satu platform terintegrasi.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="feature-card bg-white rounded-2xl p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-5">
                        <i class="bi bi-person-vcard text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Laporan Perampokan</h3>
                    <p class="text-gray-600">Ajukan pengantar pembuatan atau perpanjangan KTP dan Kartu Keluarga secara online.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card bg-white rounded-2xl p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-5">
                        <i class="bi bi-house text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Domisili</h3>
                    <p class="text-gray-600">Dapatkan surat keterangan domisili untuk keperluan administrasi, kerja, atau pendidikan.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card bg-white rounded-2xl p-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-5">
                        <i class="bi bi-cash-stack text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">SKTM</h3>
                    <p class="text-gray-600">Surat Keterangan Tidak Mampu untuk bantuan pendidikan, kesehatan, atau sosial.</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card bg-white rounded-2xl p-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-5">
                        <i class="bi bi-heart-fill text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Kelahiran</h3>
                    <p class="text-gray-600">Pengantar pembuatan akta kelahiran untuk bayi yang baru lahir di wilayah Bogor.</p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card bg-white rounded-2xl p-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-5">
                        <i class="bi bi-cross text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Kematian</h3>
                    <p class="text-gray-600">Pengurusan surat keterangan kematian untuk keperluan administrasi waris atau pemakaman.</p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card bg-white rounded-2xl p-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-5">
                        <i class="bi bi-file-text text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Umum</h3>
                    <p class="text-gray-600">Berbagai jenis surat pengantar lainnya sesuai kebutuhan administrasi warga.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="cara-kerja" class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary rounded-full text-sm font-medium mb-4">
                    🔄 3 Langkah Mudah
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Cara Mengajukan Surat
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Proses yang sederhana dan transparan, pantau status pengajuan Anda secara real-time.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 relative">
                <!-- Connecting Line (Desktop) -->
                <div class="hidden md:block absolute top-12 left-1/4 right-1/4 h-0.5 bg-gradient-to-r from-primary/20 via-primary to-primary/20"></div>

                <!-- Step 1 -->
                <div class="relative text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-24 h-24 bg-white border-4 border-primary rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg z-10">
                        <span class="text-3xl font-bold text-primary">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Daftar & Login</h3>
                    <p class="text-gray-600">Buat akun dengan email dan lengkapi data profil Anda.</p>
                </div>

                <!-- Step 2 -->
                <div class="relative text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-24 h-24 bg-white border-4 border-primary rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg z-10">
                        <span class="text-3xl font-bold text-primary">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Ajukan Surat</h3>
                    <p class="text-gray-600">Pilih jenis surat, isi formulir, dan lampirkan dokumen pendukung.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-24 h-24 bg-white border-4 border-primary rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg z-10">
                        <span class="text-3xl font-bold text-primary">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Download PDF</h3>
                    <p class="text-gray-600">Setelah disetujui, unduh surat resmi dalam format PDF dengan QR Code.</p>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center mt-16">
                <a href="{{ route('register') }}" class="btn-primary-gradient inline-flex items-center gap-2 px-8 py-4 rounded-xl font-semibold text-lg shadow-lg">
                    <i class="bi bi-rocket-takeoff"></i>
                    Mulai Ajukan Surat Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="bg-gradient-to-br from-gray-50 to-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <span class="inline-block px-4 py-1.5 bg-primary/10 text-primary rounded-full text-sm font-medium mb-4">
                        🏛️ Tentang Kami
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                        BuitenZorg: Inovasi Layanan Publik Kota Bogor
                    </h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        BuitenZorg adalah platform digital pengabdian masyarakat yang dikembangkan untuk 
                        mempermudah warga Kota Bogor dalam mengurus administrasi kependudukan secara online.
                    </p>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Dengan sistem terintegrasi, kami berkomitmen memberikan layanan yang cepat, 
                        transparan, dan dapat diakses kapan saja dari mana saja.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <i class="bi bi-check-circle-fill text-primary text-xl mt-0.5"></i>
                            <span class="text-gray-700">100% Online</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="bi bi-check-circle-fill text-primary text-xl mt-0.5"></i>
                            <span class="text-gray-700">Proses Cepat</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="bi bi-check-circle-fill text-primary text-xl mt-0.5"></i>
                            <span class="text-gray-700">Aman & Privat</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="bi bi-check-circle-fill text-primary text-xl mt-0.5"></i>
                            <span class="text-gray-700">Gratis</span>
                        </div>
                    </div>
                </div>

                <div class="relative" data-aos="fade-left">
                    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center">
                                <i class="bi bi-building text-3xl text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Pemerintah Kota Bogor</h4>
                                <p class="text-sm text-gray-500">Dinas Kependudukan & Pencatatan Sipil</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                                <i class="bi bi-geo-alt-fill text-primary"></i>
                                <span class="text-gray-700">Jl. Ir. H. Juanda No. 95, Bogor</span>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                                <i class="bi bi-telephone-fill text-primary"></i>
                                <span class="text-gray-700">(0251) 8312-345</span>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                                <i class="bi bi-envelope-fill text-primary"></i>
                                <span class="text-gray-700">layanan@bogorkota.go.id</span>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t">
                            <p class="text-sm text-gray-500 italic">
                                "Mewujudkan Bogor yang Maju, Sejahtera, dan Berbudaya melalui Layanan Digital"
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-primary py-20">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6" data-aos="fade-up">
                Siap Mengurus Surat Secara Online?
            </h2>
            <p class="text-lg text-white/85 mb-10 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Bergabunglah dengan ribuan warga Bogor yang telah merasakan kemudahan layanan digital BuitenZorg.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('register') }}" class="bg-white text-primary px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:bg-gray-100 transition">
                    Daftar Gratis Sekarang
                </a>
                <a href="{{ route('login') }}" class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white/10 transition">
                    Sudah Punya Akun? Masuk
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <!-- Brand -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                            <i class="bi bi-house-door-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">BuitenZorg</h3>
                            <p class="text-xs text-gray-400">Pengabdian Masyarakat Bogor</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-md">
                        Platform digital untuk mempermudah warga Kota Bogor dalam mengurus administrasi 
                        kependudukan secara online, cepat, dan terpercaya.
                    </p>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Surat KTP</a></li>
                        <li><a href="#" class="hover:text-white transition">Surat Domisili</a></li>
                        <li><a href="#" class="hover:text-white transition">SKTM</a></li>
                        <li><a href="#" class="hover:text-white transition">Surat Kelahiran</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Bantuan</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Panduan Penggunaan</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-white transition">Laporkan Masalah</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-400">
                    &copy; {{ date('Y') }} <strong>BuitenZorg</strong>. All rights reserved.
                </p>
                <div class="flex items-center gap-4">
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white transition"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS Animations
        AOS.init({
            once: true,
            offset: 100,
            duration: 800,
            easing: 'ease-out-cubic',
        });

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-md');
                navbar.classList.replace('bg-white/90', 'bg-white');
            } else {
                navbar.classList.remove('shadow-md');
                navbar.classList.replace('bg-white', 'bg-white/90');
            }
        });

        // Smooth Scroll for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Close mobile menu if open
                    document.getElementById('mobileMenu')?.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>