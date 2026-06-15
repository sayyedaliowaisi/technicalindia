 @extends('layouts.app')

@section('title', 'Technical India')

@section('content')

<!-- Hero Section -->

<section class="relative bg-slate-950 text-white min-h-screen flex items-center overflow-hidden pt-24">

    <div class="absolute inset-0 bg-grid-white/10"></div>

    <div class="absolute inset-0 opacity-20">
         <div class="absolute top-20 left-20 w-72 h-72 bg-blue-500 rounded-full blur-3xl"></div>
         <div class="absolute bottom-20 right-20 w-96 h-96 bg-indigo-500 rounded-full blur-3xl"></div>
</div>
    <div class="container mx-auto px-6 text-center relative z-10">

        <span class="bg-blue-600 px-4 py-2 rounded-full text-sm">
            India's Leading Digital Transformation Company
        </span>

        <h1 class="text-5xl md:text-7xl font-extrabold mt-6 leading-tight animate-pulse">
    Digital Innovation
    <br>
    For Modern Businesses
</h1>

        <p class="mt-6 text-lg md:text-xl max-w-3xl mx-auto text-gray-300">
            Enterprise-grade Web Development, Mobile Apps,
            Digital Marketing, Branding and AI Solutions.
        </p>

        <div class="mt-10 flex justify-center gap-4">
            <a href="/contact"
                class="bg-blue-600 px-8 py-4 rounded-lg">
                Get Started
            </a>

            <a href="/services"
                class="border border-white px-8 py-4 rounded-lg">
                Explore Services
            </a>
        </div>

    </div>
</section>


<section class="bg-white py-10">
    <div class="container mx-auto px-6">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">

            <div>
                <h3 class="text-3xl font-bold text-blue-600">98%</h3>
                <p>Client Satisfaction</p>
            </div>

            <div>
                <h3 class="text-3xl font-bold text-blue-600">24/7</h3>
                <p>Support</p>
            </div>

            <div>
                <h3 class="text-3xl font-bold text-blue-600">100+</h3>
                <p>Brands Served</p>
            </div>

            <div>
                <h3 class="text-3xl font-bold text-blue-600">15+</h3>
                <p>Countries Reached</p>
            </div>

        </div>

    </div>
</section>

<!-- Stats Section -->

<section class="py-20 bg-white">
<div class="container mx-auto">

<div class="grid md:grid-cols-4 gap-8 text-center">

<div>
<h3 class="text-5xl font-bold text-blue-600">
    <span class="counter" data-target="500">0</span>+
</h3>
<p>Projects Delivered</p>
</div>

<div>
<h3 class="text-5xl font-bold text-blue-600">
    <span class="counter" data-target="200">0</span>+
</h3>
<p>Happy Clients</p>
</div>

<div>
<h3 class="text-5xl font-bold text-blue-600">
    <span class="counter" data-target="50">0</span>+
</h3>
<p>Experts Team</p>
</div>

<div>
<h3 class="text-5xl font-bold text-blue-600">
    <span class="counter" data-target="10">0</span>+
</h3>
<p>Years Experience</p>
</div>

</div>

</div>
</section>

<!-- Services Section -->

<section class="py-24 bg-gray-50">

<div class="container mx-auto px-6">

    <div class="text-center mb-16">
        <span class="text-blue-600 font-semibold uppercase tracking-wider">
            Our Services
        </span>

        <h2 class="text-5xl font-bold mt-4">
            Solutions That Drive Growth
        </h2>

        <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
            We help businesses grow through innovative technology,
            strategic marketing, and digital transformation.
        </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10" data-aos="fade-up">

        <!-- Card 1 -->
        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-3 hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">💻</div>
            <h3 class="text-2xl font-bold mb-4">Web Development</h3>
            <p class="text-gray-600">
                Custom business websites, portals and enterprise solutions.
            </p>
        </div>

        <!-- Card 2 -->
        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-3 hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">📱</div>
            <h3 class="text-2xl font-bold mb-4">App Development</h3>
            <p class="text-gray-600">
                Android, iOS and cross-platform mobile applications.
            </p>
        </div>

        <!-- Card 3 -->
        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-3 hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">📈</div>
            <h3 class="text-2xl font-bold mb-4">Digital Marketing</h3>
            <p class="text-gray-600">
                Performance marketing campaigns that generate quality leads.
            </p>
        </div>

        <!-- Card 4 -->
        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-3 hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">🔍</div>
            <h3 class="text-2xl font-bold mb-4">SEO Services</h3>
            <p class="text-gray-600">
                Improve rankings and increase organic website traffic.
            </p>
        </div>

        <!-- Card 5 -->
        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-3 hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">🎨</div>
            <h3 class="text-2xl font-bold mb-4">UI / UX Design</h3>
            <p class="text-gray-600">
                Beautiful user experiences designed for conversions.
            </p>
        </div>

        <!-- Card 6 -->
        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-3 hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">🤖</div>
            <h3 class="text-2xl font-bold mb-4">AI Solutions</h3>
            <p class="text-gray-600">
                AI-powered automation and intelligent business solutions.
            </p>
        </div>

    </div>

</div>

</section>

<!-- Why Choose Us -->

<section class="py-24 bg-white">

<div class="container mx-auto px-6">

    <div class="text-center mb-16">

        <span class="text-blue-600 font-semibold uppercase tracking-wider">
            Why Choose Us
        </span>

        <h2 class="text-5xl font-bold mt-4">
            Why Businesses Trust Technical India
        </h2>

        <p class="text-gray-500 mt-4 max-w-3xl mx-auto">
            We combine technology, creativity and strategy to help brands
            grow faster in the digital world.
        </p>

    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8" data-aos="zoom-in">

        <div class="bg-white border rounded-3xl p-8 shadow-lg hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">👨‍💻</div>
            <h3 class="text-2xl font-bold mb-3">Expert Team</h3>
            <p class="text-gray-600">
                Experienced developers, designers and marketers.
            </p>
        </div>

        <div class="bg-white border rounded-3xl p-8 shadow-lg hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">⚡</div>
            <h3 class="text-2xl font-bold mb-3">Fast Delivery</h3>
            <p class="text-gray-600">
                Agile workflow for rapid project execution.
            </p>
        </div>

        <div class="bg-white border rounded-3xl p-8 shadow-lg hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">🛡️</div>
            <h3 class="text-2xl font-bold mb-3">Secure Solutions</h3>
            <p class="text-gray-600">
                Enterprise-grade security and reliability.
            </p>
        </div>

        <div class="bg-white border rounded-3xl p-8 shadow-lg hover:shadow-2xl transition duration-500">
            <div class="text-5xl mb-4">📞</div>
            <h3 class="text-2xl font-bold mb-3">24/7 Support</h3>
            <p class="text-gray-600">
                Dedicated support even after deployment.
            </p>
        </div>

    </div>

</div>

</section>

<!-- Trusted By Growing Businesses -->

<section class="py-20 bg-gray-100 overflow-hidden" data-aos="fade-right">

<div class="container mx-auto px-6">

    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold">
            Trusted By Growing Businesses
        </h2>
    </div>

    <div class="flex gap-8 animate-pulse justify-center flex-wrap">

        <div class="bg-white px-10 py-6 rounded-xl shadow">
            Google
        </div>

        <div class="bg-white px-10 py-6 rounded-xl shadow">
            Amazon
        </div>

        <div class="bg-white px-10 py-6 rounded-xl shadow">
            Microsoft
        </div>

        <div class="bg-white px-10 py-6 rounded-xl shadow">
            Startup India
        </div>

        <div class="bg-white px-10 py-6 rounded-xl shadow">
            Tech Partner
        </div>

    </div>

</div>

</section>

<!-- Latest Projects -->

<section class="py-24 bg-gray-50">

<div class="container mx-auto px-6">

    <div class="text-center mb-16">
        <span class="text-blue-600 font-semibold uppercase">
            Latest Projects
        </span>

        <h2 class="text-5xl font-bold mt-4">
            Our Recent Work
        </h2>
    </div>

    <div class="grid md:grid-cols-3 gap-8">

        <div class="bg-white rounded-3xl overflow-hidden shadow-lg">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=900"
                 class="w-full h-60 object-cover">

            <div class="p-6">
                <h3 class="text-2xl font-bold">
                    E-Commerce Platform
                </h3>

                <p class="text-gray-600 mt-3">
                    Custom online shopping solution with payment gateway.
                </p>
            </div>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-lg">
            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=900"
                 class="w-full h-60 object-cover">

            <div class="p-6">
                <h3 class="text-2xl font-bold">
                    Mobile Application
                </h3>

                <p class="text-gray-600 mt-3">
                    Android & iOS application for modern businesses.
                </p>
            </div>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-lg">
            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=900"
                 class="w-full h-60 object-cover">

            <div class="p-6">
                <h3 class="text-2xl font-bold">
                    Digital Marketing Campaign
                </h3>

                <p class="text-gray-600 mt-3">
                    Lead generation and SEO growth strategy.
                </p>
            </div>
        </div>

    </div>

</div>

</section>



<!-- Our Process -->

<section class="py-24 bg-white" data-aos="fade-left">

<div class="container mx-auto px-6">

    <div class="text-center mb-16">
        <span class="text-blue-600 font-semibold uppercase tracking-wider">
            Our Process
        </span>

        <h2 class="text-5xl font-bold mt-4">
            How We Deliver Success
        </h2>

        <p class="text-gray-500 mt-4 max-w-3xl mx-auto">
            A proven workflow that ensures quality, transparency and results.
        </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

        <div class="text-center">
            <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto text-3xl font-bold">
                1
            </div>

            <h3 class="text-2xl font-bold mt-6">
                Discovery
            </h3>

            <p class="text-gray-600 mt-3">
                Understanding business goals and project requirements.
            </p>
        </div>

        <div class="text-center">
            <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto text-3xl font-bold">
                2
            </div>

            <h3 class="text-2xl font-bold mt-6">
                Strategy
            </h3>

            <p class="text-gray-600 mt-3">
                Creating a roadmap for execution and growth.
            </p>
        </div>

        <div class="text-center">
            <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto text-3xl font-bold">
                3
            </div>

            <h3 class="text-2xl font-bold mt-6">
                Development
            </h3>

            <p class="text-gray-600 mt-3">
                Designing and building high-quality digital solutions.
            </p>
        </div>

        <div class="text-center">
            <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto text-3xl font-bold">
                4
            </div>

            <h3 class="text-2xl font-bold mt-6">
                Launch & Support
            </h3>

            <p class="text-gray-600 mt-3">
                Deployment, optimization and continuous support.
            </p>
        </div>

    </div>

</div>

</section>

<!-- Testimonials Section -->

<section class="py-24 bg-gray-50" data-aos="fade-up">

<div class="container mx-auto px-6">

    <div class="text-center mb-16">

        <span class="text-blue-600 font-semibold uppercase tracking-wider">
            Testimonials
        </span>

        <h2 class="text-5xl font-bold mt-4">
            What Our Clients Say
        </h2>

    </div>

    <div class="grid md:grid-cols-3 gap-8">

        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg">
            <p class="text-gray-600">
                "Technical India delivered our website on time with outstanding quality."
            </p>

            <h4 class="font-bold mt-6">
                Rahul Sharma
            </h4>

            <span class="text-gray-500">
                Business Owner
            </span>
        </div>

        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg">
            <p class="text-gray-600">
                "Their digital marketing strategy helped us generate more qualified leads."
            </p>

            <h4 class="font-bold mt-6">
                Priya Verma
            </h4>

            <span class="text-gray-500">
                Marketing Head
            </span>
        </div>

        <div class="hover-lift bg-white p-8 rounded-3xl shadow-lg">
            <p class="text-gray-600">
                "Professional team with excellent communication and support."
            </p>

            <h4 class="font-bold mt-6">
                Amit Singh
            </h4>

            <span class="text-gray-500">
                Startup Founder
            </span>
        </div>

    </div>

</div>

</section>



<!-- CTA Section -->

<section class="bg-primary text-white py-24" data-aos="zoom-in">


<div class="container-custom text-center">

    <h2 class="text-5xl font-bold">
        Ready To Grow Your Business?
    </h2>

    <p class="mt-6 text-xl max-w-2xl mx-auto">
        Let's build your next website, mobile app or marketing campaign.
    </p>

    <a href="/contact"
       class="inline-block mt-8 bg-white text-primary px-8 py-4 rounded-xl font-semibold">
        Get Free Consultation
    </a>

</div>


</section>


@endsection