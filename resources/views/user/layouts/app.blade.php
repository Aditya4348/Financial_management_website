<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800">Web Keuangan</h1>
            </div>
            <nav class="mt-6">
                <a href="{{ route('user.dashboard') }}"
                    class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Transaction Menu -->
                <div class="relative">
                    <button id="transactionDropdown" onclick="toggleTransactionMenu()"
                        class="w-full flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                        <i class="fas fa-exchange-alt mr-3"></i>
                        <span>Menu Transaksi</span>
                        <i class="fas fa-chevron-down ml-auto transition-transform duration-300" id="dropdownIcon"></i>
                    </button>
                    <div id="transactionMenu" class="hidden w-full bg-white shadow-inner">
                        <a href="{{route('user.Transaksi.create', ['id' => auth()->user()->id])}}"
                            onclick="showScreen('depositScreen')"
                            class="flex items-center px-10 py-2 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                            <i class="fas fa-arrow-down mr-3"></i>
                            <span>Transaksi</span>
                        </a>
                    </div>
                </div>

                <a href="{{route('user.histori')}}"
                    class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-history mr-3"></i>
                    <span>History</span>
                </a>
                <a href="{{route('user.Setting.show', ['id' => auth()->user()->id])}}"
                    class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-cog mr-3"></i>
                    <span>Settings</span>
                </a>
                <form action="{{ route('logout') }}" method="POST"
                    class="flex items-center py-3 px-4 text-gray-300 hover:bg-blue-50 mt-auto rounded-md transition duration-200 ease-in-out">
                    @csrf
                    <button type="submit"
                        class="flex items-center text-sm font-semibold text-white py-2 px-6 rounded-md bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-opacity-50">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">@yield('Sub_title')</h1>
                <div class="flex items-center">
                    <span class="mr-2 text-gray-600">Welcome, User</span>
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>



            @yield('content')

        </div>

        <script>
            // Toggle transaksi dropdown
            const dropdownBtn = document.getElementById("transactionDropdown");
            const dropdownMenu = document.getElementById("transactionMenu");
            const dropdownIcon = document.getElementById("dropdownIcon");
        
            dropdownBtn.addEventListener("click", function () {
                dropdownMenu.classList.toggle("hidden");
                dropdownIcon.classList.toggle("rotate-180");
            });
        
            // Hide all transaction screens
            function showScreen(screenId) {
                const screens = document.querySelectorAll('.transaction-screen');
                screens.forEach(screen => {
                    screen.classList.add('hidden');
                });
                document.getElementById(screenId).classList.remove('hidden');
            }
        </script>
</body>

</html>