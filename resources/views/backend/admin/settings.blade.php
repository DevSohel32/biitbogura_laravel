@extends('backend.admin.layout.master')

@section('content')
    <div class="px-8 py-6">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-poppins font-semibold text-dark mb-2">
                        System Settings
                    </h1>
                    <p class="text-gray-500 font-inter">
                        Configure system preferences and institutional information
                    </p>
                </div>
                <button
                    class="px-6 py-3 bg-primary text-white rounded-lg font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-save" aria-hidden="true">
                        <path
                            d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z">
                        </path>
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7"></path>
                        <path d="M7 3v4a1 1 0 0 0 1 1h7"></path>
                    </svg>Save Changes
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-xl font-poppins font-semibold text-dark mb-6">
                        Institute Information
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Institute
                                Name</label><input
                                class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                type="text" value="Bangladesh Institute of Information Technology" />
                        </div>
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Short Name</label><input
                                class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                type="text" value="BIIT" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Email</label><input
                                    class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                    type="email" value="info@biit.edu.bd" />
                            </div>
                            <div>
                                <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Phone</label><input
                                    class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                    type="tel" value="+880 1712-345678" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Address</label><textarea
                                rows="3"
                                class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter resize-none">
    Sherpur Road, Bogura-5800, Bangladesh</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Website
                                URL</label><input
                                class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                type="url" value="https://biit.edu.bd" />
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-xl font-poppins font-semibold text-dark mb-6">
                        Email &amp; SMS Gateway
                    </h2>
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-sm font-roboto font-semibold text-dark mb-4">
                                Email Configuration
                            </h3>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">SMTP
                                            Host</label><input placeholder="smtp.gmail.com"
                                            class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                            type="text" />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">SMTP
                                            Port</label><input placeholder="587"
                                            class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                            type="text" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-sm font-roboto font-medium text-gray-700 mb-2">Username</label><input
                                            placeholder="your-email@gmail.com"
                                            class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                            type="text" />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-sm font-roboto font-medium text-gray-700 mb-2">Password</label><input
                                            placeholder="••••••••"
                                            class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                            type="password" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-roboto font-semibold text-dark mb-4">
                                SMS Gateway Configuration
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">SMS
                                        Provider</label><select
                                        class="w-full px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                                        <option>Select Provider</option>
                                        <option>Twilio</option>
                                        <option>Nexmo</option>
                                        <option>BulkSMS BD</option>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">API
                                            Key</label><input placeholder="Enter API Key"
                                            class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                            type="text" />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Sender
                                            ID</label><input placeholder="BIIT"
                                            class="w-full px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                            type="text" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-xl font-poppins font-semibold text-dark mb-6">
                        System Backup &amp; Restore
                    </h2>
                    <div class="space-y-4">
                        <div class="bg-light rounded-lg p-6 border border-gray-200">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-sm font-roboto font-semibold text-dark mb-1">
                                        Database Backup
                                    </h3>
                                    <p class="text-xs text-gray-500 font-inter">
                                        Last backup: 2024-01-15 at 02:00 AM
                                    </p>
                                </div>
                                <button
                                    class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-roboto hover:bg-primary/90 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-download" aria-hidden="true">
                                        <path d="M12 15V3"></path>
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <path d="m7 10 5 5 5-5"></path>
                                    </svg>Backup Now
                                </button>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-accent h-2 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>
                        <div class="bg-light rounded-lg p-6 border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-roboto font-semibold text-dark mb-1">
                                        Restore Database
                                    </h3>
                                    <p class="text-xs text-gray-500 font-inter">
                                        Upload backup file to restore
                                    </p>
                                </div>
                                <button
                                    class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-roboto hover:bg-gray-50 transition-colors flex items-center gap-2 whitespace-nowrap cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-upload" aria-hidden="true">
                                        <path d="M12 3v12"></path>
                                        <path d="m17 8-5-5-5 5"></path>
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    </svg>Upload Backup
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <i class="ri-alert-line text-yellow-600 text-xl"></i>
                            <p class="text-sm text-yellow-800 font-inter">
                                Automatic backups are scheduled daily at 2:00 AM
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-poppins font-semibold text-dark mb-4">
                        Institute Logo
                    </h2>
                    <div
                        class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary transition-colors cursor-pointer mb-4">
                        <div class="w-20 h-20 bg-primary/10 rounded-lg mx-auto mb-3 flex items-center justify-center">
                            <i class="ri-image-line text-primary text-3xl"></i>
                        </div>
                        <p class="text-sm text-gray-600 font-inter mb-1">
                            Click to upload logo
                        </p>
                        <p class="text-xs text-gray-400 font-inter">
                            PNG, SVG up to 2MB
                        </p>
                    </div>
                    <button
                        class="w-full px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all whitespace-nowrap cursor-pointer">
                        Upload New Logo
                    </button>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-poppins font-semibold text-dark mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-palette text-primary" aria-hidden="true">
                            <path
                                d="M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z">
                            </path>
                            <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle>
                            <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle>
                            <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle>
                            <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>
                        </svg>Theme Colors
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Primary Color</label>
                            <div class="flex items-center gap-3">
                                <input class="w-12 h-12 rounded-lg border border-gray-200 cursor-pointer" type="color"
                                    value="#1A56DB" /><input
                                    class="flex-1 px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                    type="text" value="#1A56DB" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Secondary Color</label>
                            <div class="flex items-center gap-3">
                                <input class="w-12 h-12 rounded-lg border border-gray-200 cursor-pointer" type="color"
                                    value="#0EA5E9" /><input
                                    class="flex-1 px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                    type="text" value="#0EA5E9" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Accent Color</label>
                            <div class="flex items-center gap-3">
                                <input class="w-12 h-12 rounded-lg border border-gray-200 cursor-pointer" type="color"
                                    value="#10B981" /><input
                                    class="flex-1 px-4 py-2.5 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter"
                                    type="text" value="#10B981" />
                            </div>
                        </div>
                        <button
                            class="w-full px-4 py-2 bg-light text-primary rounded-lg text-sm font-roboto hover:bg-primary hover:text-white transition-all flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-refresh-cw" aria-hidden="true">
                                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                                <path d="M21 3v5h-5"></path>
                                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                                <path d="M8 16H3v5"></path>
                            </svg>Reset to Default
                        </button>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-poppins font-semibold text-dark mb-4">
                        Academic Settings
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Current Academic
                                Year</label><select
                                class="w-full px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                                <option>2023-2024</option>
                                <option>2024-2025</option>
                                <option>2025-2026</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-roboto font-medium text-gray-700 mb-2">Current
                                Semester</label><select
                                class="w-full px-4 py-2.5 pr-8 bg-light rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm font-inter cursor-pointer">
                                <option>Spring 2024</option>
                                <option>Summer 2024</option>
                                <option>Fall 2024</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
