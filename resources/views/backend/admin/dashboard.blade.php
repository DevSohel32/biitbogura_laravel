@extends('backend.admin.layout.master')

@section('content')
          <div class="px-8 py-6">
            <div class="mb-8">
              <div class="flex items-center justify-between">
                <div>
                  <h1
                    class="text-3xl font-poppins font-semibold text-dark mb-2"
                  >
                    Admin Dashboard
                  </h1>
                  <p class="text-gray-500 font-inter">
                    Welcome back! Here's what's happening with your institute
                    today.
                  </p>
                </div>
                <div class="text-sm text-gray-500 font-inter">
                  Home → <span class="text-primary">Dashboard</span>
                </div>
              </div>
            </div>
            <div
              class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10"
            >
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer"
              >
                <div class="flex items-start justify-between mb-4">
                  <div
                    class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-users"
                        aria-hidden="true"
                      >
                        <path
                          d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"
                        ></path>
                        <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                      </svg>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-1 px-2 py-1 rounded-full text-xs font-roboto bg-accent/10 text-accent"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="14"
                      height="14"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-trending-up"
                      aria-hidden="true"
                    >
                      <path d="M16 7h6v6"></path>
                      <path d="m22 7-8.5 8.5-5-5L2 17"></path></svg
                    ><span class="whitespace-nowrap">+12.5%</span>
                  </div>
                </div>
                <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                  2,847
                </h3>
                <p class="text-sm text-gray-500 font-inter mb-3">
                  Total Students
                </p>
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                  <div
                    class="bg-primary h-1.5 rounded-full transition-all duration-500"
                    style="width: 75%"
                  ></div>
                </div>
              </div>
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer"
              >
                <div class="flex items-start justify-between mb-4">
                  <div
                    class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-graduation-cap"
                        aria-hidden="true"
                      >
                        <path
                          d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"
                        ></path>
                        <path d="M22 10v6"></path>
                        <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                      </svg>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-1 px-2 py-1 rounded-full text-xs font-roboto bg-accent/10 text-accent"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="14"
                      height="14"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-trending-up"
                      aria-hidden="true"
                    >
                      <path d="M16 7h6v6"></path>
                      <path d="m22 7-8.5 8.5-5-5L2 17"></path></svg
                    ><span class="whitespace-nowrap">+5.2%</span>
                  </div>
                </div>
                <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                  156
                </h3>
                <p class="text-sm text-gray-500 font-inter mb-3">
                  Active Teachers
                </p>
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                  <div
                    class="bg-primary h-1.5 rounded-full transition-all duration-500"
                    style="width: 85%"
                  ></div>
                </div>
              </div>
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer"
              >
                <div class="flex items-start justify-between mb-4">
                  <div
                    class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-building2 lucide-building-2"
                        aria-hidden="true"
                      >
                        <path
                          d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"
                        ></path>
                        <path
                          d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"
                        ></path>
                        <path
                          d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"
                        ></path>
                        <path d="M10 6h4"></path>
                        <path d="M10 10h4"></path>
                        <path d="M10 14h4"></path>
                        <path d="M10 18h4"></path>
                      </svg>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-1 px-2 py-1 rounded-full text-xs font-roboto bg-accent/10 text-accent"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="14"
                      height="14"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-trending-up"
                      aria-hidden="true"
                    >
                      <path d="M16 7h6v6"></path>
                      <path d="m22 7-8.5 8.5-5-5L2 17"></path></svg
                    ><span class="whitespace-nowrap">+2</span>
                  </div>
                </div>
                <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                  12
                </h3>
                <p class="text-sm text-gray-500 font-inter mb-3">Departments</p>
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                  <div
                    class="bg-primary h-1.5 rounded-full transition-all duration-500"
                    style="width: 100%"
                  ></div>
                </div>
              </div>
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer"
              >
                <div class="flex items-start justify-between mb-4">
                  <div
                    class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-bell"
                        aria-hidden="true"
                      >
                        <path d="M10.268 21a2 2 0 0 0 3.464 0"></path>
                        <path
                          d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"
                        ></path>
                      </svg>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-1 px-2 py-1 rounded-full text-xs font-roboto bg-accent/10 text-accent"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="14"
                      height="14"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-trending-up"
                      aria-hidden="true"
                    >
                      <path d="M16 7h6v6"></path>
                      <path d="m22 7-8.5 8.5-5-5L2 17"></path></svg
                    ><span class="whitespace-nowrap">+8</span>
                  </div>
                </div>
                <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                  48
                </h3>
                <p class="text-sm text-gray-500 font-inter mb-3">
                  Notices Published
                </p>
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                  <div
                    class="bg-primary h-1.5 rounded-full transition-all duration-500"
                    style="width: 60%"
                  ></div>
                </div>
              </div>
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer"
              >
                <div class="flex items-start justify-between mb-4">
                  <div
                    class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-dollar-sign"
                        aria-hidden="true"
                      >
                        <line x1="12" x2="12" y1="2" y2="22"></line>
                        <path
                          d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
                        ></path>
                      </svg>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-1 px-2 py-1 rounded-full text-xs font-roboto bg-accent/10 text-accent"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="14"
                      height="14"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-trending-up"
                      aria-hidden="true"
                    >
                      <path d="M16 7h6v6"></path>
                      <path d="m22 7-8.5 8.5-5-5L2 17"></path></svg
                    ><span class="whitespace-nowrap">+18.3%</span>
                  </div>
                </div>
                <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                  ৳45.2L
                </h3>
                <p class="text-sm text-gray-500 font-inter mb-3">
                  Fees Collected
                </p>
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                  <div
                    class="bg-primary h-1.5 rounded-full transition-all duration-500"
                    style="width: 90%"
                  ></div>
                </div>
              </div>
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer"
              >
                <div class="flex items-start justify-between mb-4">
                  <div
                    class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-clipboard-list"
                        aria-hidden="true"
                      >
                        <rect
                          width="8"
                          height="4"
                          x="8"
                          y="2"
                          rx="1"
                          ry="1"
                        ></rect>
                        <path
                          d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"
                        ></path>
                        <path d="M12 11h4"></path>
                        <path d="M12 16h4"></path>
                        <path d="M8 11h.01"></path>
                        <path d="M8 16h.01"></path>
                      </svg>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-1 px-2 py-1 rounded-full text-xs font-roboto bg-red-100 text-red-600"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="14"
                      height="14"
                      viewbox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="lucide lucide-trending-down"
                      aria-hidden="true"
                    >
                      <path d="M16 17h6v-6"></path>
                      <path d="m22 17-8.5-8.5-5 5L2 7"></path></svg
                    ><span class="whitespace-nowrap">-5</span>
                  </div>
                </div>
                <h3 class="text-2xl font-poppins font-semibold text-dark mb-1">
                  23
                </h3>
                <p class="text-sm text-gray-500 font-inter mb-3">
                  Pending Tasks
                </p>
                <div class="w-full bg-gray-200 rounded-full h-1.5">
                  <div
                    class="bg-primary h-1.5 rounded-full transition-all duration-500"
                    style="width: 40%"
                  ></div>
                </div>
              </div>
            </div>
            <div
              class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm mb-10"
            >
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h2 class="text-xl font-poppins font-semibold text-dark mb-1">
                    Student Analytics
                  </h2>
                  <p class="text-sm text-gray-500 font-inter">
                    Department-wise student enrollment trends
                  </p>
                </div>
                <div class="flex gap-2">
                  <button
                    class="px-4 py-2 rounded-lg text-sm font-roboto transition-colors whitespace-nowrap cursor-pointer bg-gray-100 text-gray-600 hover:bg-gray-200"
                  >
                    7 Days</button
                  ><button
                    class="px-4 py-2 rounded-lg text-sm font-roboto transition-colors whitespace-nowrap cursor-pointer bg-primary text-white"
                  >
                    Month</button
                  ><button
                    class="px-4 py-2 rounded-lg text-sm font-roboto transition-colors whitespace-nowrap cursor-pointer bg-gray-100 text-gray-600 hover:bg-gray-200"
                  >
                    Year
                  </button>
                </div>
              </div>
              <div
                class="recharts-responsive-container"
                style="width: 100%; height: 300px; min-width: 0px"
              >
                <div style="width: 0px; height: 0px; overflow: visible">
                  <div
                    class="recharts-wrapper"
                    style="
                      position: relative;
                      cursor: default;
                      width: 1264px;
                      height: 300px;
                    "
                  >
                    <div
                      xmlns="http://www.w3.org/1999/xhtml"
                      tabindex="-1"
                      class="recharts-tooltip-wrapper"
                      style="
                        visibility: hidden;
                        pointer-events: none;
                        position: absolute;
                        top: 0px;
                        left: 0px;
                      "
                    >
                      <div
                        class="recharts-default-tooltip"
                        role="status"
                        aria-live="assertive"
                        style="
                          margin: 0px;
                          padding: 10px;
                          background-color: rgb(255, 255, 255);
                          border: 1px solid rgb(204, 204, 204);
                          white-space: nowrap;
                        "
                      >
                        <p
                          class="recharts-tooltip-label"
                          style="margin: 0px"
                        ></p>
                      </div>
                    </div>
                    <svg
                      role="application"
                      tabindex="0"
                      class="recharts-surface"
                      width="1264"
                      height="300"
                      viewbox="0 0 1264 300"
                      style="width: 100%; height: 100%"
                    >
                      <title></title>
                      <desc></desc>
                      <defs>
                        <clippath id="recharts1-clip">
                          <rect x="65" y="5" height="260" width="1194"></rect>
                        </clippath>
                      </defs>
                      <defs>
                        <lineargradient
                          id="colorCSE"
                          x1="0"
                          y1="0"
                          x2="0"
                          y2="1"
                        >
                          <stop
                            offset="5%"
                            stop-color="#1A56DB"
                            stop-opacity="0.3"
                          ></stop>
                          <stop
                            offset="95%"
                            stop-color="#1A56DB"
                            stop-opacity="0"
                          ></stop>
                        </lineargradient>
                        <lineargradient
                          id="colorEEE"
                          x1="0"
                          y1="0"
                          x2="0"
                          y2="1"
                        >
                          <stop
                            offset="5%"
                            stop-color="#0EA5E9"
                            stop-opacity="0.3"
                          ></stop>
                          <stop
                            offset="95%"
                            stop-color="#0EA5E9"
                            stop-opacity="0"
                          ></stop>
                        </lineargradient>
                        <lineargradient
                          id="colorBBA"
                          x1="0"
                          y1="0"
                          x2="0"
                          y2="1"
                        >
                          <stop
                            offset="5%"
                            stop-color="#10B981"
                            stop-opacity="0.3"
                          ></stop>
                          <stop
                            offset="95%"
                            stop-color="#10B981"
                            stop-opacity="0"
                          ></stop>
                        </lineargradient>
                      </defs>
                      <g class="recharts-cartesian-grid">
                        <g class="recharts-cartesian-grid-horizontal">
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="65"
                            y1="265"
                            x2="1259"
                            y2="265"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="65"
                            y1="200"
                            x2="1259"
                            y2="200"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="65"
                            y1="135"
                            x2="1259"
                            y2="135"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="65"
                            y1="70"
                            x2="1259"
                            y2="70"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="65"
                            y1="5"
                            x2="1259"
                            y2="5"
                          ></line>
                        </g>
                        <g class="recharts-cartesian-grid-vertical">
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="65"
                            y1="5"
                            x2="65"
                            y2="265"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="303.8"
                            y1="5"
                            x2="303.8"
                            y2="265"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="542.6"
                            y1="5"
                            x2="542.6"
                            y2="265"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="781.4000000000001"
                            y1="5"
                            x2="781.4000000000001"
                            y2="265"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="1020.2"
                            y1="5"
                            x2="1020.2"
                            y2="265"
                          ></line>
                          <line
                            stroke-dasharray="3 3"
                            stroke="#f0f0f0"
                            fill="none"
                            x="65"
                            y="5"
                            width="1194"
                            height="260"
                            x1="1259"
                            y1="5"
                            x2="1259"
                            y2="265"
                          ></line>
                        </g>
                      </g>
                      <g
                        class="recharts-layer recharts-cartesian-axis recharts-xAxis xAxis"
                      >
                        <line
                          stroke="#9CA3AF"
                          height="30"
                          orientation="bottom"
                          angle="0"
                          x="65"
                          y="265"
                          width="1194"
                          class="recharts-cartesian-axis-line"
                          fill="none"
                          x1="65"
                          y1="265"
                          x2="1259"
                          y2="265"
                          style="font-size: 12px"
                        ></line>
                        <g class="recharts-cartesian-axis-ticks">
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              height="30"
                              orientation="bottom"
                              angle="0"
                              x="65"
                              y="265"
                              width="1194"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="65"
                              y1="271"
                              x2="65"
                              y2="265"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              height="30"
                              orientation="bottom"
                              width="1194"
                              x="65"
                              y="273"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="middle"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="65" dy="0.71em">Jan</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              height="30"
                              orientation="bottom"
                              angle="0"
                              x="65"
                              y="265"
                              width="1194"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="303.8"
                              y1="271"
                              x2="303.8"
                              y2="265"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              height="30"
                              orientation="bottom"
                              width="1194"
                              x="303.8"
                              y="273"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="middle"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="303.8" dy="0.71em">Feb</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              height="30"
                              orientation="bottom"
                              angle="0"
                              x="65"
                              y="265"
                              width="1194"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="542.6"
                              y1="271"
                              x2="542.6"
                              y2="265"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              height="30"
                              orientation="bottom"
                              width="1194"
                              x="542.6"
                              y="273"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="middle"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="542.6" dy="0.71em">Mar</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              height="30"
                              orientation="bottom"
                              angle="0"
                              x="65"
                              y="265"
                              width="1194"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="781.4000000000001"
                              y1="271"
                              x2="781.4000000000001"
                              y2="265"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              height="30"
                              orientation="bottom"
                              width="1194"
                              x="781.4000000000001"
                              y="273"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="middle"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="781.4000000000001" dy="0.71em">
                                Apr
                              </tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              height="30"
                              orientation="bottom"
                              angle="0"
                              x="65"
                              y="265"
                              width="1194"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="1020.2"
                              y1="271"
                              x2="1020.2"
                              y2="265"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              height="30"
                              orientation="bottom"
                              width="1194"
                              x="1020.2"
                              y="273"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="middle"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="1020.2" dy="0.71em">May</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              height="30"
                              orientation="bottom"
                              angle="0"
                              x="65"
                              y="265"
                              width="1194"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="1259"
                              y1="271"
                              x2="1259"
                              y2="265"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              height="30"
                              orientation="bottom"
                              width="1194"
                              x="1255.6640625"
                              y="273"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="middle"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="1255.6640625" dy="0.71em">Jun</tspan>
                            </text>
                          </g>
                        </g>
                      </g>
                      <g
                        class="recharts-layer recharts-cartesian-axis recharts-yAxis yAxis"
                      >
                        <line
                          stroke="#9CA3AF"
                          orientation="left"
                          width="60"
                          angle="0"
                          x="5"
                          y="5"
                          height="260"
                          class="recharts-cartesian-axis-line"
                          fill="none"
                          x1="65"
                          y1="5"
                          x2="65"
                          y2="265"
                          style="font-size: 12px"
                        ></line>
                        <g class="recharts-cartesian-axis-ticks">
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              orientation="left"
                              width="60"
                              angle="0"
                              x="5"
                              y="5"
                              height="260"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="59"
                              y1="265"
                              x2="65"
                              y2="265"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              orientation="left"
                              width="60"
                              height="260"
                              x="57"
                              y="265"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="end"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="57" dy="0.355em">0</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              orientation="left"
                              width="60"
                              angle="0"
                              x="5"
                              y="5"
                              height="260"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="59"
                              y1="200"
                              x2="65"
                              y2="200"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              orientation="left"
                              width="60"
                              height="260"
                              x="57"
                              y="200"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="end"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="57" dy="0.355em">50</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              orientation="left"
                              width="60"
                              angle="0"
                              x="5"
                              y="5"
                              height="260"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="59"
                              y1="135"
                              x2="65"
                              y2="135"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              orientation="left"
                              width="60"
                              height="260"
                              x="57"
                              y="135"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="end"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="57" dy="0.355em">100</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              orientation="left"
                              width="60"
                              angle="0"
                              x="5"
                              y="5"
                              height="260"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="59"
                              y1="70"
                              x2="65"
                              y2="70"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              orientation="left"
                              width="60"
                              height="260"
                              x="57"
                              y="70"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="end"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="57" dy="0.355em">150</tspan>
                            </text>
                          </g>
                          <g
                            class="recharts-layer recharts-cartesian-axis-tick"
                          >
                            <line
                              stroke="#9CA3AF"
                              orientation="left"
                              width="60"
                              angle="0"
                              x="5"
                              y="5"
                              height="260"
                              class="recharts-cartesian-axis-tick-line"
                              fill="none"
                              x1="59"
                              y1="5"
                              x2="65"
                              y2="5"
                              style="font-size: 12px"
                            ></line>
                            <text
                              stroke="none"
                              orientation="left"
                              width="60"
                              height="260"
                              x="57"
                              y="7.5"
                              class="recharts-text recharts-cartesian-axis-tick-value"
                              text-anchor="end"
                              fill="#9CA3AF"
                              style="font-size: 12px"
                            >
                              <tspan x="57" dy="0.355em">200</tspan>
                            </text>
                          </g>
                        </g>
                      </g>
                      <g class="recharts-layer recharts-area">
                        <g class="recharts-layer">
                          <path
                            fill="url(#colorCSE)"
                            fill-opacity="1"
                            height="260"
                            stroke="none"
                            width="1194"
                            id="recharts-area-_r_0_"
                            class="recharts-curve recharts-area-area"
                            d="M65,109C144.6,101.958,224.2,94.917,303.8,89.5C383.4,84.083,463,81.917,542.6,76.5C622.2,71.083,701.8,63.5,781.4,57C861,50.5,940.6,44,1020.2,37.5C1099.8,31,1179.4,24.5,1259,18L1259,265C1179.4,265,1099.8,265,1020.2,265C940.6,265,861,265,781.4,265C701.8,265,622.2,265,542.6,265C463,265,383.4,265,303.8,265C224.2,265,144.6,265,65,265Z"
                          ></path>
                          <path
                            fill="none"
                            fill-opacity="1"
                            height="260"
                            stroke="#1A56DB"
                            width="1194"
                            class="recharts-curve recharts-area-curve"
                            d="M65,109C144.6,101.958,224.2,94.917,303.8,89.5C383.4,84.083,463,81.917,542.6,76.5C622.2,71.083,701.8,63.5,781.4,57C861,50.5,940.6,44,1020.2,37.5C1099.8,31,1179.4,24.5,1259,18"
                          ></path>
                        </g>
                      </g>
                      <g class="recharts-layer recharts-area">
                        <g class="recharts-layer">
                          <path
                            fill="url(#colorEEE)"
                            fill-opacity="1"
                            height="260"
                            stroke="none"
                            width="1194"
                            id="recharts-area-_r_1_"
                            class="recharts-curve recharts-area-area"
                            d="M65,161C144.6,158.833,224.2,156.667,303.8,154.5C383.4,152.333,463,150.167,542.6,148C622.2,145.833,701.8,143.667,781.4,141.5C861,139.333,940.6,138.25,1020.2,135C1099.8,131.75,1179.4,126.875,1259,122L1259,265C1179.4,265,1099.8,265,1020.2,265C940.6,265,861,265,781.4,265C701.8,265,622.2,265,542.6,265C463,265,383.4,265,303.8,265C224.2,265,144.6,265,65,265Z"
                          ></path>
                          <path
                            fill="none"
                            fill-opacity="1"
                            height="260"
                            stroke="#0EA5E9"
                            width="1194"
                            class="recharts-curve recharts-area-curve"
                            d="M65,161C144.6,158.833,224.2,156.667,303.8,154.5C383.4,152.333,463,150.167,542.6,148C622.2,145.833,701.8,143.667,781.4,141.5C861,139.333,940.6,138.25,1020.2,135C1099.8,131.75,1179.4,126.875,1259,122"
                          ></path>
                        </g>
                      </g>
                      <g class="recharts-layer recharts-area">
                        <g class="recharts-layer">
                          <path
                            fill="url(#colorBBA)"
                            fill-opacity="1"
                            height="260"
                            stroke="none"
                            width="1194"
                            id="recharts-area-_r_2_"
                            class="recharts-curve recharts-area-area"
                            d="M65,141.5C144.6,139.875,224.2,138.25,303.8,135C383.4,131.75,463,125.25,542.6,122C622.2,118.75,701.8,118.75,781.4,115.5C861,112.25,940.6,106.833,1020.2,102.5C1099.8,98.167,1179.4,93.833,1259,89.5L1259,265C1179.4,265,1099.8,265,1020.2,265C940.6,265,861,265,781.4,265C701.8,265,622.2,265,542.6,265C463,265,383.4,265,303.8,265C224.2,265,144.6,265,65,265Z"
                          ></path>
                          <path
                            fill="none"
                            fill-opacity="1"
                            height="260"
                            stroke="#10B981"
                            width="1194"
                            class="recharts-curve recharts-area-curve"
                            d="M65,141.5C144.6,139.875,224.2,138.25,303.8,135C383.4,131.75,463,125.25,542.6,122C622.2,118.75,701.8,118.75,781.4,115.5C861,112.25,940.6,106.833,1020.2,102.5C1099.8,98.167,1179.4,93.833,1259,89.5"
                          ></path>
                        </g>
                      </g>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
              <div
                class="lg:col-span-2 bg-white rounded-xl p-6 border border-gray-200 shadow-sm"
              >
                <div class="flex items-center justify-between mb-6">
                  <h2 class="text-xl font-poppins font-semibold text-dark">
                    Recent Student Registrations
                  </h2>
                  <a
                    href="#all-students"
                    class="text-sm text-primary hover:underline font-inter cursor-pointer whitespace-nowrap"
                    >View All</a
                  >
                </div>
                <div class="overflow-x-auto">
                  <table class="w-full">
                    <thead>
                      <tr class="border-b border-gray-200">
                        <th
                          class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap"
                        >
                          Student
                        </th>
                        <th
                          class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap"
                        >
                          Department
                        </th>
                        <th
                          class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap"
                        >
                          Phone
                        </th>
                        <th
                          class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap"
                        >
                          Join Date
                        </th>
                        <th
                          class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap"
                        >
                          Status
                        </th>
                        <th
                          class="text-left py-3 px-4 text-sm font-roboto font-medium text-gray-600 whitespace-nowrap"
                        >
                          Action
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        class="border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer bg-white"
                      >
                        <td class="py-3 px-4">
                          <div class="flex items-center gap-3">
                            <img
                              alt="Md. Rakibul Islam"
                              class="w-10 h-10 rounded-full object-cover object-top"
                              src="assets/img_res/a9c5f7f59d59fabb79832f8287c8c3ff.jpg"
                            /><span
                              class="text-sm font-inter text-dark whitespace-nowrap"
                              >Md. Rakibul Islam</span
                            >
                          </div>
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          CSE
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          01712345678
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          2024-01-15
                        </td>
                        <td class="py-3 px-4">
                          <span
                            class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent"
                            >Approved</span
                          >
                        </td>
                        <td class="py-3 px-4">
                          <button
                            class="p-1 hover:bg-gray-200 rounded cursor-pointer"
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
                              class="lucide lucide-ellipsis-vertical text-gray-600"
                              aria-hidden="true"
                            >
                              <circle cx="12" cy="12" r="1"></circle>
                              <circle cx="12" cy="5" r="1"></circle>
                              <circle cx="12" cy="19" r="1"></circle>
                            </svg>
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer bg-gray-50/50"
                      >
                        <td class="py-3 px-4">
                          <div class="flex items-center gap-3">
                            <img
                              alt="Fatema Akter"
                              class="w-10 h-10 rounded-full object-cover object-top"
                              src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-002&orientation=squarish"
                            /><span
                              class="text-sm font-inter text-dark whitespace-nowrap"
                              >Fatema Akter</span
                            >
                          </div>
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          BBA
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          01823456789
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          2024-01-14
                        </td>
                        <td class="py-3 px-4">
                          <span
                            class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-yellow-100 text-yellow-700"
                            >Pending</span
                          >
                        </td>
                        <td class="py-3 px-4">
                          <button
                            class="p-1 hover:bg-gray-200 rounded cursor-pointer"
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
                              class="lucide lucide-ellipsis-vertical text-gray-600"
                              aria-hidden="true"
                            >
                              <circle cx="12" cy="12" r="1"></circle>
                              <circle cx="12" cy="5" r="1"></circle>
                              <circle cx="12" cy="19" r="1"></circle>
                            </svg>
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer bg-white"
                      >
                        <td class="py-3 px-4">
                          <div class="flex items-center gap-3">
                            <img
                              alt="Sabbir Ahmed"
                              class="w-10 h-10 rounded-full object-cover object-top"
                              src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-003&orientation=squarish"
                            /><span
                              class="text-sm font-inter text-dark whitespace-nowrap"
                              >Sabbir Ahmed</span
                            >
                          </div>
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          EEE
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          01934567890
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          2024-01-13
                        </td>
                        <td class="py-3 px-4">
                          <span
                            class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent"
                            >Approved</span
                          >
                        </td>
                        <td class="py-3 px-4">
                          <button
                            class="p-1 hover:bg-gray-200 rounded cursor-pointer"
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
                              class="lucide lucide-ellipsis-vertical text-gray-600"
                              aria-hidden="true"
                            >
                              <circle cx="12" cy="12" r="1"></circle>
                              <circle cx="12" cy="5" r="1"></circle>
                              <circle cx="12" cy="19" r="1"></circle>
                            </svg>
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer bg-gray-50/50"
                      >
                        <td class="py-3 px-4">
                          <div class="flex items-center gap-3">
                            <img
                              alt="Nusrat Jahan"
                              class="w-10 h-10 rounded-full object-cover object-top"
                              src="https://readdy.ai/api/search-image?query=bangladeshi%20female%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-004&orientation=squarish"
                            /><span
                              class="text-sm font-inter text-dark whitespace-nowrap"
                              >Nusrat Jahan</span
                            >
                          </div>
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          CSE
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          01645678901
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          2024-01-12
                        </td>
                        <td class="py-3 px-4">
                          <span
                            class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-accent/10 text-accent"
                            >Approved</span
                          >
                        </td>
                        <td class="py-3 px-4">
                          <button
                            class="p-1 hover:bg-gray-200 rounded cursor-pointer"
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
                              class="lucide lucide-ellipsis-vertical text-gray-600"
                              aria-hidden="true"
                            >
                              <circle cx="12" cy="12" r="1"></circle>
                              <circle cx="12" cy="5" r="1"></circle>
                              <circle cx="12" cy="19" r="1"></circle>
                            </svg>
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer bg-white"
                      >
                        <td class="py-3 px-4">
                          <div class="flex items-center gap-3">
                            <img
                              alt="Tanvir Hossain"
                              class="w-10 h-10 rounded-full object-cover object-top"
                              src="https://readdy.ai/api/search-image?query=bangladeshi%20male%20student%20portrait%20formal%20attire%20clean%20background%20confident%20young%20professional%20headshot&width=100&height=100&seq=student-005&orientation=squarish"
                            /><span
                              class="text-sm font-inter text-dark whitespace-nowrap"
                              >Tanvir Hossain</span
                            >
                          </div>
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          BBA
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          01756789012
                        </td>
                        <td
                          class="py-3 px-4 text-sm font-inter text-gray-600 whitespace-nowrap"
                        >
                          2024-01-11
                        </td>
                        <td class="py-3 px-4">
                          <span
                            class="px-3 py-1 rounded-full text-xs font-roboto whitespace-nowrap bg-yellow-100 text-yellow-700"
                            >Pending</span
                          >
                        </td>
                        <td class="py-3 px-4">
                          <button
                            class="p-1 hover:bg-gray-200 rounded cursor-pointer"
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
                              class="lucide lucide-ellipsis-vertical text-gray-600"
                              aria-hidden="true"
                            >
                              <circle cx="12" cy="12" r="1"></circle>
                              <circle cx="12" cy="5" r="1"></circle>
                              <circle cx="12" cy="19" r="1"></circle>
                            </svg>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div
                class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm"
              >
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-lg font-poppins font-semibold text-dark">
                    Notice Board
                  </h3>
                  <button
                    class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-roboto hover:bg-primary/90 transition-colors whitespace-nowrap cursor-pointer"
                  >
                    <i class="ri-add-line mr-2"></i>Create
                  </button>
                </div>
                <div class="space-y-3">
                  <div
                    class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-all cursor-pointer"
                  >
                    <div class="flex items-start justify-between mb-2">
                      <h3
                        class="text-sm font-roboto font-medium text-dark flex-1"
                      >
                        Semester Final Exam Schedule Published
                      </h3>
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="14"
                        height="14"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-pin text-primary"
                        aria-hidden="true"
                      >
                        <path d="M12 17v5"></path>
                        <path
                          d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"
                        ></path>
                      </svg>
                    </div>
                    <div class="flex items-center gap-2 mb-3">
                      <span
                        class="px-2 py-1 bg-secondary/10 text-secondary rounded text-xs font-inter whitespace-nowrap"
                        >Academic</span
                      ><span
                        class="text-xs text-gray-500 font-inter whitespace-nowrap"
                        >2024-01-15</span
                      >
                    </div>
                    <div class="flex items-center gap-2">
                      <button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-eye text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                          ></path>
                          <circle cx="12" cy="12" r="3"></circle>
                        </svg></button
                      ><button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-square-pen text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                          ></path>
                          <path
                            d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"
                          ></path>
                        </svg>
                      </button>
                    </div>
                  </div>
                  <div
                    class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-all cursor-pointer"
                  >
                    <div class="flex items-start justify-between mb-2">
                      <h3
                        class="text-sm font-roboto font-medium text-dark flex-1"
                      >
                        Winter Break Announcement
                      </h3>
                    </div>
                    <div class="flex items-center gap-2 mb-3">
                      <span
                        class="px-2 py-1 bg-secondary/10 text-secondary rounded text-xs font-inter whitespace-nowrap"
                        >General</span
                      ><span
                        class="text-xs text-gray-500 font-inter whitespace-nowrap"
                        >2024-01-14</span
                      >
                    </div>
                    <div class="flex items-center gap-2">
                      <button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-eye text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                          ></path>
                          <circle cx="12" cy="12" r="3"></circle>
                        </svg></button
                      ><button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-square-pen text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                          ></path>
                          <path
                            d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"
                          ></path>
                        </svg>
                      </button>
                    </div>
                  </div>
                  <div
                    class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-all cursor-pointer"
                  >
                    <div class="flex items-start justify-between mb-2">
                      <h3
                        class="text-sm font-roboto font-medium text-dark flex-1"
                      >
                        New Course Registration Open
                      </h3>
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="14"
                        height="14"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-pin text-primary"
                        aria-hidden="true"
                      >
                        <path d="M12 17v5"></path>
                        <path
                          d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"
                        ></path>
                      </svg>
                    </div>
                    <div class="flex items-center gap-2 mb-3">
                      <span
                        class="px-2 py-1 bg-secondary/10 text-secondary rounded text-xs font-inter whitespace-nowrap"
                        >Academic</span
                      ><span
                        class="text-xs text-gray-500 font-inter whitespace-nowrap"
                        >2024-01-13</span
                      >
                    </div>
                    <div class="flex items-center gap-2">
                      <button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-eye text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                          ></path>
                          <circle cx="12" cy="12" r="3"></circle>
                        </svg></button
                      ><button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-square-pen text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                          ></path>
                          <path
                            d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"
                          ></path>
                        </svg>
                      </button>
                    </div>
                  </div>
                  <div
                    class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-all cursor-pointer"
                  >
                    <div class="flex items-start justify-between mb-2">
                      <h3
                        class="text-sm font-roboto font-medium text-dark flex-1"
                      >
                        Library Timing Update
                      </h3>
                    </div>
                    <div class="flex items-center gap-2 mb-3">
                      <span
                        class="px-2 py-1 bg-secondary/10 text-secondary rounded text-xs font-inter whitespace-nowrap"
                        >Facility</span
                      ><span
                        class="text-xs text-gray-500 font-inter whitespace-nowrap"
                        >2024-01-12</span
                      >
                    </div>
                    <div class="flex items-center gap-2">
                      <button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-eye text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                          ></path>
                          <circle cx="12" cy="12" r="3"></circle>
                        </svg></button
                      ><button
                        class="p-1 hover:bg-gray-100 rounded cursor-pointer"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="14"
                          viewbox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          class="lucide lucide-square-pen text-gray-600"
                          aria-hidden="true"
                        >
                          <path
                            d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                          ></path>
                          <path
                            d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"
                          ></path>
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-10">
              <h2 class="text-xl font-poppins font-semibold text-dark mb-6">
                Quick Actions
              </h2>
              <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <button
                  class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300 flex flex-col items-center justify-center gap-3 cursor-pointer group"
                >
                  <div
                    class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center group-hover:bg-primary/20 transition-colors"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-user-plus"
                        aria-hidden="true"
                      >
                        <path
                          d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"
                        ></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <line x1="19" x2="19" y1="8" y2="14"></line>
                        <line x1="22" x2="16" y1="11" y2="11"></line>
                      </svg>
                    </div>
                  </div>
                  <span
                    class="text-sm font-roboto font-medium text-dark whitespace-nowrap"
                    >Add Student</span
                  ></button
                ><button
                  class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300 flex flex-col items-center justify-center gap-3 cursor-pointer group"
                >
                  <div
                    class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center group-hover:bg-primary/20 transition-colors"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-file-up"
                        aria-hidden="true"
                      >
                        <path
                          d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"
                        ></path>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                        <path d="M12 12v6"></path>
                        <path d="m15 15-3-3-3 3"></path>
                      </svg>
                    </div>
                  </div>
                  <span
                    class="text-sm font-roboto font-medium text-dark whitespace-nowrap"
                    >Upload Result</span
                  ></button
                ><button
                  class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300 flex flex-col items-center justify-center gap-3 cursor-pointer group"
                >
                  <div
                    class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center group-hover:bg-primary/20 transition-colors"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-bell-plus"
                        aria-hidden="true"
                      >
                        <path d="M10.268 21a2 2 0 0 0 3.464 0"></path>
                        <path d="M15 8h6"></path>
                        <path d="M18 5v6"></path>
                        <path
                          d="M20.002 14.464a9 9 0 0 0 .738.863A1 1 0 0 1 20 17H4a1 1 0 0 1-.74-1.673C4.59 13.956 6 12.499 6 8a6 6 0 0 1 8.75-5.332"
                        ></path>
                      </svg>
                    </div>
                  </div>
                  <span
                    class="text-sm font-roboto font-medium text-dark whitespace-nowrap"
                    >Publish Notice</span
                  ></button
                ><button
                  class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300 flex flex-col items-center justify-center gap-3 cursor-pointer group"
                >
                  <div
                    class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center group-hover:bg-primary/20 transition-colors"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-user-cog"
                        aria-hidden="true"
                      >
                        <path d="M10 15H6a4 4 0 0 0-4 4v2"></path>
                        <path d="m14.305 16.53.923-.382"></path>
                        <path d="m15.228 13.852-.923-.383"></path>
                        <path d="m16.852 12.228-.383-.923"></path>
                        <path d="m16.852 17.772-.383.924"></path>
                        <path d="m19.148 12.228.383-.923"></path>
                        <path d="m19.53 18.696-.382-.924"></path>
                        <path d="m20.772 13.852.924-.383"></path>
                        <path d="m20.772 16.148.924.383"></path>
                        <circle cx="18" cy="15" r="3"></circle>
                        <circle cx="9" cy="7" r="4"></circle>
                      </svg>
                    </div>
                  </div>
                  <span
                    class="text-sm font-roboto font-medium text-dark whitespace-nowrap"
                    >Manage Teachers</span
                  ></button
                ><button
                  class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md hover:scale-105 transition-all duration-300 flex flex-col items-center justify-center gap-3 cursor-pointer group"
                >
                  <div
                    class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center group-hover:bg-primary/20 transition-colors"
                  >
                    <div class="text-primary">
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewbox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-folder-plus"
                        aria-hidden="true"
                      >
                        <path d="M12 10v6"></path>
                        <path d="M9 13h6"></path>
                        <path
                          d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"
                        ></path>
                      </svg>
                    </div>
                  </div>
                  <span
                    class="text-sm font-roboto font-medium text-dark whitespace-nowrap"
                    >Add Department</span
                  >
                </button>
              </div>
            </div>
            <div
              class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm mb-6"
            >
              <h2 class="text-xl font-poppins font-semibold text-dark mb-6">
                System Activity Log
              </h2>
              <div class="space-y-3 max-h-80 overflow-y-auto">
                <div
                  class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full bg-accent"></div>
                    <div>
                      <p class="text-sm font-roboto font-medium text-dark">
                        Student Registration
                      </p>
                      <p class="text-xs text-gray-500 font-inter">Students</p>
                    </div>
                  </div>
                  <span
                    class="text-xs text-gray-500 font-inter whitespace-nowrap"
                    >5 mins ago</span
                  >
                </div>
                <div
                  class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full bg-accent"></div>
                    <div>
                      <p class="text-sm font-roboto font-medium text-dark">
                        Result Published
                      </p>
                      <p class="text-xs text-gray-500 font-inter">Results</p>
                    </div>
                  </div>
                  <span
                    class="text-xs text-gray-500 font-inter whitespace-nowrap"
                    >15 mins ago</span
                  >
                </div>
                <div
                  class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full bg-accent"></div>
                    <div>
                      <p class="text-sm font-roboto font-medium text-dark">
                        Notice Created
                      </p>
                      <p class="text-xs text-gray-500 font-inter">Notices</p>
                    </div>
                  </div>
                  <span
                    class="text-xs text-gray-500 font-inter whitespace-nowrap"
                    >1 hour ago</span
                  >
                </div>
                <div
                  class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full bg-secondary"></div>
                    <div>
                      <p class="text-sm font-roboto font-medium text-dark">
                        Teacher Profile Updated
                      </p>
                      <p class="text-xs text-gray-500 font-inter">Teachers</p>
                    </div>
                  </div>
                  <span
                    class="text-xs text-gray-500 font-inter whitespace-nowrap"
                    >2 hours ago</span
                  >
                </div>
                <div
                  class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div class="flex items-center gap-4">
                    <div class="w-2 h-2 rounded-full bg-accent"></div>
                    <div>
                      <p class="text-sm font-roboto font-medium text-dark">
                        Payment Received
                      </p>
                      <p class="text-xs text-gray-500 font-inter">Payments</p>
                    </div>
                  </div>
                  <span
                    class="text-xs text-gray-500 font-inter whitespace-nowrap"
                    >3 hours ago</span
                  >
                </div>
              </div>
            </div>
            <footer class="text-center py-6 border-t border-gray-200">
              <p class="text-sm text-gray-500 font-inter">
                © BIIT Admin Panel — All rights reserved.
              </p>
            </footer>
          </div>

@endsection
