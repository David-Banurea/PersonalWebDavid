@extends('layouts.app')

@section('title', 'Projects & Portfolio')
@section('description', 'Explore my portfolio projects and see what I\'ve built using modern web technologies.')

@section('content')
<!-- Breadcrumb -->
<div class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex text-sm">
            <a href="/" class="text-blue-600 dark:text-blue-400 hover:underline">Home</a>
            <span class="mx-2 text-slate-600 dark:text-slate-400">/</span>
            <span class="text-slate-900 dark:text-white">Projects</span>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="py-16 sm:py-24 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-slate-800 dark:to-slate-700">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4 text-slate-900 dark:text-white">My Projects</h1>
        <p class="text-lg text-slate-700 dark:text-slate-300 max-w-2xl mx-auto">
            Explore the projects I've worked on. Each project showcases different skills and technologies.
        </p>
    </div>
</section>

<!-- Filter Section -->
<section class="py-12 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                All Projects
            </button>
            <button class="px-4 py-2 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                Web Applications
            </button>
            <button class="px-4 py-2 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                Frontend
            </button>
            <button class="px-4 py-2 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                Backend
            </button>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="py-16 sm:py-24 bg-white dark:bg-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8">
            <!-- Project 1 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-3">
                    <!-- Image -->
                    <div class="h-64 md:h-auto md:col-span-1 bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center">
                        <span class="text-6xl">📱</span>
                    </div>
                    <!-- Content -->
                    <div class="p-8 md:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-slate-900 dark:text-white">E-Commerce Platform</h3>
                            <p class="text-slate-700 dark:text-slate-300 mb-4 leading-relaxed">
                                A comprehensive e-commerce solution built with Laravel and Vue.js. Features include product catalog, shopping cart, user authentication, order management, and payment processing through Stripe. The platform includes an admin dashboard for product management and sales analytics.
                            </p>
                            <div class="mb-4">
                                <h4 class="font-semibold text-slate-900 dark:text-white mb-2">Features:</h4>
                                <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-slate-700 dark:text-slate-300">
                                    <li>✓ Product Catalog & Search</li>
                                    <li>✓ Shopping Cart System</li>
                                    <li>✓ Payment Integration</li>
                                    <li>✓ Order Management</li>
                                    <li>✓ User Profiles</li>
                                    <li>✓ Admin Dashboard</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-semibold">Laravel 10</span>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-semibold">Vue.js 3</span>
                                <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded-full text-sm font-semibold">Stripe API</span>
                                <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-semibold">Tailwind CSS</span>
                            </div>
                            <div class="flex gap-3">
                                <a href="#" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                    View Project
                                </a>
                                <a href="#" class="px-6 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition font-semibold">
                                    View Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-3">
                    <!-- Image -->
                    <div class="h-64 md:h-auto md:col-span-1 bg-gradient-to-br from-green-400 to-emerald-600 flex items-center justify-center">
                        <span class="text-6xl">📊</span>
                    </div>
                    <!-- Content -->
                    <div class="p-8 md:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-slate-900 dark:text-white">Task Management System</h3>
                            <p class="text-slate-700 dark:text-slate-300 mb-4 leading-relaxed">
                                A collaborative task management application that allows teams to organize work efficiently. Built with Laravel backend and Vue.js frontend, it provides real-time updates, team collaboration features, and comprehensive reporting capabilities.
                            </p>
                            <div class="mb-4">
                                <h4 class="font-semibold text-slate-900 dark:text-white mb-2">Features:</h4>
                                <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-slate-700 dark:text-slate-300">
                                    <li>✓ Project Management</li>
                                    <li>✓ Task Tracking</li>
                                    <li>✓ Team Collaboration</li>
                                    <li>✓ Real-time Updates</li>
                                    <li>✓ Progress Reports</li>
                                    <li>✓ Notifications</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-semibold">Laravel</span>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-semibold">Vue.js</span>
                                <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-semibold">MySQL</span>
                                <span class="px-3 py-1 bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 rounded-full text-sm font-semibold">WebSocket</span>
                            </div>
                            <div class="flex gap-3">
                                <a href="#" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                    View Project
                                </a>
                                <a href="#" class="px-6 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition font-semibold">
                                    View Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-3">
                    <!-- Image -->
                    <div class="h-64 md:h-auto md:col-span-1 bg-gradient-to-br from-purple-400 to-pink-600 flex items-center justify-center">
                        <span class="text-6xl">🎨</span>
                    </div>
                    <!-- Content -->
                    <div class="p-8 md:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-slate-900 dark:text-white">Portfolio Website</h3>
                            <p class="text-slate-700 dark:text-slate-300 mb-4 leading-relaxed">
                                A modern, responsive portfolio website showcasing projects and skills. This website demonstrates proficiency in modern web design with smooth animations, light/dark mode support, and optimal performance across all devices.
                            </p>
                            <div class="mb-4">
                                <h4 class="font-semibold text-slate-900 dark:text-white mb-2">Features:</h4>
                                <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-slate-700 dark:text-slate-300">
                                    <li>✓ Responsive Design</li>
                                    <li>✓ Dark Mode Support</li>
                                    <li>✓ Smooth Animations</li>
                                    <li>✓ Performance Optimized</li>
                                    <li>✓ SEO Friendly</li>
                                    <li>✓ Contact Form</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="px-3 py-1 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm font-semibold">HTML5</span>
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-semibold">CSS3</span>
                                <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-semibold">JavaScript</span>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-semibold">Tailwind</span>
                            </div>
                            <div class="flex gap-3">
                                <a href="#" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                    View Project
                                </a>
                                <a href="#" class="px-6 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition font-semibold">
                                    View Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-3">
                    <!-- Image -->
                    <div class="h-64 md:h-auto md:col-span-1 bg-gradient-to-br from-orange-400 to-red-600 flex items-center justify-center">
                        <span class="text-6xl">🍕</span>
                    </div>
                    <!-- Content -->
                    <div class="p-8 md:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-slate-900 dark:text-white">Restaurant Ordering App</h3>
                            <p class="text-slate-700 dark:text-slate-300 mb-4 leading-relaxed">
                                A complete restaurant management system featuring menu browsing, order placement, and delivery tracking. The application includes both customer and admin interfaces with real-time order status updates and payment integration.
                            </p>
                            <div class="mb-4">
                                <h4 class="font-semibold text-slate-900 dark:text-white mb-2">Features:</h4>
                                <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-slate-700 dark:text-slate-300">
                                    <li>✓ Menu Management</li>
                                    <li>✓ Order System</li>
                                    <li>✓ Delivery Tracking</li>
                                    <li>✓ Payment Integration</li>
                                    <li>✓ Rating System</li>
                                    <li>✓ Admin Panel</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-semibold">Laravel</span>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-semibold">Vue.js</span>
                                <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 rounded-full text-sm font-semibold">Google Maps</span>
                                <span class="px-3 py-1 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm font-semibold">Stripe</span>
                            </div>
                            <div class="flex gap-3">
                                <a href="#" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                    View Project
                                </a>
                                <a href="#" class="px-6 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition font-semibold">
                                    View Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 5 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="grid grid-cols-1 md:grid-cols-3">
                    <!-- Image -->
                    <div class="h-64 md:h-auto md:col-span-1 bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center">
                        <span class="text-6xl">📚</span>
                    </div>
                    <!-- Content -->
                    <div class="p-8 md:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-slate-900 dark:text-white">Blog & CMS Platform</h3>
                            <p class="text-slate-700 dark:text-slate-300 mb-4 leading-relaxed">
                                A comprehensive blogging platform and content management system built with Laravel. Features include article management, category organization, user roles and permissions, and SEO optimization for better search engine rankings.
                            </p>
                            <div class="mb-4">
                                <h4 class="font-semibold text-slate-900 dark:text-white mb-2">Features:</h4>
                                <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-slate-700 dark:text-slate-300">
                                    <li>✓ Article Management</li>
                                    <li>✓ Categories & Tags</li>
                                    <li>✓ User Roles</li>
                                    <li>✓ Comments System</li>
                                    <li>✓ SEO Optimization</li>
                                    <li>✓ Analytics</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm font-semibold">Laravel</span>
                                <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-semibold">Bootstrap</span>
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-semibold">MySQL</span>
                                <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded-full text-sm font-semibold">Redis</span>
                            </div>
                            <div class="flex gap-3">
                                <a href="#" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                    View Project
                                </a>
                                <a href="#" class="px-6 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition font-semibold">
                                    View Code
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 sm:py-24 bg-gradient-to-r from-blue-600 to-indigo-700 dark:from-blue-900 dark:to-indigo-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-white">Want to Work Together?</h2>
        <p class="text-lg text-blue-100 mb-8 max-w-2xl mx-auto">
            I'm always open to new projects and collaborations. Let's create something amazing!
        </p>
        <a href="/contact" class="inline-block px-8 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition">
            Start a Project
        </a>
    </div>
</section>

@endsection
