
@extends('layouts.app')

@section('title', 'Our Services - Technical India')

@section('content')

<!-- Hero Section -->
<section class="bg-slate-950 text-white py-28 text-center">
    <div class="container mx-auto px-6">

        <h1 class="text-5xl md:text-6xl font-bold">
            Our Services
        </h1>

        <p class="mt-6 text-gray-300 max-w-2xl mx-auto text-lg">
            We provide enterprise-grade digital solutions including web development,
            mobile apps, SEO, marketing and AI-based automation systems.
        </p>

    </div>
</section>

<!-- Services Grid -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-6">

        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold">What We Offer</h2>
            <p class="text-gray-500 mt-3">
                End-to-end digital services for modern businesses
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            <!-- Service 1 -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                <div class="text-5xl mb-4">💻</div>
                <h3 class="text-2xl font-bold mb-3">Web Development</h3>
                <p class="text-gray-600">
                    We build fast, secure and scalable websites for businesses and startups.
                </p>
            </div>

            <!-- Service 2 -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                <div class="text-5xl mb-4">📱</div>
                <h3 class="text-2xl font-bold mb-3">App Development</h3>
                <p class="text-gray-600">
                    Android and iOS mobile applications with modern UI and high performance.
                </p>
            </div>

            <!-- Service 3 -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                <div class="text-5xl mb-4">📈</div>
                <h3 class="text-2xl font-bold mb-3">Digital Marketing</h3>
                <p class="text-gray-600">
                    SEO, social media and paid campaigns to grow your business online.
                </p>
            </div>

            <!-- Service 4 -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                <div class="text-5xl mb-4">🔍</div>
                <h3 class="text-2xl font-bold mb-3">SEO Optimization</h3>
                <p class="text-gray-600">
                    Improve your Google rankings and increase organic traffic.
                </p>
            </div>

            <!-- Service 5 -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                <div class="text-5xl mb-4">🎨</div>
                <h3 class="text-2xl font-bold mb-3">UI/UX Design</h3>
                <p class="text-gray-600">
                    Modern, clean and conversion-focused user interface designs.
                </p>
            </div>

            <!-- Service 6 -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-2 transition">
                <div class="text-5xl mb-4">🤖</div>
                <h3 class="text-2xl font-bold mb-3">AI Solutions</h3>
                <p class="text-gray-600">
                    Smart automation and AI-powered tools for business efficiency.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-24 bg-white text-center">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold">Why Choose Us</h2>

        <div class="grid md:grid-cols-4 gap-8 mt-12">

            <div>
                <div class="text-5xl">⚡</div>
                <h3 class="text-xl font-bold mt-4">Fast Delivery</h3>
                <p class="text-gray-500 mt-2">Quick and efficient project execution</p>
            </div>

            <div>
                <div class="text-5xl">👨‍💻</div>
                <h3 class="text-xl font-bold mt-4">Expert Team</h3>
                <p class="text-gray-500 mt-2">Skilled developers and designers</p>
            </div>

            <div>
                <div class="text-5xl">🛡️</div>
                <h3 class="text-xl font-bold mt-4">Secure Code</h3>
                <p class="text-gray-500 mt-2">Safe and scalable architecture</p>
            </div>

            <div>
                <div class="text-5xl">📞</div>
                <h3 class="text-xl font-bold mt-4">24/7 Support</h3>
                <p class="text-gray-500 mt-2">Always available for assistance</p>
            </div>

        </div>

    </div>
</section>

<!-- CTA Section -->
<section class="bg-blue-600 text-white py-24 text-center">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold">
            Ready to Start Your Project?
        </h2>

        <p class="mt-4 text-lg">
            Let’s build something powerful for your business.
        </p>

        <a href="/contact"
           class="inline-block mt-8 bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold">
            Get Free Consultation
        </a>

    </div>
</section>

@endsection