<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BuitenZorg - Pengabdian Masyarakat') }}</title>

    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Tailwind CSS via CDN (untuk development) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                        bg: {
                            DEFAULT: '#F5F7F6',
                            card: '#FFFFFF',
                        },
                        status: {
                            waiting: '#F4B400',
                            info: '#2E86DE',
                            success: '#27AE60',
                            danger: '#E74C3C',
                        }
                    },
                    boxShadow: {
                        'soft': '0 4px 12px rgba(0,0,0,0.08)',
                        'hover': '0 8px 24px rgba(0,0,0,0.12)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F5F7F6;
            color: #2D3748;
        }
        
        /* Gradient Navbar */
        .navbar-gradient {
            background: linear-gradient(135deg, #0F3D2E 0%, #145A32 100%);
        }
        
        /* Card Style */
        .card-elegant {
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .card-elegant:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        
        /* Button Primary */
        .btn-primary-elegant {
            background: #145A32;
            color: white;
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary-elegant:hover {
            background: #1E7A4D;
            transform: translateY(-1px);
        }
        
        /* Status Badge */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .badge-menunggu { background: #FFF8E1; color: #B48100; }
        .badge-disetujui { background: #E3F2FD; color: #1E7A4D; }
        .badge-ditolak { background: #FFEBEE; color: #C0392B; }
        
        /* Stat Card */
        .stat-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 12px;
        }
        .stat-card.total { background: #E8F5E9; }
        .stat-card.pending { background: #FFF8E1; }
        .stat-card.approved { background: #E3F2FD; }
        .stat-card.rejected { background: #FFEBEE; }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        /* Table Hover */
        .table-row-hover:hover {
            background: #F8FAFC;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="navbar-gradient text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-house-door-fill text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">BuitenZorg</h1>
                        <p class="text-xs text-white/70">Pengabdian Masyarakat Bogor</p>
                    </div>
                </div>
                
                <!-- User Menu -->
                @auth
                <div class="flex items-center gap-4">
                    <div class="hidden md:flex items-center gap-2">
                        <i class="bi bi-person-circle text-xl"></i>
                        <div class="text-sm">
                            <p class="font-medium">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-white/70 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="p-2 hover:bg-white/10 rounded-lg transition" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 py-6">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mb-4">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg flex items-center gap-3 animate-fade-in">
                    <i class="bi bi-check-circle-fill text-xl"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 mb-4">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg flex items-center gap-3 animate-fade-in">
                    <i class="bi bi-x-circle-fill text-xl"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-7xl mx-auto px-4 mb-4">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded-lg animate-fade-in">
                    <strong class="font-bold"><i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan:</strong>
                    <ul class="list-disc list-inside mt-2 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm">&copy; {{ date('Y') }} <strong>BuitenZorg</strong> - Sistem Pengabdian Masyarakat Kota Bogor</p>
            <p class="text-xs text-gray-400 mt-1">Dibuat dengan ❤️ untuk kemajuan bersama</p>
        </div>
    </footer>

    <!-- SweetAlert Auto Close -->
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                position: 'top-end',
                toast: true
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 4000,
                showConfirmButton: false,
                position: 'top-end',
                toast: true
            });
        @endif
    </script>
    
    @vite(['resources/js/app.js'])
</body>
</html>