@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Student ID Card Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Generate, preview, and print student ID cards
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="px-6 py-3 bg-secondary text-white rounded-lg font-roboto hover:bg-secondary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-printer" aria-hidden="true">
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"></path>
                            <rect x="6" y="14" width="12" height="8" rx="1"></rect>
                        </svg>Bulk Print</button><button
                        class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-credit-card" aria-hidden="true">
                            <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                            <line x1="2" x2="22" y1="10" y2="10"></line>
                        </svg>Generate Cards
                    </button>
                </div>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                                aria-hidden="true">
                                <path d="m21 21-4.34-4.34"></path>
                                <circle cx="11" cy="11" r="8"></circle>
                            </svg><input placeholder="Search by name, student ID, department..."
                                class="w-full pl-10 pr-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                type="text" />
                        </div>
                    </div>
                    <select
                        class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                        <option>All Departments</option>
                        <option>Computer Technology</option>
                        <option>Electrical Technology</option>
                        <option>Business Administration</option>
                    </select><select
                        class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                        <option>All Status</option>
                        <option>Card Issued</option>
                        <option>Pending</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-credit-card text-primary" aria-hidden="true">
                                <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                                <line x1="2" x2="22" y1="10" y2="10"></line>
                            </svg>
                        </div>
                        <span class="text-xs text-accent font-roboto">+12%</span>
                    </div>
                    <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                        2,847
                    </h3>
                    <p class="text-sm text-gray-500 font-inter">
                        Total Cards Issued
                    </p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-secondary/10 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-user-plus text-secondary" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <line x1="19" x2="19" y1="8" y2="14"></line>
                                <line x1="22" x2="16" y1="11" y2="11"></line>
                            </svg>
                        </div>
                        <span class="text-xs text-accent font-roboto">+8%</span>
                    </div>
                    <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                        156
                    </h3>
                    <p class="text-sm text-gray-500 font-inter">Pending Cards</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-accent/10 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-printer text-accent" aria-hidden="true">
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"></path>
                                <rect x="6" y="14" width="12" height="8" rx="1"></rect>
                            </svg>
                        </div>
                        <span class="text-xs text-accent font-roboto">+24%</span>
                    </div>
                    <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                        342
                    </h3>
                    <p class="text-sm text-gray-500 font-inter">
                        Printed This Month
                    </p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-download text-yellow-600" aria-hidden="true">
                                <path d="M12 15V3"></path>
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <path d="m7 10 5 5 5-5"></path>
                            </svg>
                        </div>
                        <span class="text-xs text-red-500 font-roboto">-3%</span>
                    </div>
                    <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                        89
                    </h3>
                    <p class="text-sm text-gray-500 font-inter">
                        Downloaded PDFs
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-light border-b border-gray-200">
                        <tr>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Photo
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Student ID
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Name
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Department
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Session
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Blood Group
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Card Status
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <img alt="Md. Sohel Rana"
                                    class="w-12 h-12 rounded-lg object-cover object-top border-2 border-primary/20"
                                    src='assets/img_res/4da6ef92a5046f93d76aa5e3a9217a93.jpg' />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap font-medium">
                                BIIT-2025-0321
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Md. Sohel Rana
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Computer
                                    Technology</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2023-2024
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-roboto whitespace-nowrap">B+</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Issued</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <i class="ri-more-2-fill text-gray-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <img alt="Fatema Akter"
                                    class="w-12 h-12 rounded-lg object-cover object-top border-2 border-primary/20"
                                    src='assets/img_res/53e9a5a553bf547ad354a6675b25c01f.jpg' />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap font-medium">
                                BIIT-2025-0322
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Fatema Akter
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Business
                                    Administration</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2023-2024
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-roboto whitespace-nowrap">A+</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Issued</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <i class="ri-more-2-fill text-gray-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <img alt="Sabbir Ahmed"
                                    class="w-12 h-12 rounded-lg object-cover object-top border-2 border-primary/20"
                                    src='assets/img_res/a9c5f7f59d59fabb79832f8287c8c3ff.jpg' />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap font-medium">
                                BIIT-2025-0323
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Sabbir Ahmed
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Electrical
                                    Technology</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2023-2024
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-roboto whitespace-nowrap">O+</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-yellow-100 text-yellow-700">Pending</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <i class="ri-more-2-fill text-gray-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <img alt="Nusrat Jahan"
                                    class="w-12 h-12 rounded-lg object-cover object-top border-2 border-primary/20"
                                    src='assets/img_res/53e9a5a553bf547ad354a6675b25c01f.jpg' />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap font-medium">
                                BIIT-2025-0324
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Nusrat Jahan
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Computer
                                    Technology</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2023-2024
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-roboto whitespace-nowrap">AB+</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-yellow-100 text-yellow-700">Pending</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <i class="ri-more-2-fill text-gray-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <img alt="Tanvir Hossain"
                                    class="w-12 h-12 rounded-lg object-cover object-top border-2 border-primary/20"
                                    src='assets/img_res/4da6ef92a5046f93d76aa5e3a9217a93.jpg' />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap font-medium">
                                BIIT-2025-0325
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Tanvir Hossain
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Business
                                    Administration</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2023-2024
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-roboto whitespace-nowrap">B+</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Issued</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <i class="ri-more-2-fill text-gray-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <img alt="Sadia Rahman"
                                    class="w-12 h-12 rounded-lg object-cover object-top border-2 border-primary/20"
                                    src='assets/img_res/53e9a5a553bf547ad354a6675b25c01f.jpg' />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap font-medium">
                                BIIT-2025-0326
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Sadia Rahman
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Computer
                                    Technology</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2023-2024
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-roboto whitespace-nowrap">A+</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Issued</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <i class="ri-more-2-fill text-gray-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <p class="text-sm text-gray-500 font-inter">
                    Showing 1 to 6 of 2,847 students
                </p>
                <div class="flex items-center gap-2">
                    <button class="p-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-left text-gray-600" aria-hidden="true">
                            <path d="m15 18-6-6 6-6"></path>
                        </svg></button><button
                        class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-roboto whitespace-nowrap">
                        1</button><button
                        class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-roboto hover:bg-gray-50 transition-colors whitespace-nowrap cursor-pointer">
                        2</button><button
                        class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-roboto hover:bg-gray-50 transition-colors whitespace-nowrap cursor-pointer">
                        3</button><span class="px-2 text-gray-500">...</span><button
                        class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-roboto hover:bg-gray-50 transition-colors whitespace-nowrap cursor-pointer">
                        475</button><button
                        class="p-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-chevron-right text-gray-600" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
