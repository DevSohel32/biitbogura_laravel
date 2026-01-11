@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        Result Management
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Upload, manage and publish student examination results
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-lg font-roboto hover:bg-gray-50 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-download" aria-hidden="true">
                            <path d="M12 15V3"></path>
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <path d="m7 10 5 5 5-5"></path>
                        </svg>Download Template</button><button
                        class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-upload" aria-hidden="true">
                            <path d="M12 3v12"></path>
                            <path d="m17 8-5-5-5 5"></path>
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        </svg>Upload Result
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
                            </svg><input placeholder="Search by student name or roll number..."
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
                        <option>CE</option>
                    </select><select
                        class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                        <option>All Semesters</option>
                        <option>1st Semester</option>
                        <option>2nd Semester</option>
                        <option>3rd Semester</option>
                        <option>4th Semester</option>
                        <option>5th Semester</option>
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
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-10">
            <div class="px-6 py-4 border-b border-gray-200 bg-light">
                <h2 class="text-xl font-poppins font-semibold text-dark">
                    Student Results
                </h2>
            </div>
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
                                Department
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Semester
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                CGPA
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Status
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Date
                            </th>
                            <th class="text-left py-4 px-6 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                Actions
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
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5th
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-lg font-poppins font-semibold text-green-600">3.85</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Published</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15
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
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Fatema Khatun
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                BBA-2021-045
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5th
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-lg font-poppins font-semibold text-green-600">3.92</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Published</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15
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
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Arif Rahman
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                EEE-2021-023
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">EEE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5th
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-lg font-poppins font-semibold text-blue-600">3.67</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Published</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15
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
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Nusrat Jahan
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                CSE-2021-012
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CSE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5th
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-lg font-poppins font-semibold text-green-600">3.78</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-yellow-100 text-yellow-700">Draft</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-14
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
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Kamal Uddin
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                CE-2021-008
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">CE</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5th
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-lg font-poppins font-semibold text-blue-600">3.55</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Published</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15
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
                            <td class="py-4 px-6 text-sm font-inter text-dark whitespace-nowrap">
                                Sadia Islam
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                BBA-2021-067
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-roboto whitespace-nowrap">BBA</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                5th
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-lg font-poppins font-semibold text-green-600">3.88</span>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent">Published</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-inter text-gray-600 whitespace-nowrap">
                                2024-01-15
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
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-light flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-poppins font-semibold text-dark">
                        Result Sheet Preview
                    </h2>
                    <p class="text-sm text-gray-500 font-inter mt-1">
                        Md. Rakibul Hasan - CSE-2021-001 - 5th Semester
                    </p>
                </div>
                <button
                    class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-download" aria-hidden="true">
                        <path d="M12 15V3"></path>
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <path d="m7 10 5 5 5-5"></path>
                    </svg>Download PDF
                </button>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-6 mb-6 pb-6 border-b border-gray-200">
                    <div>
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Student Name
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Md. Rakibul Hasan
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Roll Number
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            CSE-2021-001
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Department
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            Computer Science &amp; Engineering
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-inter mb-1">
                            Semester
                        </p>
                        <p class="text-sm font-roboto font-medium text-dark">
                            5th Semester
                        </p>
                    </div>
                </div>
                <div class="overflow-x-auto mb-6">
                    <table class="w-full">
                        <thead class="bg-light border-b border-gray-200">
                            <tr>
                                <th
                                    class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                    Course Code
                                </th>
                                <th
                                    class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                    Course Name
                                </th>
                                <th
                                    class="text-center py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                    Credit
                                </th>
                                <th
                                    class="text-center py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                    Marks
                                </th>
                                <th
                                    class="text-center py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap">
                                    Grade
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-100 bg-white">
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap">
                                    CSE-301
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-dark whitespace-nowrap">
                                    Data Structures
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    3
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    85
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-roboto">A+</span>
                                </td>
                            </tr>
                            <tr class="border-b border-gray-100 bg-gray-50/50">
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap">
                                    CSE-302
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-dark whitespace-nowrap">
                                    Database Systems
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    3
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    78
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-roboto">A</span>
                                </td>
                            </tr>
                            <tr class="border-b border-gray-100 bg-white">
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap">
                                    CSE-303
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-dark whitespace-nowrap">
                                    Computer Networks
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    3
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    82
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-roboto">A+</span>
                                </td>
                            </tr>
                            <tr class="border-b border-gray-100 bg-gray-50/50">
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap">
                                    CSE-304
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-dark whitespace-nowrap">
                                    Software Engineering
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    3
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    75
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-roboto">A</span>
                                </td>
                            </tr>
                            <tr class="border-b border-gray-100 bg-white">
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap">
                                    CSE-305
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-dark whitespace-nowrap">
                                    Web Development
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    3
                                </td>
                                <td class="py-3 px-4 text-sm font-inter text-gray-600 text-center whitespace-nowrap">
                                    88
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-roboto">A+</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="bg-light rounded-lg p-6">
                    <div class="grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <p class="text-sm text-gray-500 font-inter mb-2">
                                Total Credits
                            </p>
                            <p class="text-2xl font-poppins font-semibold text-dark">
                                15
                            </p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 font-inter mb-2">
                                Semester GPA
                            </p>
                            <p class="text-2xl font-poppins font-semibold text-green-600">
                                3.85
                            </p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 font-inter mb-2">
                                Cumulative GPA
                            </p>
                            <p class="text-2xl font-poppins font-semibold text-blue-600">
                                3.78
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
