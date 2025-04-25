<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Pages</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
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


        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Deposit Screen -->
            <div id="depositScreen" class="transaction-screen block">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="border-b pb-4 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Setor Tunai</h2>
                    </div>

                    <form>
                        
                        <!-- Amount -->
                        <div class="mb-6">
                            <label for="depositAmount" class="block text-sm font-medium text-gray-700 mb-2">
                                Amount (IDR)
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500">Rp</span>
                                </div>
                                <input type="number" id="depositAmount" class="pl-10 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0">
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="mb-6">
                            <label for="depositNotes" class="block text-sm font-medium text-gray-700 mb-2">
                                Description (Optional)
                            </label>
                            <textarea id="depositNotes" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Add notes about this deposit"></textarea>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="flex justify-end space-x-4">
                            <button type="button" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Proceed
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Withdrawal Screen -->
            <div id="withdrawalScreen" class="transaction-screen hidden">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="border-b pb-4 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Tarik Tunai</h2>
                    </div>

                    <form>
                        
                        <!-- Amount -->
                        <div class="mb-6">
                            <label for="withdrawAmount" class="block text-sm font-medium text-gray-700 mb-2">
                                Amount (IDR)
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500">Rp</span>
                                </div>
                                <input type="number" id="withdrawAmount" class="pl-10 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0">
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Daily withdrawal limit: Rp 10,000,000</p>
                        </div>
                        
                        <!-- Description -->
                        <div class="mb-6">
                            <label for="withdrawNotes" class="block text-sm font-medium text-gray-700 mb-2">
                                Description (Optional)
                            </label>
                            <textarea id="withdrawNotes" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Add notes about this withdrawal"></textarea>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="flex justify-end space-x-4">
                            <button type="button" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Proceed
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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