@extends('layouts.app')

@section('title','Leads Dashboard')

@section('content')

<div class="container mx-auto px-6 py-32">

    <h1 class="text-4xl font-bold mb-10">
        Leads Dashboard
    </h1>

    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-blue-600 text-white">

                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">Service</th>
                    <th class="p-4">Date</th>
                </tr>

            </thead>

            <tbody>

            @foreach($leads as $lead)

            <tr class="border-b">

                <td class="p-4">{{ $lead->name }}</td>
                <td class="p-4">{{ $lead->email }}</td>
                <td class="p-4">{{ $lead->phone }}</td>
                <td class="p-4">{{ $lead->service }}</td>
                <td class="p-4">{{ $lead->created_at->format('d M Y') }}</td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection