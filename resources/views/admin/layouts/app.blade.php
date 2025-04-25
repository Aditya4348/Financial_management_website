<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white">
            <div class="p-4">
                <h2 class="text-2xl font-bold">Admin Panel</h2>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.index') }}" class="{{request()->routeIs('admin.index')? 'bg-gray-700 text-gray-300' : 'hover:bg-gray-700 text-white' }} flex items-center py-3 px-4">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('transaksi.index') }}" class="{{request()->routeIs('transaksi.index') ? 'bg-gray-700 text-gray-300' : 'hover:bg-gray-700 text-white' }} flex items-center py-3 px-4">
                    <i class="fas fa-history mr-3"></i>
                    History
                </a>
                <a href="{{ route('admin.show',  auth()->user()->id) }}" class="{{request()->routeIs('admin.show')? 'bg-gray-700 text-gray-300' : 'hover:bg-gray-700 text-white' }} flex items-center py-3 px-4">
                    <i class="fas fa-cog mr-3"></i>
                    Settings
                </a>
                <form action="{{ route('logout') }}" method="POST" class="flex items-center py-3 px-4 text-gray-300 hover:bg-gray-700 mt-auto rounded-md transition duration-200 ease-in-out">
                    @csrf
                    <button type="submit" class="flex items-center text-sm font-semibold text-white py-2 px-6 rounded-md bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-opacity-50">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Logout
                    </button>
                </form>                
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <!-- Top Navigation -->
            <div class="bg-white shadow-md p-4 flex justify-between items-center">
                <h1 class="text-xl font-bold">@yield('title_page')</h1>
                <div class="flex items-center">
                    <span class="mr-2">Rahel</span>
                    <img src="" alt="User" class="w-8 h-8 rounded-full">
                </div>
            </div>

            @yield('content')
        </div>
    </div>
</body>
</html>
