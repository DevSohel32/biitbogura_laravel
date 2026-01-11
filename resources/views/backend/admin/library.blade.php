@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Library Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Manage books, issue records and library inventory
                    </p>
                </div>
                <button
                    class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-plus" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="M12 5v14"></path>
                    </svg>Add Book
                </button>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-2 mb-6 flex items-center gap-2">
                <button
                    class="flex-1 px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer bg-primary text-white">
                    Book Collection</button><button
                    class="flex-1 px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100">
                    Issue/Return Logs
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
                        </svg><input placeholder="Search by title, author, ISBN..."
                            class="w-full pl-10 pr-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                            type="text" />
                    </div>
                </div>
                <select
                    class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                    <option>All Categories</option>
                    <option>Computer Science</option>
                    <option>Electronics</option>
                    <option>Business</option>
                    <option>Civil Engineering</option>
                    <option>English</option>
                </select><button
                    class="px-4 py-2.5 bg-primary text-white rounded-lg text-sm font-roboto hover:bg-primary/90 transition-colors flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-funnel" aria-hidden="true">
                        <path
                            d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                        </path>
                    </svg>Apply Filter
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden cursor-pointer">
                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <img alt="Introduction to Algorithms" class="w-24 h-36 object-cover object-top rounded-lg shadow-md"
                            src="assets/img_res/ae0be3fab00fc6953ab0fdc7e1f3ab24.jpg" />
                        <div class="flex-1">
                            <h3 class="text-lg font-poppins font-semibold text-dark mb-2 line-clamp-2">
                                Introduction to Algorithms
                            </h3>
                            <p class="text-sm text-gray-600 font-inter mb-2">
                                Thomas H. Cormen
                            </p>
                            <span
                                class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Computer
                                Science</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Total Copies
                                </p>
                                <p class="text-lg font-poppins font-semibold text-dark">
                                    15
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Available
                                </p>
                                <p class="text-lg font-poppins font-semibold text-green-600">
                                    8
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            class="flex-1 px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                            Issue Book
                        </button>
                        <div class="relative">
                            <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden cursor-pointer">
                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <img alt="Database System Concepts" class="w-24 h-36 object-cover object-top rounded-lg shadow-md"
                            src="https://readdy.ai/api/search-image?query=database%20system%20concepts%20textbook%20cover%20professional%20academic%20book%20design%20clean%20simple%20background&width=120&height=180&seq=book-002&orientation=portrait" />
                        <div class="flex-1">
                            <h3 class="text-lg font-poppins font-semibold text-dark mb-2 line-clamp-2">
                                Database System Concepts
                            </h3>
                            <p class="text-sm text-gray-600 font-inter mb-2">
                                Abraham Silberschatz
                            </p>
                            <span
                                class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Computer
                                Science</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Total Copies
                                </p>
                                <p class="text-lg font-poppins font-semibold text-dark">
                                    12
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Available
                                </p>
                                <p class="text-lg font-poppins font-semibold text-green-600">
                                    5
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            class="flex-1 px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                            Issue Book
                        </button>
                        <div class="relative">
                            <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden cursor-pointer">
                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <img alt="Digital Electronics" class="w-24 h-36 object-cover object-top rounded-lg shadow-md"
                            src="https://readdy.ai/api/search-image?query=digital%20electronics%20textbook%20cover%20professional%20academic%20book%20design%20clean%20simple%20background&width=120&height=180&seq=book-003&orientation=portrait" />
                        <div class="flex-1">
                            <h3 class="text-lg font-poppins font-semibold text-dark mb-2 line-clamp-2">
                                Digital Electronics
                            </h3>
                            <p class="text-sm text-gray-600 font-inter mb-2">
                                Morris Mano
                            </p>
                            <span
                                class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Electronics</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Total Copies
                                </p>
                                <p class="text-lg font-poppins font-semibold text-dark">
                                    10
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Available
                                </p>
                                <p class="text-lg font-poppins font-semibold text-green-600">
                                    10
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            class="flex-1 px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                            Issue Book
                        </button>
                        <div class="relative">
                            <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden cursor-pointer">
                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <img alt="Principles of Marketing" class="w-24 h-36 object-cover object-top rounded-lg shadow-md"
                            src="https://readdy.ai/api/search-image?query=principles%20of%20marketing%20textbook%20cover%20professional%20academic%20book%20design%20clean%20simple%20background&width=120&height=180&seq=book-004&orientation=portrait" />
                        <div class="flex-1">
                            <h3 class="text-lg font-poppins font-semibold text-dark mb-2 line-clamp-2">
                                Principles of Marketing
                            </h3>
                            <p class="text-sm text-gray-600 font-inter mb-2">
                                Philip Kotler
                            </p>
                            <span
                                class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Business</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Total Copies
                                </p>
                                <p class="text-lg font-poppins font-semibold text-dark">
                                    20
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Available
                                </p>
                                <p class="text-lg font-poppins font-semibold text-green-600">
                                    12
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            class="flex-1 px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                            Issue Book
                        </button>
                        <div class="relative">
                            <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden cursor-pointer">
                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <img alt="Engineering Mechanics" class="w-24 h-36 object-cover object-top rounded-lg shadow-md"
                            src="https://readdy.ai/api/search-image?query=engineering%20mechanics%20textbook%20cover%20professional%20academic%20book%20design%20clean%20simple%20background&width=120&height=180&seq=book-005&orientation=portrait" />
                        <div class="flex-1">
                            <h3 class="text-lg font-poppins font-semibold text-dark mb-2 line-clamp-2">
                                Engineering Mechanics
                            </h3>
                            <p class="text-sm text-gray-600 font-inter mb-2">
                                R.C. Hibbeler
                            </p>
                            <span
                                class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Civil
                                Engineering</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Total Copies
                                </p>
                                <p class="text-lg font-poppins font-semibold text-dark">
                                    8
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Available
                                </p>
                                <p class="text-lg font-poppins font-semibold text-green-600">
                                    3
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            class="flex-1 px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                            Issue Book
                        </button>
                        <div class="relative">
                            <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden cursor-pointer">
                <div class="p-6">
                    <div class="flex gap-4 mb-4">
                        <img alt="Advanced English Grammar" class="w-24 h-36 object-cover object-top rounded-lg shadow-md"
                            src="https://readdy.ai/api/search-image?query=advanced%20english%20grammar%20textbook%20cover%20professional%20academic%20book%20design%20clean%20simple%20background&width=120&height=180&seq=book-006&orientation=portrait" />
                        <div class="flex-1">
                            <h3 class="text-lg font-poppins font-semibold text-dark mb-2 line-clamp-2">
                                Advanced English Grammar
                            </h3>
                            <p class="text-sm text-gray-600 font-inter mb-2">
                                Martin Hewings
                            </p>
                            <span
                                class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">English</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Total Copies
                                </p>
                                <p class="text-lg font-poppins font-semibold text-dark">
                                    25
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-inter mb-1">
                                    Available
                                </p>
                                <p class="text-lg font-poppins font-semibold text-green-600">
                                    18
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            class="flex-1 px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap">
                            Issue Book
                        </button>
                        <div class="relative">
                            <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="ri-more-2-fill text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-light">
                <h2 class="text-xl font-poppins font-semibold text-dark">
                    All Books
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-light border-b border-gray-200">
                        <tr>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Title
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Author
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Category
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                ISBN
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Total
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Available
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Introduction to Algorithms
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Thomas H. Cormen
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Computer
                                    Science</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                978-0262033848
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                15
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-green-600 whitespace-nowrap">
                                8
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Available</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Database System Concepts
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Abraham Silberschatz
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Computer
                                    Science</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                978-0078022159
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                12
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-green-600 whitespace-nowrap">
                                5
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Available</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Digital Electronics
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Morris Mano
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Electronics</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                978-0132145367
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                10
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-green-600 whitespace-nowrap">
                                10
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Available</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Principles of Marketing
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Philip Kotler
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Business</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                978-0134492513
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                20
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-green-600 whitespace-nowrap">
                                12
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Available</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-white">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Engineering Mechanics
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                R.C. Hibbeler
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">Civil
                                    Engineering</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                978-0133918922
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                8
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-green-600 whitespace-nowrap">
                                3
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Available</span>
                            </td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors bg-gray-50/50">
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Advanced English Grammar
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                Martin Hewings
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">English</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                978-1107697386
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                25
                            </td>
                            <td class="py-4 px-6 text-sm font-poppins font-semibold text-green-600 whitespace-nowrap">
                                18
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-green-100 text-green-700">Available</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
