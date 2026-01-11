@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Teacher Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Manage faculty members and their information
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
                    </svg>Add Teacher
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
                            </svg><input placeholder="Search by name, designation, phone, email..."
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
                        <option>On Leave</option>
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
                                Designation
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Department
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Phone
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Email
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Experience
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
                                <img alt="Dr. Abdul Karim" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="assets/img_res/53e9a5a553bf547ad354a6675b25c01f.jpg" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Dr. Abdul Karim
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Professor
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01712345678
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                karim@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                15 years
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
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
                                <img alt="Nasrin Sultana" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=teacher-002&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Nasrin Sultana
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Associate Professor
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01823456789
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                nasrin@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                12 years
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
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
                                <img alt="Mohammad Hasan" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=teacher-003&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Mohammad Hasan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Assistant Professor
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">EEE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01934567890
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                hasan@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                8 years
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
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
                                <img alt="Farhana Ahmed" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=teacher-004&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Farhana Ahmed
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Lecturer
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01645678901
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                farhana@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5 years
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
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
                                <img alt="Rafiqul Islam" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=teacher-005&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Rafiqul Islam
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Senior Lecturer
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01756789012
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                rafiq@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                10 years
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Active</span>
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
                                <img alt="Sharmin Akter" class="w-12 h-12 rounded-full object-cover object-top"
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=teacher-006&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Sharmin Akter
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Lecturer
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">EEE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                01867890123
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                sharmin@biit.edu.bd
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                6 years
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-yellow-100 text-yellow-700">On
                                    Leave</span>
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
                    Showing 1 to 6 of 156 teachers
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
                        26</button><button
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
