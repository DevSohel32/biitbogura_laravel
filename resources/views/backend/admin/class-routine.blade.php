@extends('backend.admin.layout.master')
@section('content')
<div class="px-8 py-6">
            <div class="mb-8">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h1
                    class="text-3xl font-poppins font-semibold text-dark mb-2"
                  >
                    Class Routine Management
                  </h1>
                  <p class="text-gray-500 font-inter">
                    Create and manage class schedules for all departments
                  </p>
                </div>
                <div class="flex items-center gap-3">
                  <button
                    class="px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-lg font-roboto hover:bg-gray-50 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="20"
                      height="20"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-download"
                      aria-hidden="true"
                    >
                      <path d="M12 15V3"></path>
                      <path
                        d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"
                      ></path>
                      <path d="m7 10 5 5 5-5"></path></svg
                    >Download PDF</button
                  ><button
                    class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="20"
                      height="20"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-plus"
                      aria-hidden="true"
                    >
                      <path d="M5 12h14"></path>
                      <path d="M12 5v14"></path></svg
                    >Create Routine
                  </button>
                </div>
              </div>
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm mb-6"
              >
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <select
                    class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer"
                  >
                    <option value="CSE">
                      Computer Science &amp; Engineering
                    </option>
                    <option value="EEE">
                      Electrical &amp; Electronics Engineering
                    </option>
                    <option value="BBA">Business Administration</option>
                    <option value="CE">Civil Engineering</option></select
                  ><select
                    class="px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer"
                  >
                    <option value="1st">1st Semester</option>
                    <option value="2nd">2nd Semester</option>
                    <option value="3rd">3rd Semester</option>
                    <option value="4th">4th Semester</option>
                    <option value="5th">5th Semester</option>
                    <option value="6th">6th Semester</option></select
                  ><button
                    class="px-4 py-2.5 bg-primary text-white rounded-lg text-sm font-roboto hover:bg-primary/90 transition-colors flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="18"
                      height="18"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-funnel"
                      aria-hidden="true"
                    >
                      <path
                        d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z"
                      ></path></svg
                    >Apply Filter
                  </button>
                </div>
              </div>
            </div>
            <div
              class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden"
            >
              <div class="px-6 py-4 border-b border-gray-200 bg-light">
                <div class="flex items-center justify-between">
                  <h2 class="text-xl font-poppins font-semibold text-dark">
                    CSE - 3rd Semester Routine
                  </h2>
                  <span class="text-sm text-gray-500 font-inter"
                    >Academic Year 2024</span
                  >
                </div>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                  <thead>
                    <tr class="bg-light border-b border-gray-200">
                      <th
                        class="text-left py-4 px-4 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap w-32"
                      >
                        Day / Time
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        8:00 AM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        9:00 AM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        10:00 AM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        11:00 AM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        12:00 PM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        1:00 PM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        2:00 PM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        3:00 PM
                      </th>
                      <th
                        class="text-center py-4 px-3 text-sm font-roboto font-medium text-gray-600 border-r border-gray-200 whitespace-nowrap min-w-[140px]"
                      >
                        4:00 PM
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="border-b border-gray-200 bg-white">
                      <td
                        class="py-3 px-4 text-sm font-roboto font-medium text-dark border-r border-gray-200 whitespace-nowrap"
                      >
                        Saturday
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-blue-100 border-blue-300 text-blue-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Data Structures
                          </p>
                          <p class="text-xs font-inter mb-1">Dr. Abdul Karim</p>
                          <p class="text-xs font-inter opacity-80">Lab-301</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-green-100 border-green-300 text-green-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Database Systems
                          </p>
                          <p class="text-xs font-inter mb-1">Farhana Ahmed</p>
                          <p class="text-xs font-inter opacity-80">Room-205</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td
                        class="py-3 px-3 border-r border-gray-200 text-center"
                      >
                        <div
                          class="bg-gray-100 border border-gray-300 rounded-lg p-3"
                        >
                          <p
                            class="text-xs font-roboto font-medium text-gray-600"
                          >
                            LUNCH BREAK
                          </p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-purple-100 border-purple-300 text-purple-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Web Development
                          </p>
                          <p class="text-xs font-inter mb-1">Mohammad Hasan</p>
                          <p class="text-xs font-inter opacity-80">Lab-302</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                    </tr>
                    <tr class="border-b border-gray-200 bg-gray-50/50">
                      <td
                        class="py-3 px-4 text-sm font-roboto font-medium text-dark border-r border-gray-200 whitespace-nowrap"
                      >
                        Sunday
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-blue-100 border-blue-300 text-blue-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Algorithms
                          </p>
                          <p class="text-xs font-inter mb-1">Dr. Abdul Karim</p>
                          <p class="text-xs font-inter opacity-80">Room-201</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-orange-100 border-orange-300 text-orange-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Software Engineering
                          </p>
                          <p class="text-xs font-inter mb-1">Rafiqul Islam</p>
                          <p class="text-xs font-inter opacity-80">Room-203</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td
                        class="py-3 px-3 border-r border-gray-200 text-center"
                      >
                        <div
                          class="bg-gray-100 border border-gray-300 rounded-lg p-3"
                        >
                          <p
                            class="text-xs font-roboto font-medium text-gray-600"
                          >
                            LUNCH BREAK
                          </p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-pink-100 border-pink-300 text-pink-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Computer Networks
                          </p>
                          <p class="text-xs font-inter mb-1">Sharmin Akter</p>
                          <p class="text-xs font-inter opacity-80">Lab-303</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                    </tr>
                    <tr class="border-b border-gray-200 bg-white">
                      <td
                        class="py-3 px-4 text-sm font-roboto font-medium text-dark border-r border-gray-200 whitespace-nowrap"
                      >
                        Monday
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-yellow-100 border-yellow-300 text-yellow-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Operating Systems
                          </p>
                          <p class="text-xs font-inter mb-1">Mohammad Hasan</p>
                          <p class="text-xs font-inter opacity-80">Room-204</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-blue-100 border-blue-300 text-blue-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Machine Learning
                          </p>
                          <p class="text-xs font-inter mb-1">Dr. Abdul Karim</p>
                          <p class="text-xs font-inter opacity-80">Lab-301</p>
                        </div>
                      </td>
                      <td
                        class="py-3 px-3 border-r border-gray-200 text-center"
                      >
                        <div
                          class="bg-gray-100 border border-gray-300 rounded-lg p-3"
                        >
                          <p
                            class="text-xs font-roboto font-medium text-gray-600"
                          >
                            LUNCH BREAK
                          </p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-green-100 border-green-300 text-green-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Mobile App Dev
                          </p>
                          <p class="text-xs font-inter mb-1">Farhana Ahmed</p>
                          <p class="text-xs font-inter opacity-80">Lab-304</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                    </tr>
                    <tr class="border-b border-gray-200 bg-gray-50/50">
                      <td
                        class="py-3 px-4 text-sm font-roboto font-medium text-dark border-r border-gray-200 whitespace-nowrap"
                      >
                        Tuesday
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-blue-100 border-blue-300 text-blue-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Artificial Intelligence
                          </p>
                          <p class="text-xs font-inter mb-1">Dr. Abdul Karim</p>
                          <p class="text-xs font-inter opacity-80">Room-202</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-purple-100 border-purple-300 text-purple-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Cloud Computing
                          </p>
                          <p class="text-xs font-inter mb-1">Mohammad Hasan</p>
                          <p class="text-xs font-inter opacity-80">Lab-305</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td
                        class="py-3 px-3 border-r border-gray-200 text-center"
                      >
                        <div
                          class="bg-gray-100 border border-gray-300 rounded-lg p-3"
                        >
                          <p
                            class="text-xs font-roboto font-medium text-gray-600"
                          >
                            LUNCH BREAK
                          </p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-red-100 border-red-300 text-red-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Cyber Security
                          </p>
                          <p class="text-xs font-inter mb-1">Sharmin Akter</p>
                          <p class="text-xs font-inter opacity-80">Room-206</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                    </tr>
                    <tr class="border-b border-gray-200 bg-white">
                      <td
                        class="py-3 px-4 text-sm font-roboto font-medium text-dark border-r border-gray-200 whitespace-nowrap"
                      >
                        Wednesday
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-orange-100 border-orange-300 text-orange-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Data Analytics
                          </p>
                          <p class="text-xs font-inter mb-1">Rafiqul Islam</p>
                          <p class="text-xs font-inter opacity-80">Lab-302</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-green-100 border-green-300 text-green-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Blockchain Tech
                          </p>
                          <p class="text-xs font-inter mb-1">Farhana Ahmed</p>
                          <p class="text-xs font-inter opacity-80">Room-207</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td
                        class="py-3 px-3 border-r border-gray-200 text-center"
                      >
                        <div
                          class="bg-gray-100 border border-gray-300 rounded-lg p-3"
                        >
                          <p
                            class="text-xs font-roboto font-medium text-gray-600"
                          >
                            LUNCH BREAK
                          </p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                    </tr>
                    <tr class="border-b border-gray-200 bg-gray-50/50">
                      <td
                        class="py-3 px-4 text-sm font-roboto font-medium text-dark border-r border-gray-200 whitespace-nowrap"
                      >
                        Thursday
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-yellow-100 border-yellow-300 text-yellow-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            IoT Systems
                          </p>
                          <p class="text-xs font-inter mb-1">Mohammad Hasan</p>
                          <p class="text-xs font-inter opacity-80">Lab-303</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-blue-100 border-blue-300 text-blue-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Project Work
                          </p>
                          <p class="text-xs font-inter mb-1">Dr. Abdul Karim</p>
                          <p class="text-xs font-inter opacity-80">Room-208</p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td
                        class="py-3 px-3 border-r border-gray-200 text-center"
                      >
                        <div
                          class="bg-gray-100 border border-gray-300 rounded-lg p-3"
                        >
                          <p
                            class="text-xs font-roboto font-medium text-gray-600"
                          >
                            LUNCH BREAK
                          </p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-100 border-gray-300 text-gray-800 border rounded-lg p-3 hover:shadow-md transition-all cursor-pointer"
                        >
                          <p class="text-xs font-roboto font-semibold mb-1">
                            Seminar
                          </p>
                          <p class="text-xs font-inter mb-1">All Faculty</p>
                          <p class="text-xs font-inter opacity-80">
                            Auditorium
                          </p>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="py-3 px-3 border-r border-gray-200">
                        <div
                          class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-3 hover:bg-gray-100 transition-colors cursor-pointer flex items-center justify-center min-h-[80px]"
                        >
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
                            viewbox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-plus text-gray-400"
                            aria-hidden="true"
                          >
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                          </svg>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="px-6 py-4 border-t border-gray-200 bg-light">
                <div class="flex items-center gap-6 flex-wrap">
                  <p class="text-sm font-roboto font-medium text-gray-600">
                    Color Legend:
                  </p>
                  <div class="flex items-center gap-2">
                    <div
                      class="w-4 h-4 bg-blue-100 border border-blue-300 rounded"
                    ></div>
                    <span class="text-xs font-inter text-gray-600">Theory</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <div
                      class="w-4 h-4 bg-green-100 border border-green-300 rounded"
                    ></div>
                    <span class="text-xs font-inter text-gray-600">Lab</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <div
                      class="w-4 h-4 bg-purple-100 border border-purple-300 rounded"
                    ></div>
                    <span class="text-xs font-inter text-gray-600"
                      >Practical</span
                    >
                  </div>
                  <div class="flex items-center gap-2">
                    <div
                      class="w-4 h-4 bg-gray-100 border border-gray-300 rounded"
                    ></div>
                    <span class="text-xs font-inter text-gray-600"
                      >Special</span
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection
