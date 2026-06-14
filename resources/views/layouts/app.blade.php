<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPK AHP') - SPK AHP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media (min-width: 1024px) {
            .sidebar { width: 256px; transition: width 0.3s ease; }
            .sidebar.collapsed { width: 70px !important; }
            .sidebar.collapsed .sidebar-text { display: none; }
            .sidebar.collapsed .sidebar-header-text { display: none; }
            .sidebar.collapsed .nav-item { justify-content: center; }
            .sidebar.collapsed .nav-item i { margin-right: 0; }
            .main-content { transition: margin-left 0.3s ease; margin-left: 256px; }
            .main-content.expanded { margin-left: 70px; }
        }
        .sidebar-overlay { display: none; }
        .sidebar-overlay.show { display: block; }
        .dropdown-menu { display: none; }
        .dropdown-menu.show { display: block; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans">
    {{-- Sidebar Overlay (mobile) --}}
    <div id="sidebarOverlay" class="sidebar-overlay fixed inset-0 bg-black/50 z-40 lg:hidden" onclick="closeSidebar()"></div>

    <div class="flex min-h-screen lg:h-screen">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-primary-700 text-white flex flex-col z-50 transition-transform -translate-x-full lg:translate-x-0" style="width: 256px;">
            {{-- Sidebar Header --}}
            <div class="flex items-center justify-between px-4 py-4 border-b border-primary-600 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-project-diagram text-primary-600 text-lg"></i>
                    </div>
                    <span class="sidebar-header-text font-bold text-lg tracking-tight whitespace-nowrap">SPK AHP</span>
                </div>
                <button onclick="closeSidebar()" class="lg:hidden text-primary-200 hover:text-white">
                    <i class="fas fa-times text-lg"></i>
                </button>
                <button onclick="toggleDesktopSidebar()" class="sidebar-text text-primary-200 hover:text-white hidden lg:block">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-th-large w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Dashboard</span>
                </a>

                <div class="pt-3 pb-1">
                    <p class="sidebar-text px-3 text-xs font-semibold text-primary-300 uppercase tracking-wider whitespace-nowrap">Master Data</p>
                </div>

                <a href="{{ route('kriteria.index') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('kriteria.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-list-check w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Kriteria</span>
                </a>

                <a href="{{ route('alternatif.index') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('alternatif.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-boxes-stacked w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Alternatif</span>
                </a>

                <div class="pt-3 pb-1">
                    <p class="sidebar-text px-3 text-xs font-semibold text-primary-300 uppercase tracking-wider whitespace-nowrap">Perhitungan</p>
                </div>

                <a href="{{ route('perhitungan.index') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('perhitungan.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-calculator w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Perhitungan AHP</span>
                </a>

                <a href="{{ route('penilaian.index') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('penilaian.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-pen-to-square w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Penilaian</span>
                </a>

                <div class="pt-3 pb-1">
                    <p class="sidebar-text px-3 text-xs font-semibold text-primary-300 uppercase tracking-wider whitespace-nowrap">Laporan</p>
                </div>

                <a href="{{ route('laporan.kriteria') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('laporan.kriteria') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-file-lines w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Laporan Kriteria</span>
                </a>

                <a href="{{ route('laporan.alternatif') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('laporan.alternatif') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-file-lines w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Laporan Alternatif</span>
                </a>

                <div class="pt-3 pb-1">
                    <p class="sidebar-text px-3 text-xs font-semibold text-primary-300 uppercase tracking-wider whitespace-nowrap">Sampah</p>
                </div>

                <a href="{{ route('kriteria.trash') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('kriteria.trash') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-trash-can w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Sampah Kriteria</span>
                </a>

                <a href="{{ route('alternatif.trash') }}" class="nav-item flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('alternatif.trash') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-600' }}">
                    <i class="fas fa-trash-can w-5 text-center flex-shrink-0"></i>
                    <span class="sidebar-text ml-3 whitespace-nowrap">Sampah Alternatif</span>
                </a>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div id="mainContent" class="main-content flex-1 flex flex-col min-h-screen w-full">
            {{-- Top Navbar --}}
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
                <div class="flex items-center justify-between px-4 sm:px-6 py-3">
                    <div class="flex items-center space-x-4">
                        <button onclick="openSidebar()" class="text-gray-500 hover:text-gray-700 lg:hidden">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        @yield('breadcrumb')
                    </div>

                    <div class="flex items-center space-x-2 sm:space-x-4">
                        <div class="relative">
                            <button onclick="toggleDropdown('userDropdown')" class="flex items-center space-x-2 text-sm text-gray-700 hover:text-primary-600 focus:outline-none">
                                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-primary-600 text-sm"></i>
                                </div>
                                <span class="hidden sm:inline font-medium">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs hidden sm:inline"></i>
                            </button>
                            <div id="userDropdown" class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-user-cog w-4 mr-2"></i> Profile
                                </a>
                                <hr class="my-1 border-gray-100">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt w-4 mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6">
                @if (session('success'))
                    <div id="toast-success" class="mb-4 flex items-center w-full max-w-md p-4 text-gray-500 bg-white rounded-lg shadow" role="alert">
                        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="ml-3 text-sm font-normal">{{ session('success') }}</div>
                        <button onclick="this.parentElement.remove()" type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div id="toast-error" class="mb-4 flex items-center w-full max-w-md p-4 text-gray-500 bg-white rounded-lg shadow" role="alert">
                        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ml-3 text-sm font-normal">{{ session('error') }}</div>
                        <button onclick="this.parentElement.remove()" type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 flex items-start w-full max-w-md p-4 text-gray-500 bg-white rounded-lg shadow" role="alert">
                        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg mt-0.5">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ml-3 text-sm font-normal">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button onclick="this.parentElement.remove()" type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-t border-gray-200 px-4 sm:px-6 py-4">
                <p class="text-center text-xs sm:text-sm text-gray-500">
                    &copy; {{ date('Y') }} SPK AHP - Sistem Pendukung Keputusan Metode AHP
                </p>
            </footer>
        </div>
    </div>

    <script>
        function openSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.add('show');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.add('-translate-x-full');
            overlay.classList.remove('show');
        }

        function toggleDesktopSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        }

        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            dropdown.classList.toggle('show');
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.relative')) {
                document.querySelectorAll('.dropdown-menu').forEach(function(el) {
                    el.classList.remove('show');
                });
            }
        });

        setTimeout(function() {
            var toastSuccess = document.getElementById('toast-success');
            var toastError = document.getElementById('toast-error');
            if (toastSuccess) toastSuccess.remove();
            if (toastError) toastError.remove();
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>
