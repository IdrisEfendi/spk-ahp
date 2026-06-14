<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK AHP - Sistem Pendukung Keputusan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: { primary: { 600: '#4f46e5', 700: '#4338ca', 800: '#3730a3', 900: '#312e81' } }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen font-sans">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <div class="max-w-lg w-full text-center">
            <div class="w-20 h-20 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                <i class="fas fa-project-diagram text-primary-600 text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">SPK AHP</h1>
            <p class="text-lg text-gray-600 mb-8">
                Sistem Pendukung Keputusan menggunakan Metode Analytical Hierarchy Process (AHP)
            </p>

            <div class="grid grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <i class="fas fa-list-check text-indigo-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-700">Kriteria</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <i class="fas fa-calculator text-blue-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-700">AHP</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <i class="fas fa-trophy text-yellow-500 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-700">Ranking</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition shadow-lg">
                            <i class="fas fa-th-large mr-2"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-8 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-gray-700 rounded-xl font-semibold hover:bg-gray-100 transition border border-gray-200">
                                <i class="fas fa-user-plus mr-2"></i> Daftar
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </div>
</body>
</html>
