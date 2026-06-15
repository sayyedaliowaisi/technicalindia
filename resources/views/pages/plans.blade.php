@extends('layouts.app')

@section('title', 'Our Plans - Technical India')

@section('content')

<section class="bg-slate-950 text-white py-32 pt-40">

    <div class="container mx-auto px-6 text-center">

        <h1 class="text-6xl font-bold">
            Flexible Plans For Every Business
        </h1>

        <p class="mt-6 text-xl text-gray-300">
            Choose the perfect package for your growth journey.
        </p>

    </div>

</section>

<section class="py-24 bg-gray-50">

<div class="container mx-auto px-6">

<div class="grid lg:grid-cols-3 gap-10">

    <!-- Starter -->

    <div class="bg-white rounded-3xl p-10 shadow-xl">

        <h3 class="text-3xl font-bold">
            Starter
        </h3>

        <div class="text-5xl font-bold mt-6">
            ₹9,999
        </div>

        <ul class="mt-8 space-y-4 text-gray-600">
            <li>✔ Business Website</li>
            <li>✔ Mobile Responsive</li>
            <li>✔ Basic SEO</li>
            <li>✔ Contact Form</li>
            <li>✔ 1 Month Support</li>
        </ul>

        <a href="/contact"
           class="block mt-8 bg-blue-600 text-white text-center py-4 rounded-xl">
            Get Started
        </a>

    </div>

    <!-- Popular -->

    <div class="bg-blue-600 text-white rounded-3xl p-10 shadow-2xl scale-105">

        <div class="bg-white text-blue-600 inline-block px-4 py-2 rounded-full text-sm font-bold">
            MOST POPULAR
        </div>

        <h3 class="text-3xl font-bold mt-4">
            Business
        </h3>

        <div class="text-5xl font-bold mt-6">
            ₹24,999
        </div>

        <ul class="mt-8 space-y-4">
            <li>✔ Premium Website</li>
            <li>✔ SEO Optimization</li>
            <li>✔ WhatsApp Integration</li>
            <li>✔ Blog Setup</li>
            <li>✔ 3 Months Support</li>
        </ul>

        <a href="/contact"
           class="block mt-8 bg-white text-blue-600 text-center py-4 rounded-xl font-bold">
            Choose Plan
        </a>

    </div>

    <!-- Enterprise -->

    <div class="bg-white rounded-3xl p-10 shadow-xl">

        <h3 class="text-3xl font-bold">
            Enterprise
        </h3>

        <div class="text-5xl font-bold mt-6">
            Custom
        </div>

        <ul class="mt-8 space-y-4 text-gray-600">
            <li>✔ Custom Web Portal</li>
            <li>✔ Mobile Application</li>
            <li>✔ AI Integration</li>
            <li>✔ Dedicated Team</li>
            <li>✔ Priority Support</li>
        </ul>

        <a href="/contact"
           class="block mt-8 bg-blue-600 text-white text-center py-4 rounded-xl">
            Contact Sales
        </a>

    </div>

</div>

</div>

</section>

@endsection