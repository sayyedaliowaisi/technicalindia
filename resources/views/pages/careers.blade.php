@extends('layouts.app')

@section('title', 'Careers - Technical India')

@section('content')

<!-- HERO SECTION -->
<section class="bg-slate-950 text-white py-28 text-center">
    <div class="container mx-auto px-6">

        <h1 class="text-5xl md:text-6xl font-bold">
            Build Your Career With Us
        </h1>

        <p class="mt-6 text-gray-300 max-w-2xl mx-auto text-lg">
            Join our team of developers, designers and innovators.
            Work on real-world projects and grow your skills in a professional environment.
        </p>

    </div>
</section>

<!-- WHY JOIN US -->
<section class="py-24 bg-white text-center">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold">Why Work With Us</h2>

        <div class="grid md:grid-cols-4 gap-8 mt-12">

            <div>
                <div class="text-5xl">🚀</div>
                <h3 class="text-xl font-bold mt-4">Growth Opportunities</h3>
                <p class="text-gray-500 mt-2">Learn and grow with real projects</p>
            </div>

            <div>
                <div class="text-5xl">👨‍💻</div>
                <h3 class="text-xl font-bold mt-4">Expert Team</h3>
                <p class="text-gray-500 mt-2">Work with skilled professionals</p>
            </div>

            <div>
                <div class="text-5xl">⚡</div>
                <h3 class="text-xl font-bold mt-4">Fast Learning</h3>
                <p class="text-gray-500 mt-2">Hands-on practical experience</p>
            </div>

            <div>
                <div class="text-5xl">🌍</div>
                <h3 class="text-xl font-bold mt-4">Real Projects</h3>
                <p class="text-gray-500 mt-2">Work on live client projects</p>
            </div>

        </div>

    </div>
</section>

<!-- JOB OPENINGS -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-6">

        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold">Current Openings</h2>
            <p class="text-gray-500 mt-3">Apply for your dream role today</p>
        </div>

        <div class="grid md:grid-cols-2 gap-10">

            @forelse($jobs as $job)

                <div class="bg-white p-8 rounded-3xl shadow-lg hover:-translate-y-2 transition">

                    <h3 class="text-2xl font-bold">{{ $job->title }}</h3>

                    <p class="text-gray-500 mt-2">
                        {{ $job->location }} • {{ $job->type }}
                    </p>

                    <p class="text-gray-600 mt-4">
                        {{ Str::limit($job->description, 120) }}
                    </p>

                    <div class="mt-6 flex gap-3">
                        <a href="/careers/{{ $job->slug }}"
                           class="bg-gray-900 text-white px-6 py-3 rounded-lg">
                            View Details
                        </a>

                        <a href="/careers/{{ $job->slug }}"
   class="bg-blue-600 text-white px-6 py-3 rounded-lg">
    Apply Now
</a>
                    </div>

                </div>

            @empty
                <p class="text-center col-span-2 text-gray-500">
                    No job openings available right now.
                </p>
            @endforelse

        </div>

    </div>
</section>

<!-- Resume Submission Form -->

<section class="py-24 bg-white">

<div class="container mx-auto px-6 max-w-3xl">

    <h2 class="text-4xl font-bold text-center mb-10">
        Submit Your Resume
    </h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('career.apply') }}"
          enctype="multipart/form-data"
          class="space-y-5">

        @csrf

        <input type="text"
               name="name"
               placeholder="Full Name"
               class="w-full border p-4 rounded-lg">

        <input type="email"
               name="email"
               placeholder="Email Address"
               class="w-full border p-4 rounded-lg">

        <input type="text"
               name="phone"
               placeholder="Phone Number"
               class="w-full border p-4 rounded-lg">

        <select name="job_title"
                class="w-full border p-4 rounded-lg">

            <option>Laravel Developer</option>
            <option>SEO Executive</option>
            <option>Digital Marketing Executive</option>
            <option>UI/UX Designer</option>

        </select>

        <input type="file"
               name="resume"
               class="w-full border p-4 rounded-lg">

        <button type="submit"
                class="bg-blue-600 text-white px-8 py-4 rounded-xl">
            Apply Now
        </button>

    </form>

</div>

</section>


<!-- CTA SECTION -->
<section class="bg-blue-600 text-white py-24 text-center">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold">
            Don’t See a Role That Fits?
        </h2>

        <p class="mt-4 text-lg">
            Send us your resume and we’ll contact you when a suitable position opens.
        </p>

        <a href="/contact"
           class="inline-block mt-8 bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold">
            Send Resume
        </a>

    </div>
</section>

@endsection