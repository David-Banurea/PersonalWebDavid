@extends('layouts.app')

@section('title', 'Home - Junior Web Developer Portfolio')
@section('description', 'Welcome to my portfolio. Discover my projects, skills, and experience as a junior web developer.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-slate-800 dark:to-slate-700 py-20 sm:py-32">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div>
                <h1 class="text-4xl sm:text-5xl font-bold mb-6 text-slate-900 dark:text-white leading-tight">
                    Hi, I'm <span class="text-blue-600 dark:text-blue-400">David</span>
                </h1>
                <p class="text-lg text-slate-700 dark:text-slate-300 mb-6">
                    A passionate Junior Web Developer dedicated to building beautiful, responsive, and user-friendly web applications. Currently exploring modern web technologies like Laravel, Vue.js, and Tailwind CSS.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#projects" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                        View My Work
                    </a>
                    <a href="#contact" class="px-6 py-3 border-2 border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg font-semibold hover:bg-blue-50 dark:hover:bg-slate-700 transition">
                        Get In Touch
                    </a>
                </div>
            </div>

            <!-- Right Content - Avatar -->
            <div class="flex justify-center">
                <div class="w-48 h-48 sm:w-64 sm:h-64 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-2xl flex items-center justify-center shadow-2xl">
                    <div class="text-center">
                        <div class="text-6xl sm:text-8xl">👨‍💻</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 sm:py-32 bg-white dark:bg-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-slate-900 dark:text-white">About Me</h2>
            <div class="w-16 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- About Text -->
            <div>
                <p class="text-slate-700 dark:text-slate-300 mb-4 leading-relaxed">
                    I'm a junior web developer with a passion for creating elegant solutions to complex problems. With a strong foundation in web development fundamentals and modern frameworks, I strive to write clean, maintainable code that delivers exceptional user experiences.
                </p>
                <p class="text-slate-700 dark:text-slate-300 mb-4 leading-relaxed">
                    My journey in web development started with learning HTML, CSS, and JavaScript, and has evolved to include proficiency in Laravel, Vue.js, and responsive design with Tailwind CSS. I'm constantly learning and exploring new technologies to improve my craft.
                </p>
                <p class="text-slate-700 dark:text-slate-300 leading-relaxed">
                    When I'm not coding, you can find me reading tech blogs, contributing to open-source projects, or exploring new design trends. I'm looking forward to collaborating with amazing teams to build impactful web solutions.
                </p>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-blue-50 dark:bg-slate-800 p-6 rounded-lg text-center">
                    <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-2">5+</div>
                    <p class="text-slate-700 dark:text-slate-300">Projects Completed</p>
                </div>
                <div class="bg-indigo-50 dark:bg-slate-800 p-6 rounded-lg text-center">
                    <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">1+</div>
                    <p class="text-slate-700 dark:text-slate-300">Years Experience</p>
                </div>
                <div class="bg-purple-50 dark:bg-slate-800 p-6 rounded-lg text-center">
                    <div class="text-3xl font-bold text-purple-600 dark:text-purple-400 mb-2">10+</div>
                    <p class="text-slate-700 dark:text-slate-300">Technologies</p>
                </div>
                <div class="bg-pink-50 dark:bg-slate-800 p-6 rounded-lg text-center">
                    <div class="text-3xl font-bold text-pink-600 dark:text-pink-400 mb-2">100%</div>
                    <p class="text-slate-700 dark:text-slate-300">Dedication</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-20 sm:py-32 bg-slate-50 dark:bg-slate-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-slate-900 dark:text-white">Skills & Technologies</h2>
            <div class="w-16 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Frontend -->
            <div class="bg-white dark:bg-slate-900 p-8 rounded-lg shadow-md">
                <h3 class="text-xl font-bold mb-4 text-slate-900 dark:text-white">Frontend</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        HTML5 & CSS3
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        JavaScript (ES6+)
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Vue.js
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Tailwind CSS
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Responsive Design
                    </li>
                </ul>
            </div>

            <!-- Backend -->
            <div class="bg-white dark:bg-slate-900 p-8 rounded-lg shadow-md">
                <h3 class="text-xl font-bold mb-4 text-slate-900 dark:text-white">Backend</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        PHP
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Laravel Framework
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        RESTful API
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        MySQL & Database Design
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Authentication & Authorization
                    </li>
                </ul>
            </div>

            <!-- Tools & Others -->
            <div class="bg-white dark:bg-slate-900 p-8 rounded-lg shadow-md">
                <h3 class="text-xl font-bold mb-4 text-slate-900 dark:text-white">Tools & Others</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Git & GitHub
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        VS Code
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Postman
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        Figma
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-slate-300">
                        <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                        WordPress
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-20 sm:py-32 bg-white dark:bg-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-slate-900 dark:text-white">Featured Projects</h2>
            <div class="w-16 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Project 1 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-r from-blue-400 to-indigo-600 flex items-center justify-center">
                    <span class="text-5xl">📱</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">E-Commerce Platform</h3>
                    <p class="text-slate-700 dark:text-slate-300 mb-4">
                        A full-stack e-commerce application built with Laravel and Vue.js. Features include product catalog, shopping cart, and payment integration.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm">Laravel</span>
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm">Vue.js</span>
                        <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded-full text-sm">Stripe</span>
                    </div>
                    <div class="flex gap-3">
                        <a href="#" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                            Live Demo
                        </a>
                        <a href="#" class="flex-1 px-4 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition text-center font-semibold">
                            GitHub
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-r from-green-400 to-emerald-600 flex items-center justify-center">
                    <span class="text-5xl">📊</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Task Management System</h3>
                    <p class="text-slate-700 dark:text-slate-300 mb-4">
                        A collaborative task management application with real-time updates. Users can create projects, assign tasks, and track progress.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm">Laravel</span>
                        <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm">Tailwind</span>
                        <span class="px-3 py-1 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm">MySQL</span>
                    </div>
                    <div class="flex gap-3">
                        <a href="#" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                            Live Demo
                        </a>
                        <a href="#" class="flex-1 px-4 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition text-center font-semibold">
                            GitHub
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-r from-purple-400 to-pink-600 flex items-center justify-center">
                    <span class="text-5xl">🎨</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Portfolio Website</h3>
                    <p class="text-slate-700 dark:text-slate-300 mb-4">
                        A modern, responsive portfolio website showcasing projects and skills. Built with HTML, CSS, and JavaScript for smooth interactions.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-full text-sm">HTML5</span>
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm">CSS3</span>
                        <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded-full text-sm">JavaScript</span>
                    </div>
                    <div class="flex gap-3">
                        <a href="#" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                            Live Demo
                        </a>
                        <a href="#" class="flex-1 px-4 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition text-center font-semibold">
                            GitHub
                        </a>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="bg-slate-50 dark:bg-slate-800 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-r from-orange-400 to-red-600 flex items-center justify-center">
                    <span class="text-5xl">🍕</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-white">Restaurant Ordering App</h3>
                    <p class="text-slate-700 dark:text-slate-300 mb-4">
                        A complete restaurant management system with menu browsing, order placement, and delivery tracking features.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full text-sm">Laravel</span>
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm">Vue.js</span>
                        <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 rounded-full text-sm">Google Maps API</span>
                    </div>
                    <div class="flex gap-3">
                        <a href="#" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                            Live Demo
                        </a>
                        <a href="#" class="flex-1 px-4 py-2 border border-blue-600 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition text-center font-semibold">
                            GitHub
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="/projects" class="inline-block px-8 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                View All Projects
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 sm:py-32 bg-slate-50 dark:bg-slate-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-slate-900 dark:text-white">What People Say</h2>
            <div class="w-16 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white dark:bg-slate-900 p-8 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                </div>
                <p class="text-slate-700 dark:text-slate-300 mb-4">
                    "David is a talented developer who delivered exceptional work on our e-commerce project. His attention to detail and problem-solving skills are impressive."
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-200 dark:bg-blue-900 rounded-full flex items-center justify-center mr-3">
                        <span>👨</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900 dark:text-white">John Doe</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">CEO, Tech Startup</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white dark:bg-slate-900 p-8 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                </div>
                <p class="text-slate-700 dark:text-slate-300 mb-4">
                    "Working with David was a pleasure. He's responsive, professional, and truly cares about delivering quality code that meets requirements."
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-200 dark:bg-purple-900 rounded-full flex items-center justify-center mr-3">
                        <span>👩</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900 dark:text-white">Jane Smith</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Project Manager</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-white dark:bg-slate-900 p-8 rounded-lg shadow-md">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                </div>
                <p class="text-slate-700 dark:text-slate-300 mb-4">
                    "David's dedication to learning and improving is evident in every project. He's a great team player and always willing to help others."
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-200 dark:bg-green-900 rounded-full flex items-center justify-center mr-3">
                        <span>👨</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900 dark:text-white">Mike Johnson</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Senior Developer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 sm:py-32 bg-gradient-to-r from-blue-600 to-indigo-700 dark:from-blue-900 dark:to-indigo-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-white">Ready to Work Together?</h2>
        <p class="text-lg text-blue-100 mb-8 max-w-2xl mx-auto">
            I'm always interested in hearing about new projects and opportunities. Feel free to reach out!
        </p>
        <a href="/contact" class="inline-block px-8 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition">
            Send Me an Email
        </a>
    </div>
</section>

@endsection
