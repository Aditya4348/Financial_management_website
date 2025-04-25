@extends('user.layouts.app')


@section('Sub_title', 'Settings')
@section('content')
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
@endsection
