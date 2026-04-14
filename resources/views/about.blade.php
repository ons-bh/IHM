@extends('layouts.app')

@section('title', 'About Us — Job Portal')

@section('content')

{{-- ── Hero Banner ── --}}
<section class="bg-gray-900 py-16 text-center">
    <h1 class="text-3xl md:text-5xl font-bold text-white">About Us</h1>
</section>

{{-- ── Main Section ── --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <div class="lg:w-1/2">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Connecting Talent with Opportunity</h2>
                <p class="text-gray-600 leading-relaxed mb-6">
                Our platform connects talented candidates with forward-thinking companies through a simple, transparent, and efficient recruitment experience. We aim to make job searching and hiring easier by bringing opportunities from multiple fields—such as IT, Electrical, and Mechanical engineering—into one place. Candidates can showcase their skills, apply to relevant positions, and track their applications, while recruiters can publish offers, review profiles, and manage interviews seamlessly. Our mission is to bridge the gap between talent and opportunity, helping people grow their careers and organizations build strong, skilled teams.                </p>
              
            </div>
            <div class="lg:w-1/2">
                <div class="rounded-2xl overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Team working" class="w-full h-auto">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── How it works ── --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">How it works</h2>
        <p class="text-gray-500 mb-12 max-w-2xl mx-auto">Empowering careers by connecting the right talent with the right opportunities.</p>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @foreach([
                ['icon' => 'fas fa-user-plus', 'title' => 'Create Account', 'desc' => 'Nunc sed nisi purus. Morbi nec urna vel'],
                ['icon' => 'fas fa-file-upload', 'title' => 'Upload Resume', 'desc' => 'Felis eu ultricies a velit metus. Commodo fringilla'],
                ['icon' => 'fas fa-search', 'title' => 'Find Jobs', 'desc' => 'Commodo fringilla elementum risus sit amet vehicula'],
                ['icon' => 'fas fa-check-circle', 'title' => 'Apply Job', 'desc' => 'Maecenas feugiat odio purus, sit amet'],
            ] as $step)
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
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

{{-- ── Good Life ── --}}
<section class="py-20 bg-gray-900 text-white overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="mb-10">
            <button class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto text-xl hover:scale-110 transition-transform">
                <i class="fas fa-play ml-1"></i>
            </button>
        </div>
        <h2 class="text-3xl md:text-4xl font-bold mb-12">Good Life Begins With<br>A Good Company</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            @foreach([
                ['num' => '01', 'title' => 'Elite gravida lorem amet porta risus vitae at', 'desc' => 'Learn more'],
                ['num' => '02', 'title' => 'Volutpat dui lacus mattis urna plates...', 'desc' => 'Learn more'],
                ['num' => '03', 'title' => 'Elementum faucibus metus gravida lacus lorem', 'desc' => 'Learn more'],
            ] as $item)
                <div class="flex gap-4 p-6 bg-white/5 rounded-2xl backdrop-blur-sm border border-white/10">
                    <span class="text-primary font-bold text-lg">{{ $item['num'] }}</span>
                    <div>
                        <h4 class="font-semibold mb-2">{{ $item['title'] }}</h4>
                        <a href="#" class="text-sm text-primary hover:underline">{{ $item['desc'] }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── FAQ ── --}}
<section class="py-20 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-4 text-center">Frequently Asked Questions</h2>
        <p class="text-gray-500 mb-12 text-center">At eu lobortis pretium tincidunt amet lacus ut aenean aliquet...</p>

        <div class="space-y-4">
            @foreach([
                ['q' => 'Can I upload a CV?', 'a' => 'Nunc sed nisi purus. Morbi nec urna vel nisi purus. Morbi nec urna vel nisi purus. Morbi nec urna vel nisi purus. Morbi nec urna vel.'],
                ['q' => 'How long will the recruitment process take?', 'a' => 'Morbi nec urna vel nisi purus. Morbi nec urna vel nisi purus.'],
            ] as $index => $faq)
                <div class="border border-gray-100 rounded-2xl overflow-hidden">
                    <button class="w-full px-6 py-4 flex items-center justify-between text-left font-semibold text-gray-900 hover:bg-gray-50 transition-colors">
                        <span>0{{ $index + 1 }}. {{ $faq['q'] }}</span>
                        <i class="fas fa-plus text-xs text-primary"></i>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
