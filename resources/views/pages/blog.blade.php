@extends('layouts.app')

@section('content')

<section class="py-32">

<div class="container mx-auto px-6">

<h1 class="text-5xl font-bold mb-10">
Latest Insights
</h1>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

@foreach($blogs as $blog)

<div class="bg-white rounded-3xl shadow-lg overflow-hidden">

<img src="{{ asset('storage/'.$blog->image) }}"
     class="w-full h-60 object-cover">

<div class="p-6">

<h3 class="text-2xl font-bold">
{{ $blog->title }}
</h3>

<a href="/blog/{{ $blog->slug }}"
class="text-blue-600 mt-4 inline-block">
Read More →
</a>

</div>

</div>

@endforeach

</div>

</div>

</section>

@endsection