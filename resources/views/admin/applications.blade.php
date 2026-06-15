@extends('layouts.app')

@section('title', 'Job Applications')

@section('content')

<div class="container mx-auto px-6 py-10">

    <h1 class="text-4xl font-bold mb-8">
        Job Applications
    </h1>

    <div class="overflow-x-auto">

        <table class="w-full border">

            <thead class="bg-blue-600 text-white">

                <tr>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">Job Title</th>
                    <th class="p-3">Resume</th>
                </tr>

            </thead>

            <tbody>

            @foreach($applications as $application)

                <tr class="border-b">

                    <td class="p-3">
                        {{ $application->name }}
                    </td>

                    <td class="p-3">
                        {{ $application->email }}
                    </td>

                    <td class="p-3">
                        {{ $application->phone }}
                    </td>

                    <td class="p-3">
                        {{ $application->job_title }}
                    </td>

                    <td class="p-3">
                        <a
                        href="{{ asset('storage/'.$application->resume) }}"
                        target="_blank"
                        class="text-blue-600">
                        View Resume
                        </a>
                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection