<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>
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
                <a href="{{ route('welcome') }}"
                    class="flex items-center px-6 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-500">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>


<!-- Tambahkan Script Toggle Dropdown -->
<script>
    function toggleTransactionMenu() {
        const menu = document.getElementById('transactionMenu');
        const icon = document.getElementById('dropdownIcon');
        menu.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>


        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Transaction History</h1>
                <div class="flex items-center">
                    <span class="mr-2 text-gray-600">Welcome, User</span>
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>

            <!-- Transactions Table -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">All Transactions</h2>
                    <button class="px-4 py-2 bg-blue-500 text-white rounded-lg flex items-center text-sm">
                        <i class="fas fa-download mr-2"></i>
                        Export
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-sm">
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3">Category</th>
                                <th class="px-6 py-3">Amount</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0025</td>
                                <td class="px-6 py-4 text-sm">Apr 22, 2025</td>
                                <td class="px-6 py-4 text-sm">Salary Payment</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Income</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-green-500">+Rp 5,000,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0024</td>
                                <td class="px-6 py-4 text-sm">Apr 20, 2025</td>
                                <td class="px-6 py-4 text-sm">Grocery Shopping</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Food</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 350,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0023</td>
                                <td class="px-6 py-4 text-sm">Apr 18, 2025</td>
                                <td class="px-6 py-4 text-sm">Electricity Bill</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Utilities</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 450,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0022</td>
                                <td class="px-6 py-4 text-sm">Apr 15, 2025</td>
                                <td class="px-6 py-4 text-sm">Freelance Project</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Income</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-green-500">+Rp 2,500,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0021</td>
                                <td class="px-6 py-4 text-sm">Apr 10, 2025</td>
                                <td class="px-6 py-4 text-sm">Internet Bill</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Utilities</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 300,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0020</td>
                                <td class="px-6 py-4 text-sm">Apr 05, 2025</td>
                                <td class="px-6 py-4 text-sm">Shopping Mall</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Shopping</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 1,200,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0019</td>
                                <td class="px-6 py-4 text-sm">Apr 01, 2025</td>
                                <td class="px-6 py-4 text-sm">Rental Payment</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Housing</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 3,500,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0018</td>
                                <td class="px-6 py-4 text-sm">Mar 28, 2025</td>
                                <td class="px-6 py-4 text-sm">Transportation</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800">Transport</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 250,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0017</td>
                                <td class="px-6 py-4 text-sm">Mar 25, 2025</td>
                                <td class="px-6 py-4 text-sm">Medical Checkup</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-pink-100 text-pink-800">Healthcare</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-red-500">-Rp 750,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">#TR-0016</td>
                                <td class="px-6 py-4 text-sm">Mar 22, 2025</td>
                                <td class="px-6 py-4 text-sm">Salary Payment</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Income</span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-green-500">+Rp 5,000,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="p-4 border-t flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        Showing 1 to 10 of 120 entries
                    </div>
                    <div class="flex space-x-1">
                        <button class="px-3 py-1 border rounded text-sm text-gray-500 hover:bg-gray-50">Previous</button>
                        <button class="px-3 py-1 border rounded text-sm bg-blue-500 text-white">1</button>
                        <button class="px-3 py-1 border rounded text-sm text-gray-500 hover:bg-gray-50">2</button>
                        <button class="px-3 py-1 border rounded text-sm text-gray-500 hover:bg-gray-50">3</button>
                        <button class="px-3 py-1 border rounded text-sm text-gray-500 hover:bg-gray-50">4</button>
                        <button class="px-3 py-1 border rounded text-sm text-gray-500 hover:bg-gray-50">5</button>
                        <button class="px-3 py-1 border rounded text-sm text-gray-500 hover:bg-gray-50">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
