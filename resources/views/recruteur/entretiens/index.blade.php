@extends('layouts.app')

@section('title', 'Entretiens — Coming Soon')

@section('content')
<div class="flex min-h-screen bg-gray-50">
    @include('recruteur.partials.sidebar')
    <main class="flex-1 p-8">
        <div class="bg-white p-12 rounded-2xl shadow-sm border border-gray-100 text-center">
            <i class="fas fa-calendar-check text-primary text-5xl mb-6"></i>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Interviews</h1>
            <p class="text-gray-500">Schedule and manage candidate interviews here.</p>
            <a href="{{ route('recruteur.dashboard') }}" class="inline-block mt-6 bg-primary text-white px-6 py-2 rounded-lg">Back to Dashboard</a>
        </div>
    </main>
</div>
@endsection
