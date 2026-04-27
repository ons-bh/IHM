@extends('layouts.app')

@section('title', 'About Us — Job Portal')

@section('content')

{{-- ── Hero Banner ── --}}
<section class="bg-gray-100 py-16 text-center border-b border-gray-200">
    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 uppercase tracking-widest relative inline-block">
        About Us
        <span class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-12 h-1 bg-primary rounded-full"></span>
    </h1>
</section>

{{-- ── Main Section ── --}}
<section class="py-16 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <div class="lg:w-1/2">
                <div class="bg-gray-100 p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Connecting Talent with Opportunity</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                    Our platform connects talented candidates with forward-thinking companies through a simple, transparent, and efficient recruitment experience. We aim to make job searching and hiring easier by bringing opportunities from multiple fields—such as IT, Electrical, and Mechanical engineering—into one place. Candidates can showcase their skills, apply to relevant positions, and track their applications, while recruiters can publish offers, review profiles, and manage interviews seamlessly. Our mission is to bridge the gap between talent and opportunity, helping people grow their careers and organizations build strong, skilled teams.                </p>
                </div>
            </div>
            <div class="lg:w-1/2">
                <div class="rounded-2xl overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Team working" class="w-full h-auto">
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function playVideo() {
    const video = document.getElementById('demoVideo');
    video.play();
}
</script>
{{-- ── How it works ── --}}
<section class="py-16 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">How it works</h2>
        <p class="text-gray-500 mb-12 max-w-2xl mx-auto">Empowering careers by connecting the right talent with the right opportunities.</p>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @foreach([
                ['icon' => 'fas fa-user-plus', 'title' => 'Create Account', 'desc' => 'Sign up and create your professional profile to get started.'],
                ['icon' => 'fas fa-file-upload', 'title' => 'Upload Resume', 'desc' => 'Upload your latest resume to showcase your expertise.'],
                ['icon' => 'fas fa-search', 'title' => 'Find Jobs', 'desc' => 'Search and find the best job opportunities for you.'],
                ['icon' => 'fas fa-check-circle', 'title' => 'Apply Job', 'desc' => 'Apply to your dream jobs with just a single click.'],
            ] as $step)
                <div class="bg-gray-100 p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow border border-gray-100">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mx-auto mb-6 text-xl">
                        <i class="{{ $step['icon'] }}"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-3">{{ $step['title'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>





@endsection
