@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Department Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Manage all academic departments and their resources
                    </p>
                </div>
                <button
                    class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-plus" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="M12 5v14"></path>
                    </svg>Add Department
                </button>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm mb-6">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                        aria-hidden="true">
                        <path d="m21 21-4.34-4.34"></path>
                        <circle cx="11" cy="11" r="8"></circle>
                    </svg><input placeholder="Search departments by name or code..."
                        class="w-full pl-10 pr-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                        type="text" />
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group cursor-pointer">
                <div class="bg-blue-500 p-6 relative">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="ri-computer-line text-3xl text-white"></i>
                        </div>
                        <div class="relative">
                            <button class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-white text-xl"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-poppins font-semibold text-white mb-1">
                            Computer Science &amp; Engineering
                        </h3>
                        <p class="text-white/80 text-sm font-inter">Code: CSE</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Head of Department
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Dr. Abdul Karim
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-users text-primary" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                847
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Students</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-graduation-cap text-secondary"
                                    aria-hidden="true">
                                    <path
                                        d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                    </path>
                                    <path d="M22 10v6"></path>
                                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                45
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Teachers</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-accent/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-open text-accent" aria-hidden="true">
                                    <path d="M12 7v14"></path>
                                    <path
                                        d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                8
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Labs</p>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 px-4 py-2.5 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                        View Department
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group cursor-pointer">
                <div class="bg-yellow-500 p-6 relative">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="ri-flashlight-line text-3xl text-white"></i>
                        </div>
                        <div class="relative">
                            <button class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-white text-xl"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-poppins font-semibold text-white mb-1">
                            Electrical &amp; Electronics Engineering
                        </h3>
                        <p class="text-white/80 text-sm font-inter">Code: EEE</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Head of Department
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Mohammad Hasan
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-users text-primary" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                623
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Students</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-graduation-cap text-secondary"
                                    aria-hidden="true">
                                    <path
                                        d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                    </path>
                                    <path d="M22 10v6"></path>
                                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                38
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Teachers</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-accent/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-open text-accent" aria-hidden="true">
                                    <path d="M12 7v14"></path>
                                    <path
                                        d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                6
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Labs</p>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 px-4 py-2.5 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                        View Department
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group cursor-pointer">
                <div class="bg-green-500 p-6 relative">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="ri-briefcase-line text-3xl text-white"></i>
                        </div>
                        <div class="relative">
                            <button class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-white text-xl"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-poppins font-semibold text-white mb-1">
                            Business Administration
                        </h3>
                        <p class="text-white/80 text-sm font-inter">Code: BBA</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Head of Department
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Nasrin Sultana
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-users text-primary" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                1377
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Students</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-graduation-cap text-secondary"
                                    aria-hidden="true">
                                    <path
                                        d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                    </path>
                                    <path d="M22 10v6"></path>
                                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                52
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Teachers</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-accent/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-open text-accent" aria-hidden="true">
                                    <path d="M12 7v14"></path>
                                    <path
                                        d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                4
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Labs</p>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 px-4 py-2.5 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                        View Department
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group cursor-pointer">
                <div class="bg-orange-500 p-6 relative">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="ri-building-line text-3xl text-white"></i>
                        </div>
                        <div class="relative">
                            <button class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-white text-xl"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-poppins font-semibold text-white mb-1">
                            Civil Engineering
                        </h3>
                        <p class="text-white/80 text-sm font-inter">Code: CE</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Head of Department
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Eng. Kamal Uddin
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-users text-primary" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                456
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Students</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-graduation-cap text-secondary"
                                    aria-hidden="true">
                                    <path
                                        d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                    </path>
                                    <path d="M22 10v6"></path>
                                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                28
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Teachers</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-accent/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-open text-accent" aria-hidden="true">
                                    <path d="M12 7v14"></path>
                                    <path
                                        d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                5
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Labs</p>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 px-4 py-2.5 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                        View Department
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group cursor-pointer">
                <div class="bg-purple-500 p-6 relative">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="ri-book-open-line text-3xl text-white"></i>
                        </div>
                        <div class="relative">
                            <button class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-white text-xl"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-poppins font-semibold text-white mb-1">
                            English Literature
                        </h3>
                        <p class="text-white/80 text-sm font-inter">Code: ENG</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Head of Department
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Dr. Farzana Begum
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-users text-primary" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                234
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Students</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-graduation-cap text-secondary"
                                    aria-hidden="true">
                                    <path
                                        d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                    </path>
                                    <path d="M22 10v6"></path>
                                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                18
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Teachers</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-accent/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-open text-accent" aria-hidden="true">
                                    <path d="M12 7v14"></path>
                                    <path
                                        d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                2
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Labs</p>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 px-4 py-2.5 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                        View Department
                    </button>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group cursor-pointer">
                <div class="bg-pink-500 p-6 relative">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="ri-calculator-line text-3xl text-white"></i>
                        </div>
                        <div class="relative">
                            <button class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-white text-xl"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-xl font-poppins font-semibold text-white mb-1">
                            Mathematics
                        </h3>
                        <p class="text-white/80 text-sm font-inter">Code: MATH</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Head of Department
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Prof. Aminul Haque
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-users text-primary" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                189
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Students</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-graduation-cap text-secondary"
                                    aria-hidden="true">
                                    <path
                                        d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                    </path>
                                    <path d="M22 10v6"></path>
                                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                15
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Teachers</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-accent/10 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-open text-accent" aria-hidden="true">
                                    <path d="M12 7v14"></path>
                                    <path
                                        d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-lg font-poppins font-semibold text-dark">
                                3
                            </p>
                            <p class="text-xs text-gray-500 font-inter">Labs</p>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 px-4 py-2.5 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                        View Department
                    </button>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-poppins font-semibold text-dark">
                    All Departments
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-light border-b border-gray-200">
                        <tr>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Department
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Code
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                HOD
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Students
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Teachers
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Labs
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                        <i class="ri-computer-line text-xl text-white"></i>
                                    </div>
                                    <span class="text-sm font-inter text-dark whitespace-nowrap">Computer Science &amp;
                                        Engineering</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Dr. Abdul Karim
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                847
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                45
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                8
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-eye text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg></button><button
                                        class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-square-pen text-gray-600"
                                            aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path
                                                d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z">
                                            </path>
                                        </svg></button><button
                                        class="p-2 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-trash2 lucide-trash-2 text-red-600"
                                            aria-hidden="true">
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                                        <i class="ri-flashlight-line text-xl text-white"></i>
                                    </div>
                                    <span class="text-sm font-inter text-dark whitespace-nowrap">Electrical &amp;
                                        Electronics Engineering</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">EEE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Mohammad Hasan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                623
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                38
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                6
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-eye text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg></button><button
                                        class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-square-pen text-gray-600"
                                            aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path
                                                d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z">
                                            </path>
                                        </svg></button><button
                                        class="p-2 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-trash2 lucide-trash-2 text-red-600"
                                            aria-hidden="true">
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                                        <i class="ri-briefcase-line text-xl text-white"></i>
                                    </div>
                                    <span class="text-sm font-inter text-dark whitespace-nowrap">Business
                                        Administration</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Nasrin Sultana
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                1377
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                52
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                4
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-eye text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg></button><button
                                        class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-square-pen text-gray-600"
                                            aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path
                                                d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z">
                                            </path>
                                        </svg></button><button
                                        class="p-2 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-trash2 lucide-trash-2 text-red-600"
                                            aria-hidden="true">
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center">
                                        <i class="ri-building-line text-xl text-white"></i>
                                    </div>
                                    <span class="text-sm font-inter text-dark whitespace-nowrap">Civil Engineering</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Eng. Kamal Uddin
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                456
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                28
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-eye text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg></button><button
                                        class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-square-pen text-gray-600"
                                            aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path
                                                d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z">
                                            </path>
                                        </svg></button><button
                                        class="p-2 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-trash2 lucide-trash-2 text-red-600"
                                            aria-hidden="true">
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center">
                                        <i class="ri-book-open-line text-xl text-white"></i>
                                    </div>
                                    <span class="text-sm font-inter text-dark whitespace-nowrap">English Literature</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">ENG</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Dr. Farzana Begum
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                234
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                18
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-eye text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg></button><button
                                        class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-square-pen text-gray-600"
                                            aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path
                                                d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z">
                                            </path>
                                        </svg></button><button
                                        class="p-2 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-trash2 lucide-trash-2 text-red-600"
                                            aria-hidden="true">
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-pink-500 rounded-lg flex items-center justify-center">
                                        <i class="ri-calculator-line text-xl text-white"></i>
                                    </div>
                                    <span class="text-sm font-inter text-dark whitespace-nowrap">Mathematics</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">MATH</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Prof. Aminul Haque
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                189
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                15
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                3
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-eye text-gray-600"
                                            aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                            </path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg></button><button
                                        class="p-2 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-square-pen text-gray-600"
                                            aria-hidden="true">
                                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path
                                                d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z">
                                            </path>
                                        </svg></button><button
                                        class="p-2 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-trash2 lucide-trash-2 text-red-600"
                                            aria-hidden="true">
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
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
