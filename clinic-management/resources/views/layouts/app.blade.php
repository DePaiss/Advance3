<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Management System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#64748B'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="flex h-screen bg-gray-50">
        <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
            <div class="flex items-center justify-center h-16 bg-primary text-white">
                <h1 class="text-xl font-bold">Klinik Paiss</h1>
            </div>
            <nav class="mt-5 px-2">
                <a href="{{ route('dashboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('patients.index') }}" class="group flex items-center px-2 py-2 mt-1 text-sm font-medium rounded-md {{ request()->routeIs('patients.*') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-users mr-3"></i>
                    Data Pasien
                </a>
                <a href="{{ route('doctors.index') }}" class="group flex items-center px-2 py-2 mt-1 text-sm font-medium rounded-md {{ request()->routeIs('doctors.*') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-user-md mr-3"></i>
                    Dokter & Jadwal
                </a>
                <a href="{{ route('appointments.index') }}" class="group flex items-center px-2 py-2 mt-1 text-sm font-medium rounded-md {{ request()->routeIs('appointments.*') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-calendar-check mr-3"></i>
                    Rawat Jalan
                </a>
                <a href="{{ route('medical-records.index') }}" class="group flex items-center px-2 py-2 mt-1 text-sm font-medium rounded-md {{ request()->routeIs('medical-records.*') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-clipboard-list mr-3"></i>
                    Rekam Medis
                </a>
                <a href="{{ route('payments.index') }}" class="group flex items-center px-2 py-2 mt-1 text-sm font-medium rounded-md {{ request()->routeIs('payments.*') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-credit-card mr-3"></i>
                    Pembayaran
                </a>
                <a href="{{ route('reports.hospital') }}" class="group flex items-center px-2 py-2 mt-1 text-sm font-medium rounded-md {{ request()->routeIs('reports.*') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-bar mr-3"></i>
                    Laporan
                </a>
            </nav>
        </div>

        <!-- Main content -->
        <div class="flex flex-col flex-1 lg:ml-0">
            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                <div class="container mx-auto px-6 py-8">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.fixed');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>
</body>
</html>