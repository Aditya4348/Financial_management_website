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
                <h1 class="text-2xl font-bold text-gray-800">Finance App</h1>
            </div>
            <nav class="mt-6">
                <a href="{{ route('user.dashboard') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Transaction Menu -->
                <div class="relative">
                    <button id="transactionDropdown" onclick="toggleTransactionMenu()" class="w-full flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                        <i class="fas fa-exchange-alt mr-3"></i>
                        <span>Transaksi</span>
                        <i class="fas fa-chevron-down ml-auto transition-transform duration-300" id="dropdownIcon"></i>
                    </button>
                    <div id="transactionMenu" class="hidden w-full bg-white shadow-inner">
                        <a href="#" onclick="showScreen('depositScreen')" class="flex items-center px-10 py-2 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                            <i class="fas fa-arrow-down mr-3"></i>
                            <span>Setor Tunai</span>
                        </a>
                        <a href="#" onclick="showScreen('withdrawalScreen')" class="flex items-center px-10 py-2 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                            <i class="fas fa-arrow-up mr-3"></i>
                            <span>Tarik Tunai</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('user.history') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-history mr-3"></i>
                    <span>History</span>
                </a>
                <a href="{{ route('user.settings') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-cog mr-3"></i>
                    <span>Settings</span>
                </a>
                <a href="{{ route('logout') }}"
                    class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>


        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                <div class="flex items-center">
                    <span class="mr-2 text-gray-600">Welcome, User</span>
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>

            @yield('content')

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Income Card -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">Total Pemasukan</h2>
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <i class="fas fa-arrow-down text-green-500"></i>
                        </div>
                    </div>
                    <div class="flex items-end">
                        <span class="text-3xl font-bold text-gray-800">Rp 12,500,000</span>
                        <span class="ml-2 text-sm text-green-500 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i>
                            12%
                        </span>
                    </div>
                </div>

                <!-- Expense Card -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">Total Pengeluaran</h2>
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-arrow-up text-red-500"></i>
                        </div>
                    </div>
                    <div class="flex items-end">
                        <span class="text-3xl font-bold text-gray-800">Rp 8,250,000</span>
                        <span class="ml-2 text-sm text-red-500 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i>
                            8%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h2 class="text-lg font-semibold text-gray-800">Recent Transactions</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-sm">
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3">Category</th>
                                <th class="px-6 py-3">Amount</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t">
                                <td class="px-6 py-4 text-sm">Apr 22, 2025</td>
                                <td class="px-6 py-4 text-sm">Salary Payment</td>
                                <td class="px-6 py-4 text-sm">Income</td>
                                <td class="px-6 py-4 text-sm font-semibold text-green-500">+Rp 5,000,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t">
                                <td class="px-6 py-4 text-sm">Apr 20, 2025</td>
                                <td class="px-6 py-4 text-sm">Grocery Shopping</td>
                                <td class="px-6 py-4 text-sm">Food</td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 350,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t">
                                <td class="px-6 py-4 text-sm">Apr 18, 2025</td>
                                <td class="px-6 py-4 text-sm">Electricity Bill</td>
                                <td class="px-6 py-4 text-sm">Utilities</td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 450,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t">
                                <td class="px-6 py-4 text-sm">Apr 15, 2025</td>
                                <td class="px-6 py-4 text-sm">Freelance Project</td>
                                <td class="px-6 py-4 text-sm">Income</td>
                                <td class="px-6 py-4 text-sm font-semibold text-green-500">+Rp 2,500,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t">
                                <td class="px-6 py-4 text-sm">Apr 10, 2025</td>
                                <td class="px-6 py-4 text-sm">Internet Bill</td>
                                <td class="px-6 py-4 text-sm">Utilities</td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 300,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 text-center">
                    <a href="{{ route('user.history') }}" class="text-blue-500 hover:underline text-sm font-medium">View All Transactions</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
