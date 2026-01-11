@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Student Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Manage all student records and information
                    </p>
                </div>
                <button
                    class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-user-plus" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <line x1="19" x2="19" y1="8" y2="14"></line>
                        <line x1="22" x2="16" y1="11" y2="11"></line>
                    </svg>Add Student
                </button>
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
                            </svg><input placeholder="Search by name, roll, phone, email..."
                                class="w-full pl-10 pr-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                type="text" />
                        </div>
                    </div>
                    <select
                        class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                        <option>All Departments</option>
                        <option>CSE</option>
                        <option>EEE</option>
                        <option>BBA</option>
                    </select><select
                        class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                        <option>All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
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
                                Name
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Roll
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Phone
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Email
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Gender
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Department
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Status
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <img alt="Md. Rakibul Islam" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="assets/img_res/a9c5f7f59d59fabb79832f8287c8c3ff-1.jpg" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Md. Rakibul Islam
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024001
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01712345678
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                rakib@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Male
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <img alt="Fatema Akter" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-list-002&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Fatema Akter
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024002
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01823456789
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                fatema@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Female
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <img alt="Sabbir Ahmed" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-list-003&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Sabbir Ahmed
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024003
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01934567890
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                sabbir@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Male
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">EEE</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <img alt="Nusrat Jahan" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-list-004&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Nusrat Jahan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024004
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01645678901
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                nusrat@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Female
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <img alt="Tanvir Hossain" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-list-005&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Tanvir Hossain
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024005
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01756789012
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                tanvir@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Male
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-red-100 text-red-600">Inactive</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <img alt="Sadia Rahman" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-list-006&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Sadia Rahman
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024006
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01867890123
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                sadia@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Female
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <img alt="Mehedi Hasan" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-list-007&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Mehedi Hasan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024007
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01978901234
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                mehedi@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Male
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">EEE</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <img alt="Ayesha Siddika" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-list-008&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Ayesha Siddika
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024008
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01689012345
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                ayesha@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Female
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="relative">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-funnel text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <p class="text-sm text-gray-500 font-inter">
                    Showing 1 to 8 of 2,847 students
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
                        356</button><button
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
