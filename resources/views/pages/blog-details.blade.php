@extends('layouts.app')

@section('content')

<section class="py-32">

<div class="container mx-auto px-6 max-w-4xl">

<h1 class="text-5xl font-bold mb-8">
{{ $blog->title }}
</h1>

<img src="{{ asset('storage/'.$blog->image) }}"
     class="rounded-3xl mb-8">

<div class="prose max-w-none">

{!! $blog->content !!}

</div>

</div>

</section>

@endsection