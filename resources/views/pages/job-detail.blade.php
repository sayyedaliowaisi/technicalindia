@extends('layouts.app')

@section('title', $job->title)

@section('content')

<section class="py-24 bg-white">
    <div class="container mx-auto px-6 max-w-3xl">

        <h1 class="text-4xl font-bold">{{ $job->title }}</h1>

        <p class="text-gray-500 mt-2">
            {{ $job->location }} • {{ $job->type }}
        </p>

        <div class="mt-10 text-gray-700 leading-relaxed">
            {!! nl2br(e($job->description)) !!}
        </div>

        @if($job->requirements)
            <h2 class="text-2xl font-bold mt-10">Requirements</h2>
            <p class="text-gray-700 mt-4">
                {!! nl2br(e($job->requirements)) !!}
            </p>
        @endif

        <!-- Apply Form -->
        <div class="mt-12 border-t pt-10">

            <h2 class="text-3xl font-bold mb-6">
                Apply for this Position
            </h2>

            <form action="/apply-job" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="job_id" value="{{ $job->id }}">

                <input type="text"
                       name="name"
                       placeholder="Your Name"
                       class="w-full p-3 border rounded-lg mt-4"
                       required>

                <input type="email"
                       name="email"
                       placeholder="Email Address"
                       class="w-full p-3 border rounded-lg mt-4"
                       required>

                <input type="text"
                       name="phone"
                       placeholder="Phone Number"
                       class="w-full p-3 border rounded-lg mt-4">

                <textarea name="message"
                          placeholder="Tell us about yourself"
                          rows="5"
                          class="w-full p-3 border rounded-lg mt-4"></textarea>

                <input type="file"
                       name="resume"
                       class="w-full p-3 border rounded-lg mt-4"
                       required>

                <button type="submit"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg mt-6 hover:bg-blue-700">
                    Submit Application
                </button>
            </form>

        </div>

    </div>
</section>

@endsection