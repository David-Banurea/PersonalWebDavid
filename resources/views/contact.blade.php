@extends('layouts.app')

@section('title', 'Contact Me')
@section('description', 'Get in touch with me. I\'d love to hear from you about new opportunities or collaborations.')

@section('content')
<!-- Breadcrumb -->
<div class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex text-sm">
            <a href="/" class="text-blue-600 dark:text-blue-400 hover:underline">Home</a>
            <span class="mx-2 text-slate-600 dark:text-slate-400">/</span>
            <span class="text-slate-900 dark:text-white">Contact</span>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="py-16 sm:py-24 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-slate-800 dark:to-slate-700">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4 text-slate-900 dark:text-white">Get In Touch</h1>
        <p class="text-lg text-slate-700 dark:text-slate-300 max-w-2xl mx-auto">
            Have a project in mind or want to collaborate? I'd love to hear from you. Let me know how I can help!
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 sm:py-24 bg-white dark:bg-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Contact Information -->
            <div class="lg:col-span-1">
                <div class="space-y-8">
                    <!-- Email -->
                    <div>
                        <div class="flex items-center mb-3">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white ml-3">Email</h3>
                        </div>
                        <p class="text-slate-700 dark:text-slate-300">david@example.com</p>
                        <a href="mailto:david@example.com" class="text-blue-600 dark:text-blue-400 hover:underline">Send me an email</a>
                    </div>

                    <!-- Phone -->
                    <div>
                        <div class="flex items-center mb-3">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948.684l1.498 4.493a1 1 0 00.502.609l2.01 1.084a1 1 0 001.092-.218l1.795-1.794a1 1 0 011.414 0l2.121 2.121a1 1 0 010 1.414l-1.794 1.795a1 1 0 00-.218 1.092l1.084 2.01a1 1 0 00.609.502l4.493 1.498a1 1 0 00.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white ml-3">Phone</h3>
                        </div>
                        <p class="text-slate-700 dark:text-slate-300">+62 123 4567 8901</p>
                        <a href="tel:+621234567890" class="text-blue-600 dark:text-blue-400 hover:underline">Call me</a>
                    </div>

                    <!-- Location -->
                    <div>
                        <div class="flex items-center mb-3">
                            <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white ml-3">Location</h3>
                        </div>
                        <p class="text-slate-700 dark:text-slate-300">
                            Jakarta, Indonesia
                        </p>
                    </div>

                    <!-- Social Links -->
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Follow Me</h3>
                        <div class="flex gap-4">
                            <a href="https://github.com" target="_blank" class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center hover:bg-slate-300 dark:hover:bg-slate-600 transition">
                                <svg class="w-5 h-5 text-slate-900 dark:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.6.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v 3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                            </a>
                            <a href="https://linkedin.com" target="_blank" class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center hover:bg-slate-300 dark:hover:bg-slate-600 transition">
                                <svg class="w-5 h-5 text-slate-900 dark:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.475-2.236-1.986-2.236-1.081 0-1.722.731-2.004 1.438-.103.25-.129.599-.129.948v5.419h-3.554s.05-8.736 0-9.646h3.554v1.364c.429-.66 1.191-1.6 2.897-1.6 2.117 0 3.704 1.385 3.704 4.362v5.52zM5.337 9.433c-1.144 0-1.915-.762-1.915-1.715 0-.955.77-1.715 1.916-1.715 1.144 0 1.914.76 1.914 1.715 0 .953-.77 1.715-1.914 1.715zm1.575 11.019H3.762V9.807h3.15v10.645zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/></svg>
                            </a>
                            <a href="https://twitter.com" target="_blank" class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center hover:bg-slate-300 dark:hover:bg-slate-600 transition">
                                <svg class="w-5 h-5 text-slate-900 dark:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <form action="/contact" method="POST" class="bg-slate-50 dark:bg-slate-800 p-8 rounded-lg">
                    @csrf
                    
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-800 dark:text-red-200 rounded-lg">
                            <p class="font-semibold mb-2">Please fix the following errors:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-6 p-4 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-800 dark:text-green-200 rounded-lg">
                            <p class="font-semibold">✓ {{ session('success') }}</p>
                        </div>
                    @endif

                    <!-- Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Full Name *
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-blue-400"
                            placeholder="Your name"
                            required
                        >
                    </div>

                    <!-- Email Field -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Email Address *
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-blue-400"
                            placeholder="your.email@example.com"
                            required
                        >
                    </div>

                    <!-- Subject Field -->
                    <div class="mb-6">
                        <label for="subject" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Subject *
                        </label>
                        <input 
                            type="text" 
                            id="subject" 
                            name="subject" 
                            value="{{ old('subject') }}"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-blue-400"
                            placeholder="What is this about?"
                            required
                        >
                    </div>

                    <!-- Category Field -->
                    <div class="mb-6">
                        <label for="category" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Category
                        </label>
                        <select 
                            id="category" 
                            name="category"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-blue-400"
                        >
                            <option value="">Select a category</option>
                            <option value="project">Project Inquiry</option>
                            <option value="collaboration">Collaboration</option>
                            <option value="feedback">Feedback</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Message Field -->
                    <div class="mb-6">
                        <label for="message" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Message *
                        </label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="6"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-blue-400"
                            placeholder="Tell me about your project or inquiry..."
                            required
                        >{{ old('message') }}</textarea>
                    </div>

                    <!-- Budget Field (Optional) -->
                    <div class="mb-6">
                        <label for="budget" class="block text-sm font-semibold text-slate-900 dark:text-white mb-2">
                            Budget (Optional)
                        </label>
                        <select 
                            id="budget" 
                            name="budget"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-blue-400"
                        >
                            <option value="">Select budget range</option>
                            <option value="under_1m">Under $1,000</option>
                            <option value="1m_5m">$1,000 - $5,000</option>
                            <option value="5m_10m">$5,000 - $10,000</option>
                            <option value="10m_plus">$10,000+</option>
                        </select>
                    </div>

                    <!-- Checkbox -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input 
                                type="checkbox" 
                                name="agree" 
                                class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-600"
                                required
                            >
                            <span class="ml-2 text-sm text-slate-700 dark:text-slate-300">
                                I agree to the privacy policy and terms of service *
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition"
                    >
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 sm:py-24 bg-slate-50 dark:bg-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4 text-slate-900 dark:text-white">Frequently Asked Questions</h2>
            <div class="w-16 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <div class="space-y-6">
            <!-- FAQ 1 -->
            <details class="bg-white dark:bg-slate-900 p-6 rounded-lg shadow-md">
                <summary class="flex justify-between items-center cursor-pointer font-semibold text-slate-900 dark:text-white">
                    What is your typical project timeline?
                    <span class="text-blue-600">+</span>
                </summary>
                <p class="text-slate-700 dark:text-slate-300 mt-4">
                    Project timeline depends on complexity and scope. Small projects (landing pages, blogs) typically take 2-4 weeks, while medium projects (e-commerce sites, web apps) take 4-8 weeks. Complex custom applications may take 2-3 months or more.
                </p>
            </details>

            <!-- FAQ 2 -->
            <details class="bg-white dark:bg-slate-900 p-6 rounded-lg shadow-md">
                <summary class="flex justify-between items-center cursor-pointer font-semibold text-slate-900 dark:text-white">
                    Do you offer maintenance and support after project completion?
                    <span class="text-blue-600">+</span>
                </summary>
                <p class="text-slate-700 dark:text-slate-300 mt-4">
                    Yes! I offer ongoing maintenance and support packages. This includes bug fixes, security updates, performance optimization, and feature enhancements. We can discuss the best support plan for your needs.
                </p>
            </details>

            <!-- FAQ 3 -->
            <details class="bg-white dark:bg-slate-900 p-6 rounded-lg shadow-md">
                <summary class="flex justify-between items-center cursor-pointer font-semibold text-slate-900 dark:text-white">
                    What technologies do you work with?
                    <span class="text-blue-600">+</span>
                </summary>
                <p class="text-slate-700 dark:text-slate-300 mt-4">
                    I primarily work with Laravel, Vue.js, Tailwind CSS, PHP, and MySQL. I'm also experienced with HTML5, CSS3, JavaScript, and various other modern web technologies. I'm always learning new tools and frameworks!
                </p>
            </details>

            <!-- FAQ 4 -->
            <details class="bg-white dark:bg-slate-900 p-6 rounded-lg shadow-md">
                <summary class="flex justify-between items-center cursor-pointer font-semibold text-slate-900 dark:text-white">
                    How do you handle project communication?
                    <span class="text-blue-600">+</span>
                </summary>
                <p class="text-slate-700 dark:text-slate-300 mt-4">
                    Clear communication is key! I use email, Slack, or Zoom calls for regular updates. I provide progress reports and am always available for questions. I believe in keeping clients informed every step of the way.
                </p>
            </details>
        </div>
    </div>
</section>

@endsection
