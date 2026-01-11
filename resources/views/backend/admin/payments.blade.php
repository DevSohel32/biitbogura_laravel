@extends('backend.admin.layout.master')
@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Payment Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Track fees collection, payments and student dues
                    </p>
                </div>
                <button
                    class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-download" aria-hidden="true">
                        <path d="M12 15V3"></path>
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <path d="m7 10 5 5 5-5"></path>
                    </svg>Export Report
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-dollar-sign text-green-600" aria-hidden="true">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <span
                            class="text-xs text-green-600 font-roboto bg-green-50 px-2 py-1 rounded-full whitespace-nowrap">+12.5%</span>
                    </div>
                    <p class="text-2xl font-poppins font-semibold text-dark mb-1">
                        ৳45.2L
                    </p>
                    <p class="text-sm text-gray-500 font-inter">
                        Total Collected
                    </p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-trending-up text-blue-600" aria-hidden="true">
                                <path d="M16 7h6v6"></path>
                                <path d="m22 7-8.5 8.5-5-5L2 17"></path>
                            </svg>
                        </div>
                        <span
                            class="text-xs text-blue-600 font-roboto bg-blue-50 px-2 py-1 rounded-full whitespace-nowrap">This
                            Month</span>
                    </div>
                    <p class="text-2xl font-poppins font-semibold text-dark mb-1">
                        ৳8.5L
                    </p>
                    <p class="text-sm text-gray-500 font-inter">
                        Monthly Collection
                    </p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-alert text-orange-600" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" x2="12" y1="8" y2="12"></line>
                                <line x1="12" x2="12.01" y1="16" y2="16"></line>
                            </svg>
                        </div>
                        <span
                            class="text-xs text-orange-600 font-roboto bg-orange-50 px-2 py-1 rounded-full whitespace-nowrap">Pending</span>
                    </div>
                    <p class="text-2xl font-poppins font-semibold text-dark mb-1">
                        ৳12.3L
                    </p>
                    <p class="text-sm text-gray-500 font-inter">Total Dues</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-users text-purple-600" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <span
                            class="text-xs text-purple-600 font-roboto bg-purple-50 px-2 py-1 rounded-full whitespace-nowrap">Active</span>
                    </div>
                    <p class="text-2xl font-poppins font-semibold text-dark mb-1">
                        1,847
                    </p>
                    <p class="text-sm text-gray-500 font-inter">
                        Paying Students
                    </p>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-2 mb-6 flex items-center gap-2">
                <button
                    class="flex-1 px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer bg-primary text-white">
                    Payment History</button><button
                    class="flex-1 px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100">
                    Student Dues</button><button
                    class="flex-1 px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100">
                    Analytics
                </button>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="md:col-span-2">
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                            aria-hidden="true">
                            <path d="m21 21-4.34-4.34"></path>
                            <circle cx="11" cy="11" r="8"></circle>
                        </svg><input placeholder="Search by student name or roll..."
                            class="w-full pl-10 pr-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                            type="text" />
                    </div>
                </div>
                <select
                    class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                    <option>All Status</option>
                    <option>Paid</option>
                    <option>Pending</option>
                    <option>Failed</option>
                </select><select
                    class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                    <option>All Methods</option>
                    <option>Bank Transfer</option>
                    <option>bKash</option>
                    <option>Nagad</option>
                    <option>Cash</option>
                </select><button
                    class="px-4 py-2.5 bg-primary text-white rounded-lg text-sm font-roboto hover:bg-primary/90 transition-colors flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-funnel" aria-hidden="true">
                        <path
                            d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                        </path>
                    </svg>Apply
                </button>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-light border-b border-gray-200">
                        <tr>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Student Name
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Roll Number
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Type
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Amount
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Method
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Date
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Md. Rakibul Hasan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                CSE-2021-001
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Tuition Fee
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-dark whitespace-nowrap">
                                ৳25,000
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-roboto whitespace-nowrap">Bank
                                    Transfer</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Paid</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Fatema Khatun
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                BBA-2021-045
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Tuition Fee
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-dark whitespace-nowrap">
                                ৳22,000
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-roboto whitespace-nowrap">bKash</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-14
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Paid</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Arif Rahman
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                EEE-2021-023
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Tuition Fee
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-dark whitespace-nowrap">
                                ৳24,000
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-roboto whitespace-nowrap">Nagad</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-13
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-yellow-100 text-yellow-700">Pending</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Nusrat Jahan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                CSE-2021-012
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Lab Fee
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-dark whitespace-nowrap">
                                ৳5,000
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-roboto whitespace-nowrap">Cash</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-12
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Paid</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Kamal Uddin
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                CE-2021-008
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Tuition Fee
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-dark whitespace-nowrap">
                                ৳23,000
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-roboto whitespace-nowrap">Bank
                                    Transfer</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-11
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Paid</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Sadia Islam
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                BBA-2021-067
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Tuition Fee
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-dark whitespace-nowrap">
                                ৳22,000
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-roboto whitespace-nowrap">bKash</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-10
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-red-100 text-red-700">Failed</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
