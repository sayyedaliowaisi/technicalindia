@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<section class="bg-slate-950 text-white py-32">
    <div class="container mx-auto px-6 text-center">

        <h1 class="text-6xl font-bold">
            About Technical India
        </h1>

        <p class="mt-6 text-xl text-gray-300 max-w-3xl mx-auto">
            We help businesses grow through technology,
            innovation and digital transformation.
        </p>

    </div>
</section>

<section class="py-24 bg-white">

<div class="container mx-auto px-6">

    <div class="grid md:grid-cols-2 gap-12 items-center">

        <div>
            <h2 class="text-5xl font-bold mb-6">
                Our Story
            </h2>

            <p class="text-gray-600 leading-8">
                Technical India provides Web Development,
                Mobile App Development, Digital Marketing,
                SEO and Business Growth Solutions.
            </p>
        </div>

        <div>
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1200"
                 class="rounded-3xl shadow-xl">
        </div>

    </div>

</div>

</section>

@endsection