<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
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


        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Settings</h1>
                <div class="flex items-center">
                    <span class="mr-2 text-gray-600">Welcome, Admin</span>
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>

            <!-- Settings Tabs -->
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="border-b">
                    <div class="flex">
                        <button class="px-6 py-3 border-b-2 border-blue-500 text-blue-500 font-medium">Account Settings</button>
                        <button class="px-6 py-3 text-gray-600 hover:text-blue-500">Category Management</button>
                        <button class="px-6 py-3 text-gray-600 hover:text-blue-500">User Management</button>
                        <button class="px-6 py-3 text-gray-600 hover:text-blue-500">System Settings</button>
                    </div>
                </div>

                <!-- Form Contents -->
                <div class="p-6">
                    <div class="mb-8">
                        <h3 class="text-lg font-medium mb-4">Profile Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" value="Admin User" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input type="email" value="admin@example.com" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input type="text" value="+62 812-3456-7890" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <select class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option>Admin</option>
                                    <option>User</option>
                                    <option>Viewer</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-medium mb-4">Security Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                                <input type="password" placeholder="••••••••" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                                <input type="password" placeholder="••••••••" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                                <input type="password" placeholder="••••••••" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-medium mb-4">Notification Preferences</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <input type="checkbox" id="email_notifications" class="h-4 w-4 text-blue-500 focus:ring-blue-500 border-gray-300 rounded" checked>
                                <label for="email_notifications" class="ml-2 block text-sm text-gray-700">Email Notifications</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="sms_notifications" class="h-4 w-4 text-blue-500 focus:ring-blue-500 border-gray-300 rounded" checked>
                                <label for="sms_notifications" class="ml-2 block text-sm text-gray-700">SMS Notifications</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="push_notifications" class="h-4 w-4 text-blue-500 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="push_notifications" class="ml-2 block text-sm text-gray-700">Push Notifications</label>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6 flex justify-end">
                        <button class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg mr-2">Cancel</button>
                        <button class="px-4 py-2 bg-blue-500 text-white rounded-lg">Save Changes</button>
                    </div>
                </div>
            </div>

            <!-- Category Management Section (initially hidden) -->
            <div class="bg-white rounded-lg shadow mb-8 hidden">
                <div class="p-6 border-b flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">Category Management</h2>
                    <button class="px-4 py-2 bg-blue-500 text-white rounded-lg flex items-center text-sm">
                        <i class="fas fa-plus mr-2"></i>
                        Add New Category
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-sm">
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Category Name</th>
                                <th class="px-6 py-3">Type</th>
                                <th class="px-6 py-3">Color</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">1</td>
                                <td class="px-6 py-4 text-sm">Income</td>
                                <td class="px-6 py-4 text-sm">Income</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="w-6 h-6 rounded-full bg-green-500"></div>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">2</td>
                                <td class="px-6 py-4 text-sm">Food</td>
                                <td class="px-6 py-4 text-sm">Expense</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="w-6 h-6 rounded-full bg-yellow-500"></div>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">3</td>
                                <td class="px-6 py-4 text-sm">Utilities</td>
                                <td class="px-6 py-4 text-sm">Expense</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="w-6 h-6 rounded-full bg-blue-500"></div>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">4</td>
                                <td class="px-6 py-4 text-sm">Shopping</td>
                                <td class="px-6 py-4 text-sm">Expense</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="w-6 h-6 rounded-full bg-purple-500"></div>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- User Management Section (initially hidden) -->
            <div class="bg-white rounded-lg shadow mb-8 hidden">
                <div class="p-6 border-b flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">User Management</h2>
                    <button class="px-4 py-2 bg-blue-500 text-white rounded-lg flex items-center text-sm">
                        <i class="fas fa-plus mr-2"></i>
                        Add New User
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-sm">
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Role</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">1</td>
                                <td class="px-6 py-4 text-sm">Admin User</td>
                                <td class="px-6 py-4 text-sm">admin@example.com</td>
                                <td class="px-6 py-4 text-sm">Admin</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">2</td>
                                <td class="px-6 py-4 text-sm">John Doe</td>
                                <td class="px-6 py-4 text-sm">john@example.com</td>
                                <td class="px-6 py-4 text-sm">User</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">3</td>
                                <td class="px-6 py-4 text-sm">Jane Smith</td>
                                <td class="px-6 py-4 text-sm">jane@example.com</td>
                                <td class="px-6 py-4 text-sm">User</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Inactive</span>
                                </td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>