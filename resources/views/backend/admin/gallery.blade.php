@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Gallery Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Upload and manage institutional photos and albums
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-upload" aria-hidden="true">
                            <path d="M12 3v12"></path>
                            <path d="m17 8-5-5-5 5"></path>
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        </svg>Upload Photos
                    </button>
                </div>
            </div>
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-poppins font-semibold text-dark">
                        Albums
                    </h2>
                    <button
                        class="px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-plus" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                        </svg>Create Album
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-light rounded-lg p-4 hover:bg-gray-100 transition-colors cursor-pointer">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="ri-folder-image-line text-primary text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-roboto font-medium text-dark">
                                    Campus Life 2024
                                </h3>
                                <p class="text-xs text-gray-500 font-inter">
                                    45 photos
                                </p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 font-inter">2024-01-15</p>
                    </div>
                    <div class="bg-light rounded-lg p-4 hover:bg-gray-100 transition-colors cursor-pointer">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="ri-folder-image-line text-primary text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-roboto font-medium text-dark">
                                    Annual Sports Day
                                </h3>
                                <p class="text-xs text-gray-500 font-inter">
                                    78 photos
                                </p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 font-inter">2024-01-10</p>
                    </div>
                    <div class="bg-light rounded-lg p-4 hover:bg-gray-100 transition-colors cursor-pointer">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="ri-folder-image-line text-primary text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-roboto font-medium text-dark">
                                    Cultural Program
                                </h3>
                                <p class="text-xs text-gray-500 font-inter">
                                    62 photos
                                </p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 font-inter">2024-01-05</p>
                    </div>
                    <div class="bg-light rounded-lg p-4 hover:bg-gray-100 transition-colors cursor-pointer">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="ri-folder-image-line text-primary text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-roboto font-medium text-dark">
                                    Convocation 2023
                                </h3>
                                <p class="text-xs text-gray-500 font-inter">
                                    134 photos
                                </p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 font-inter">2023-12-20</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm mb-6 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <select
                        class="px-4 py-2 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                        <option>All Albums</option>
                        <option>Campus Life 2024</option>
                        <option>Annual Sports Day</option>
                        <option>Cultural Program</option>
                        <option>Convocation 2023</option>
                    </select><select
                        class="px-4 py-2 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                        <option>All Categories</option>
                        <option>Campus</option>
                        <option>Events</option>
                        <option>Academic</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button class="p-2 rounded-lg transition-colors cursor-pointer bg-primary text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-grid3x3 lucide-grid-3x3" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                            <path d="M3 9h18"></path>
                            <path d="M3 15h18"></path>
                            <path d="M9 3v18"></path>
                            <path d="M15 3v18"></path>
                        </svg></button><button
                        class="p-2 rounded-lg transition-colors cursor-pointer bg-light text-gray-600 hover:bg-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-list" aria-hidden="true">
                            <path d="M3 12h.01"></path>
                            <path d="M3 18h.01"></path>
                            <path d="M3 6h.01"></path>
                            <path d="M8 12h13"></path>
                            <path d="M8 18h13"></path>
                            <path d="M8 6h13"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Campus Life 2024" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="assets/img_res/42be323d84c60a1180692051cee239c2.jpg" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Campus Life 2024
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Campus</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-15</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Annual Sports Day" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20students%20sports%20day%20running%20track%20athletic%20competition%20energetic%20outdoor%20event%20colorful%20uniforms&width=400&height=300&seq=gallery-002&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Annual Sports Day
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Events</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-10</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Cultural Program" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20cultural%20program%20traditional%20dance%20performance%20stage%20colorful%20costumes%20vibrant%20lighting%20celebration&width=400&height=300&seq=gallery-003&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Cultural Program
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Events</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-05</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Convocation 2023" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20convocation%20ceremony%20graduates%20caps%20gowns%20formal%20academic%20celebration%20auditorium%20professional&width=400&height=300&seq=gallery-004&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Convocation 2023
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Academic</span><span
                            class="text-xs text-gray-500 font-inter">2023-12-20</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Campus Life 2024" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20library%20students%20reading%20books%20modern%20interior%20natural%20light%20academic%20peaceful%20environment&width=400&height=300&seq=gallery-005&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Campus Life 2024
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Campus</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-14</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Campus Life 2024" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20computer%20lab%20students%20working%20technology%20modern%20equipment%20bright%20clean%20professional%20environment&width=400&height=300&seq=gallery-006&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Campus Life 2024
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Campus</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-13</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Campus Life 2024" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20students%20group%20discussion%20outdoor%20campus%20collaboration%20teamwork%20diverse%20friendly%20atmosphere&width=400&height=300&seq=gallery-007&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Campus Life 2024
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Campus</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-12</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Campus Life 2024" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20science%20laboratory%20students%20experiment%20equipment%20modern%20facility%20professional%20academic%20research&width=400&height=300&seq=gallery-008&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Campus Life 2024
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Academic</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-11</span>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="relative">
                    <img alt="Annual Sports Day" class="w-full h-48 object-cover object-top cursor-pointer"
                        src="https://readdy.ai/api/search-image?query=bangladesh%20university%20football%20match%20students%20playing%20sports%20field%20outdoor%20competition%20energetic%20team%20spirit&width=400&height=300&seq=gallery-009&orientation=landscape" />
                    <div class="absolute top-3 left-3">
                        <input class="w-5 h-5 rounded cursor-pointer" type="checkbox" />
                    </div>
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button
                            class="p-2 bg-white/90 backdrop-blur-sm rounded-lg hover:bg-white transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-eye text-gray-700" aria-hidden="true">
                                <path
                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm font-roboto font-medium text-dark mb-1">
                        Annual Sports Day
                    </p>
                    <div class="flex items-center justify-between">
                        <span
                            class="px-2 py-1 bg-primary/10 text-primary rounded text-xs font-roboto whitespace-nowrap">Events</span><span
                            class="text-xs text-gray-500 font-inter">2024-01-09</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
