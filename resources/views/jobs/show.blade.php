@extends('layouts.app')

@section('title', $offre->titre . ' — CareerHub')

@section('content')

{{-- ── Hero Banner ── --}}
<section class="bg-gray-100 py-12 text-center border-b border-gray-200">
    <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 uppercase tracking-widest relative inline-block">
        Job Details
        <span class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-12 h-1 bg-primary rounded-full"></span>
    </h1>
    <p class="text-gray-500 text-sm mt-8">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
        <span class="mx-2">›</span>
        <a href="{{ route('jobs.index') }}" class="hover:text-primary transition-colors">Jobs</a>
        <span class="mx-2">›</span>
        <span class="text-gray-400">{{ Str::limit($offre->titre, 40) }}</span>
    </p>
</section>

{{-- ── Main Content ── --}}
<section class="py-12 bg-transparent min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- ── LEFT: Job Content ── --}}
            <div class="flex-1 min-w-0 space-y-8 bg-gray-100 rounded-3xl p-8 border border-gray-100 shadow-sm">

                {{-- Header Inside Card --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-8 border-b border-gray-200">
                    <div class="flex items-center gap-5">
                        {{-- Company logo --}}
                        <div class="flex-shrink-0">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-white
                                        flex items-center justify-center border border-gray-200">
                                @if($offre->recruteur?->recruteur?->logo_path)
                                    <img src="{{ asset('storage/' . $offre->recruteur->recruteur->logo_path) }}"
                                         alt="{{ $offre->recruteur->recruteur->raison_sociale }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-building text-primary text-3xl"></i>
                                @endif
                            </div>
                        </div>

                        {{-- Info --}}
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-1">
                                {{ $offre->titre }}
                            </h1>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500">
                                <span class="text-primary font-bold">{{ $offre->recruteur?->recruteur?->raison_sociale ?? 'Company' }}</span>
                                <span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt"></i> {{ $offre->localisation ?? $offre->lieu }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Salary & Type --}}
                    <div class="text-right">
                        <div class="text-xl font-bold text-gray-900 mb-1">{{ $offre->salaire_formate }}</div>
                        <span class="inline-flex items-center px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-xs font-bold uppercase tracking-widest border border-blue-100">
                            {{ $offre->type_contrat }}
                        </span>
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Job Description</h2>
                    <div class="prose prose-sm max-w-none text-gray-600 text-sm leading-relaxed">
                        {!! nl2br(e($offre->description)) !!}
                    </div>
                </div>

                {{-- Requirements / Responsibilities --}}
                @if($offre->exigences)
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Responsibilities</h2>
                        <ul class="space-y-3">
                            @foreach(explode("\n", $offre->exigences) as $line)
                                @if(trim($line))
                                    <li class="flex gap-3 text-sm text-gray-600">
                                        <i class="fas fa-circle text-primary text-[6px] mt-2.5 flex-shrink-0"></i>
                                        <span>{{ trim($line) }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Education + Experience --}}
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Education + Experience</h2>
                    <ul class="space-y-3">
                        <li class="flex gap-3 text-sm text-gray-600">
                            <i class="fas fa-circle text-primary text-[6px] mt-2.5 flex-shrink-0"></i>
                            <span>Degree: <span class="font-semibold">{{ $offre->niveau_etude ?? 'Not specified' }}</span></span>
                        </li>
                        <li class="flex gap-3 text-sm text-gray-600">
                            <i class="fas fa-circle text-primary text-[6px] mt-2.5 flex-shrink-0"></i>
                            <span>Experience: <span class="font-semibold">{{ $offre->experience_requise ?? 'Not specified' }}</span></span>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- ── RIGHT: Sidebar ── --}}
            <aside class="w-full lg:w-80 flex-shrink-0 space-y-6">

                {{-- Action Buttons --}}
                <div class="bg-gray-100 rounded-3xl border border-gray-100 p-2 shadow-sm">
    <div class="flex flex-col gap-2 items-center">

        @auth
            @if(auth()->user()->isCandidat())
                @if($dejaPostule)
                    <div class="w-fit mx-auto bg-primary border border-primary-200 text-primary-700
                                py-3 rounded-xl font-bold text-sm flex items-center
                                justify-center gap-2 px-6">
                        <i class="fas fa-check-circle"></i> Already Applied
                    </div>
                @else
                    <a href="{{ route('candidatures.create', $offre) }}"
                       class="w-fit mx-auto bg-gray-800 text-white py-2 rounded-xl font-bold text-sm
                              hover:bg-black transition-all flex items-center
                              justify-center gap-2 px-6">
                        Apply Now
                    </a>
                @endif
            @endif
        @else
            <a href="{{ route('login') }}"
               class="w-fit mx-auto bg-gray-900 text-white py-2 rounded-xl font-bold text-sm
                      hover:bg-black transition-all flex items-center
                      justify-center gap-2 px-6">
                Apply Now
            </a>
        @endauth

    </div>
</div>

                {{-- Job Overview --}}
                <div class="bg-gray-100 rounded-3xl border border-gray-100 p-8 shadow-sm relative overflow-hidden">
                    <div class="absolute top-8 left-8 w-1 h-6 bg-primary rounded-full"></div>
                    <h3 class="text-base font-bold text-gray-900 mb-8 ml-4">Job Overview</h3>
                    
                    <div class="space-y-5">
                        @foreach([
                            ['label' => 'Published on:', 'value' => $offre->created_at->format('M d, Y')],
                            ['label' => 'Vacancy:', 'value' => '02'],
                            ['label' => 'Employment Status:', 'value' => $offre->type_contrat],
                            ['label' => 'Experience:', 'value' => $offre->experience_requise ?? 'N/A'],
                            ['label' => 'Job Location:', 'value' => $offre->localisation ?? $offre->lieu],
                            ['label' => 'Salary:', 'value' => $offre->salaire_formate],
                            ['label' => 'Gender:', 'value' => 'Any'],
                            ['label' => 'Application Deadline:', 'value' => $offre->date_expiration?->format('M d, Y') ?? 'N/A'],
                        ] as $item)
                            <div class="flex justify-between items-start gap-2">
                                <span class="text-sm font-bold text-gray-900 whitespace-nowrap">{{ $item['label'] }}</span>
                                <span class="text-sm text-gray-500 text-right">{{ $item['value'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Map / Location --}}
                @if($offre->localisation)
                    <div class="bg-gray-100 rounded-3xl border border-gray-100 p-8 shadow-sm relative overflow-hidden">
                        <div class="absolute top-8 left-8 w-1 h-6 bg-primary rounded-full"></div>
                        <h3 class="text-base font-bold text-gray-900 mb-8 ml-4">Job Location</h3>
                        
                        <div class="h-48 rounded-2xl overflow-hidden relative border border-gray-200">
                            <iframe 
                                class="w-full h-full grayscale opacity-80"
                                frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                                src="https://maps.google.com/maps?q={{ urlencode($offre->localisation) }}&t=&z=13&ie=UTF8&iwloc=&output=embed">
                            </iframe>
                            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-white px-4 py-2 rounded-xl shadow-xl border border-gray-100 flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <span class="text-xs font-bold text-gray-900">{{ $offre->localisation }}</span>
                            </div>
                        </div>
                    </div>
                @endif

            </aside>
        </div>
    </div>
</section>

@endsection
