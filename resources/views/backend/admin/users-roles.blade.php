@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        User &amp; Role Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Manage system users and their access permissions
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
                    </svg>Add User
                </button>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-2 mb-6 flex items-center gap-2">
                <button
                    class="flex-1 px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer bg-primary text-white">
                    Users</button><button
                    class="flex-1 px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100">
                    Roles &amp; Permissions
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
                        </svg><input placeholder="Search by name or email..."
                            class="w-full pl-10 pr-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                            type="text" />
                    </div>
                </div>
                <select
                    class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                    <option>All Roles</option>
                    <option>Super Admin</option>
                    <option>Admin</option>
                    <option>Department Head</option>
                    <option>Office Staff</option>
                </select><select
                    class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                    <option>All Status</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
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
                                Email
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Role
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Last Login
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
                                    src="assets/img_res/53e9a5a553bf547ad354a6675b25c01f-1.jpg" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Dr. Abdul Karim
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                karim@biit.edu.bd
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-red-100 text-red-700">Super
                                    Admin</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15 10:30 AM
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
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=user-002&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Nasrin Sultana
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                nasrin@biit.edu.bd
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-blue-100 text-blue-700">Admin</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15 09:15 AM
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
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=user-003&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Mohammad Hasan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                hasan@biit.edu.bd
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-purple-100 text-purple-700">Department
                                    Head</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-14 04:20 PM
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
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=user-004&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Farhana Ahmed
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                farhana@biit.edu.bd
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Office
                                    Staff</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15 08:45 AM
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
                                    src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20professor%20formal%20attire%20professional%20academic%20portrait%20clean%20background%20confident%20experienced%20educator&width=100&height=100&seq=user-005&orientation=squarish" />
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Rafiqul Islam
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                rafiq@biit.edu.bd
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Office
                                    Staff</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-10 02:30 PM
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-gray-100 text-gray-700">Inactive</span>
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
        </div>
    </div>
@endsection
