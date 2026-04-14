@extends('layouts.app')

@section('title', 'Post a Job — Job Portal')

@section('content')
<div class="flex min-h-screen bg-gray-50">
    @include('recruteur.partials.sidebar')
    <main class="flex-1 p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Post a New Job</h1>
            <p class="text-gray-500 text-sm mt-0.5">Reach thousands of candidates by posting your job offer.</p>
        </div>

        <div class="bg-white p-12 rounded-2xl shadow-sm border border-gray-100 text-center">
            <i class="fas fa-plus-circle text-primary text-5xl mb-6"></i>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Job Posting</h1>
            <p class="text-gray-500">The job posting form is under development.</p>
            <a href="{{ route('recruteur.dashboard') }}" class="inline-block mt-6 bg-primary text-white px-6 py-2 rounded-lg">Back to Dashboard</a>
        </div>
    </main>
</div>
@endsection
