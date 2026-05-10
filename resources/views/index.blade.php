@extends('layouts.app')

@section('title', 'Home - Junior Web Developer Portfolio')
@section('description', 'Welcome to my portfolio. Discover my projects, skills, and experience as a junior web developer.')

@section('content')
<!-- Hero Section -->
<section class="py-5 py-md-6 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left Content -->
            <div class="col-md-6">
                <h1 class="display-4 fw-bold mb-4">
                    Hi, I'm <span class="text-primary">David</span>
                </h1>
                <p class="lead text-muted mb-4">
                    A passionate Junior Web Developer dedicated to building beautiful, responsive, and user-friendly web applications. Currently exploring modern web technologies like Laravel, Vue.js, and Bootstrap 5.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#projects" class="btn btn-primary btn-lg">View My Work</a>
                    <a href="/contact" class="btn btn-outline-primary btn-lg">Get In Touch</a>
                </div>
            </div>

            <!-- Right Content - Avatar -->
            <div class="col-md-6 d-flex justify-content-center">
                <div class="p-5 bg-primary bg-opacity-10 rounded-4 text-center" style="width: 300px; height: 300px; display: flex; align-items: center; justify-content: center;">
                    <div style="font-size: 120px;">👨‍💻</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5 py-md-6 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">About Me</h2>
            <div class="mx-auto" style="width: 80px; height: 4px; background-color: var(--bs-primary);"></div>
        </div>

        <div class="row g-5">
            <!-- About Text -->
            <div class="col-md-6">
                <p class="text-muted mb-3 lh-lg">
                    I'm a junior web developer with a passion for creating elegant solutions to complex problems. With a strong foundation in web development fundamentals and modern frameworks, I strive to write clean, maintainable code that delivers exceptional user experiences.
                </p>
                <p class="text-muted mb-3 lh-lg">
                    My journey in web development started with learning HTML, CSS, and JavaScript, and has evolved to include proficiency in Laravel, Vue.js, and responsive design with Bootstrap 5. I'm constantly learning and exploring new technologies to improve my craft.
                </p>
                <p class="text-muted lh-lg">
                    When I'm not coding, you can find me reading tech blogs, contributing to open-source projects, or exploring new design trends. I'm looking forward to collaborating with amazing teams to build impactful web solutions.
                </p>
            </div>

            <!-- Quick Stats -->
            <div class="col-md-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card border-0 bg-light p-4 text-center">
                            <div class="fs-2 fw-bold text-primary mb-2">5+</div>
                            <p class="text-muted small">Projects Completed</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 bg-light p-4 text-center">
                            <div class="fs-2 fw-bold text-info mb-2">1+</div>
                            <p class="text-muted small">Years Experience</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 bg-light p-4 text-center">
                            <div class="fs-2 fw-bold text-success mb-2">10+</div>
                            <p class="text-muted small">Technologies</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 bg-light p-4 text-center">
                            <div class="fs-2 fw-bold text-danger mb-2">100%</div>
                            <p class="text-muted small">Dedication</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-5 py-md-6 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Skills & Technologies</h2>
            <div class="mx-auto" style="width: 80px; height: 4px; background-color: var(--bs-primary);"></div>
        </div>

        <div class="row g-4">
            <!-- Frontend -->
            <div class="col-md-4">
                <div class="card border-0 h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Frontend</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> HTML5 & CSS3</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> JavaScript (ES6+)</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Vue.js</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Bootstrap 5</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Responsive Design</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Backend -->
            <div class="col-md-4">
                <div class="card border-0 h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Backend</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> PHP</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Laravel Framework</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> RESTful API</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> MySQL & Database</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Auth & Authorization</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tools & Others -->
            <div class="col-md-4">
                <div class="card border-0 h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Tools & Others</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Git & GitHub</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> VS Code</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Postman</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> Figma</li>
                            <li class="mb-2"><span class="badge bg-primary rounded-circle me-2">✓</span> WordPress</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-5 py-md-6 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Featured Projects</h2>
            <div class="mx-auto" style="width: 80px; height: 4px; background-color: var(--bs-primary);"></div>
        </div>

        <div class="row g-4">
            <!-- Project 1 -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="bg-primary bg-opacity-25 p-5 text-center">
                        <span style="font-size: 60px;">📱</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">E-Commerce Platform</h5>
                        <p class="card-text text-muted small mb-3">
                            A full-stack e-commerce application built with Laravel and Vue.js.
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-light text-dark">Laravel</span>
                            <span class="badge bg-light text-dark">Vue.js</span>
                            <span class="badge bg-light text-dark">Stripe</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-primary btn-sm flex-grow-1">Live Demo</a>
                            <a href="#" class="btn btn-outline-primary btn-sm flex-grow-1">GitHub</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="bg-success bg-opacity-25 p-5 text-center">
                        <span style="font-size: 60px;">📊</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Task Management System</h5>
                        <p class="card-text text-muted small mb-3">
                            A collaborative task management application with real-time updates.
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-light text-dark">Laravel</span>
                            <span class="badge bg-light text-dark">Bootstrap</span>
                            <span class="badge bg-light text-dark">MySQL</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-primary btn-sm flex-grow-1">Live Demo</a>
                            <a href="#" class="btn btn-outline-primary btn-sm flex-grow-1">GitHub</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="bg-info bg-opacity-25 p-5 text-center">
                        <span style="font-size: 60px;">🎨</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Portfolio Website</h5>
                        <p class="card-text text-muted small mb-3">
                            A modern, responsive portfolio website showcasing projects.
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-light text-dark">HTML5</span>
                            <span class="badge bg-light text-dark">CSS3</span>
                            <span class="badge bg-light text-dark">JavaScript</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-primary btn-sm flex-grow-1">Live Demo</a>
                            <a href="#" class="btn btn-outline-primary btn-sm flex-grow-1">GitHub</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="bg-warning bg-opacity-25 p-5 text-center">
                        <span style="font-size: 60px;">🍕</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Restaurant Ordering App</h5>
                        <p class="card-text text-muted small mb-3">
                            A complete restaurant management system with order tracking.
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-light text-dark">Laravel</span>
                            <span class="badge bg-light text-dark">Vue.js</span>
                            <span class="badge bg-light text-dark">Google Maps</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-primary btn-sm flex-grow-1">Live Demo</a>
                            <a href="#" class="btn btn-outline-primary btn-sm flex-grow-1">GitHub</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="/projects" class="btn btn-primary btn-lg">View All Projects</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 py-md-6 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">What People Say</h2>
            <div class="mx-auto" style="width: 80px; height: 4px; background-color: var(--bs-primary);"></div>
        </div>

        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-warning mb-3">★★★★★</div>
                        <p class="card-text text-muted small mb-3">
                            "David is a talented developer who delivered exceptional work on our e-commerce project."
                        </p>
                        <div class="d-flex align-items-center">
                            <span style="font-size: 30px;" class="me-3">👨</span>
                            <div>
                                <p class="fw-bold small mb-0">John Doe</p>
                                <p class="text-muted small mb-0">CEO, Tech Startup</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-warning mb-3">★★★★★</div>
                        <p class="card-text text-muted small mb-3">
                            "Working with David was a pleasure. He's responsive, professional, and truly cares."
                        </p>
                        <div class="d-flex align-items-center">
                            <span style="font-size: 30px;" class="me-3">👩</span>
                            <div>
                                <p class="fw-bold small mb-0">Jane Smith</p>
                                <p class="text-muted small mb-0">Project Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-warning mb-3">★★★★★</div>
                        <p class="card-text text-muted small mb-3">
                            "David's dedication to learning is evident. He's a great team player and always willing."
                        </p>
                        <div class="d-flex align-items-center">
                            <span style="font-size: 30px;" class="me-3">👨</span>
                            <div>
                                <p class="fw-bold small mb-0">Mike Johnson</p>
                                <p class="text-muted small mb-0">Senior Developer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 py-md-6 bg-primary text-white">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-3">Ready to Work Together?</h2>
        <p class="lead mb-4">
            I'm always interested in hearing about new projects and opportunities. Feel free to reach out!
        </p>
        <a href="/contact" class="btn btn-light btn-lg">Send Me an Email</a>
    </div>
</section>

@endsection

@section('__discarded_duplicate_content')
<!-- CTA Section -->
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
<section class="py-5 py-md-6 bg-primary text-white text-center">
    <div class="container">
        <h2 class="display-5 fw-bold mb-4">Ready to Work Together?</h2>
        <p class="lead mb-4">
            I'm always interested in hearing about new projects and opportunities. Feel free to reach out!
        </p>
        <a href="/contact" class="btn btn-light btn-lg">
            Send Me an Email
        </a>
    </div>
</section>

@endsection
