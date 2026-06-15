@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<section class="bg-slate-950 text-white py-32">

<div class="container mx-auto px-6 text-center">

    <h1 class="text-6xl font-bold">
        Contact Us
    </h1>

    <p class="mt-6 text-xl text-gray-300">
        Let's discuss your next project.
    </p>

</div>

</section>

<section class="py-24 bg-white">

<div class="container mx-auto px-6">

<div class="grid lg:grid-cols-2 gap-16">

    <!-- Contact Info -->

    <div>

        <h2 class="text-4xl font-bold mb-8">
            Get In Touch
        </h2>

        <div class="space-y-6">

            <div>
                <h3 class="font-bold text-xl">📞 Phone</h3>
                <p class="text-gray-600">+91 9540974067</p>
            </div>

            <div>
                <h3 class="font-bold text-xl">📧 Email</h3>
                <p class="text-gray-600">info@technicalindia.com</p>
            </div>

            <div>
                <h3 class="font-bold text-xl">📍 Address</h3>
                <p class="text-gray-600">
                    property no. B- 16/9 gali no.8, 5th pusta, main, pusta sarvice road, Gamri Extension, Delhi, 110053 India
                </p>
            </div>

        </div>

    </div>

    <!-- Form -->

    <div class="bg-gray-50 p-8 rounded-3xl shadow-lg">

    @if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
    {{ session('success') }}
</div>

@endif

        <form action="/contact-submit" method="POST">
    @csrf

    <input
        type="text"
        name="name"
        placeholder="Full Name"
        class="w-full p-4 border rounded-xl mb-4">

    <input
        type="email"
        name="email"
        placeholder="Email Address"
        class="w-full p-4 border rounded-xl mb-4">

    <input
        type="text"
        name="phone"
        placeholder="Phone Number"
        class="w-full p-4 border rounded-xl mb-4">

    <textarea
        name="message"
        rows="5"
        placeholder="Your Message"
        class="w-full p-4 border rounded-xl mb-4"></textarea>

    <button
        type="submit"
        class="bg-blue-600 text-white px-8 py-4 rounded-xl w-full">
        Send Message
    </button>

</form>

    </div>

</div>

</div>

</section>

@endsection