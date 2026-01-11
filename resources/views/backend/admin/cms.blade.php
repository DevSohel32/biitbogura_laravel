@extends('backend.admin.layout.master')
@section('content')
      <div class="px-8 py-6">
        <div class="mb-8">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                Website Content Management
              </h1>
              <p class="text-gray-500 font-inter">
                Manage public website content and appearance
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
                  class="lucide lucide-eye"
                  aria-hidden="true"
                >
                  <path
                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"
                  ></path>
                  <circle cx="12" cy="12" r="3"></circle></svg
                >Preview Website</button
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
                  class="lucide lucide-save"
                  aria-hidden="true"
                >
                  <path
                    d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"
                  ></path>
                  <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7"></path>
                  <path d="M7 3v4a1 1 0 0 0 1 1h7"></path></svg
                >Save &amp; Publish
              </button>
            </div>
          </div>
          <div
            class="bg-white rounded-xl border border-gray-200 shadow-sm p-2 mb-6 flex items-center gap-2 overflow-x-auto"
          >
            <button
              class="px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer bg-primary text-white"
            >
              Hero</button
            ><button
              class="px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100"
            >
              About</button
            ><button
              class="px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100"
            >
              Departments</button
            ><button
              class="px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100"
            >
              Teachers</button
            ><button
              class="px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100"
            >
              Gallery</button
            ><button
              class="px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100"
            >
              Notices</button
            ><button
              class="px-4 py-2.5 rounded-lg text-sm font-roboto transition-all whitespace-nowrap cursor-pointer text-gray-600 hover:bg-gray-100"
            >
              Admission
            </button>
          </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
          <h2 class="text-xl font-poppins font-semibold text-dark mb-6">
            Hero Section
          </h2>
          <div class="space-y-6">
            <div>
              <label
                class="block text-sm font-roboto font-medium text-gray-700 mb-2"
                >Main Heading</label
              ><input
                class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                type="text"
                value="Welcome to Bangladesh Institute of Information Technology"
              />
            </div>
            <div>
              <label
                class="block text-sm font-roboto font-medium text-gray-700 mb-2"
                >Subheading</label
              ><textarea
                rows="3"
                class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter resize-none"
              >
Empowering students with quality education and innovative technology since 1995. Join us to build your future.</textarea
              >
            </div>
            <div>
              <label
                class="block text-sm font-roboto font-medium text-gray-700 mb-2"
                >Background Image</label
              >
              <div
                class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-primary transition-colors cursor-pointer"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="48"
                  height="48"
                  viewbox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  class="lucide lucide-image mx-auto text-gray-400 mb-4"
                  aria-hidden="true"
                >
                  <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect>
                  <circle cx="9" cy="9" r="2"></circle>
                  <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                </svg>
                <p class="text-sm text-gray-600 font-inter mb-2">
                  Click to upload or drag and drop
                </p>
                <p class="text-xs text-gray-400 font-inter">
                  PNG, JPG up to 5MB
                </p>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label
                  class="block text-sm font-roboto font-medium text-gray-700 mb-2"
                  >Primary Button Text</label
                ><input
                  class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                  type="text"
                  value="Apply Now"
                />
              </div>
              <div>
                <label
                  class="block text-sm font-roboto font-medium text-gray-700 mb-2"
                  >Secondary Button Text</label
                ><input
                  class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                  type="text"
                  value="Learn More"
                />
              </div>
            </div>
          </div>
        </div>
      </div>

@endsection
