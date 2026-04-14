@extends('layouts.app')

@section('title', $offre->titre . ' — Job Portal')

@section('content')

{{-- ── Hero Banner ── --}}
<section class="bg-gray-900 py-12 text-center">
    <h1 class="text-3xl md:text-4xl font-bold text-white">Job Details</h1>
    <p class="text-gray-400 text-sm mt-2">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
        <span class="mx-2">›</span>
        <a href="{{ route('jobs.index') }}" class="hover:text-primary transition-colors">Jobs</a>
        <span class="mx-2">›</span>
        <span class="text-gray-300">{{ Str::limit($offre->titre, 40) }}</span>
    </p>
</section>

{{-- ── Main Content ── --}}
<section class="py-10 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- ── LEFT: Job Content ── --}}
            <div class="flex-1 min-w-0 space-y-6">

                {{-- Header Card --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <div class="flex flex-col sm:flex-row gap-5">

                        {{-- Company logo --}}
                        <div class="flex-shrink-0">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-primary-light
                                        flex items-center justify-center border border-gray-100">
                                @if($offre->recruteur?->recruteur?->logo_path)
                                    <img src="{{ asset('storage/' . $offre->recruteur->recruteur->logo_path) }}"
                                         alt="{{ $offre->recruteur->recruteur->raison_sociale }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-building text-primary text-2xl"></i>
                                @endif
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-400 mb-1">{{ $offre->publiee_depuis }}</p>
                            <h1 class="text-xl md:text-2xl font-bold text-gray-900 mb-1">
                                {{ $offre->titre }}
                            </h1>
                            <p class="text-gray-500 text-sm mb-4">
                                {{ $offre->recruteur?->recruteur?->raison_sociale ?? $offre->recruteur?->name }}
                                @if($offre->recruteur?->recruteur?->ville)
                                    · {{ $offre->recruteur->recruteur->ville }}
                                @endif
                            </p>

                            {{-- Badges --}}
                            <div class="flex flex-wrap gap-2">
                                @if($offre->categorie)
                                    <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5
                                                 bg-blue-50 text-blue-600 rounded-full border border-blue-100">
                                        <i class="fas fa-tag text-[10px]"></i>
                                        {{ $offre->categorie->nom }}
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5
                                             bg-green-50 text-green-600 rounded-full border border-green-100">
                                    <i class="far fa-clock text-[10px]"></i>
                                    {{ $offre->type_contrat }}
                                </span>
                                @if($offre->localisation)
                                    <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5
                                                 bg-gray-100 text-gray-500 rounded-full">
                                        <i class="fas fa-map-marker-alt text-[10px]"></i>
                                        {{ $offre->localisation }}
                                    </span>
                                @endif
                                @if($offre->salaire_min || $offre->salaire_max)
                                    <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5
                                                 bg-yellow-50 text-yellow-600 rounded-full border border-yellow-100">
                                        <i class="fas fa-money-bill-wave text-[10px]"></i>
                                        {{ $offre->salaire_formate }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Bookmark --}}
                        <div class="flex-shrink-0 self-start">
                            <button class="w-10 h-10 rounded-xl border border-gray-200 flex items-center
                                           justify-center text-gray-400 hover:border-primary hover:text-primary
                                           transition-colors">
                                <i class="far fa-bookmark"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <h2 class="text-base font-bold text-gray-900 mb-4">Job Description</h2>
                    <div class="prose prose-sm max-w-none text-gray-600 text-sm leading-relaxed">
                        {!! nl2br(e($offre->description)) !!}
                    </div>
                </div>

                {{-- Requirements --}}
                @if($offre->exigences)
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h2 class="text-base font-bold text-gray-900 mb-4">Key Responsibilities & Requirements</h2>
                        <div class="space-y-2">
                            @foreach(explode("\n", $offre->exigences) as $line)
                                @if(trim($line))
                                    <div class="flex gap-3 text-sm text-gray-600">
                                        <i class="fas fa-check-circle text-primary flex-shrink-0 mt-0.5"></i>
                                        <span>{{ trim($line) }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tags --}}
                @if($offre->tags && count($offre->tags))
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h2 class="text-base font-bold text-gray-900 mb-4">Tags</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($offre->tags as $tag)
                                <a href="{{ route('jobs.index', ['tag' => $tag]) }}"
                                   class="text-xs px-4 py-2 rounded-full border border-gray-200
                                          text-gray-500 hover:border-primary hover:text-primary
                                          transition-colors">
                                    {{ $tag }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Share --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-gray-700">Share Job:</span>
                        @foreach([
                            ['icon' => 'fab fa-facebook', 'color' => 'text-blue-600', 'href' => '#'],
                            ['icon' => 'fab fa-twitter', 'color' => 'text-sky-400', 'href' => '#'],
                            ['icon' => 'fab fa-linkedin', 'color' => 'text-blue-700', 'href' => '#'],
                        ] as $s)
                            <a href="{{ $s['href'] }}"
                               class="w-9 h-9 rounded-xl border border-gray-200 flex items-center justify-center
                                      {{ $s['color'] }} hover:shadow-sm transition-all hover:scale-105">
                                <i class="{{ $s['icon'] }} text-sm"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- ── Related Jobs ── --}}
                @if($offresSimiliaires->count())
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-bold text-gray-900">Related Jobs</h2>
                            <a href="{{ route('jobs.index', ['categorie' => $offre->categorie_id]) }}"
                               class="text-sm text-primary hover:underline font-medium">
                                View all <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                        <div class="space-y-3">
                            @foreach($offresSimiliaires as $similar)
                                <div class="job-card bg-white border border-gray-100 rounded-xl p-5
                                            flex flex-col sm:flex-row sm:items-center gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-primary-light
                                                    flex items-center justify-center border border-gray-100">
                                            @if($similar->recruteur?->recruteur?->logo_path)
                                                <img src="{{ asset('storage/' . $similar->recruteur->recruteur->logo_path) }}"
                                                     alt="" class="w-full h-full object-cover">
                                            @else
                                                <i class="fas fa-building text-primary text-sm"></i>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs text-gray-400 mb-0.5">{{ $similar->publiee_depuis }}</p>
                                        <h3 class="font-semibold text-gray-900 text-sm leading-snug">{{ $similar->titre }}</h3>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            {{ $similar->recruteur?->recruteur?->raison_sociale ?? $similar->recruteur?->name }}
                                        </p>
                                        <div class="flex flex-wrap gap-1.5 mt-2">
                                            @if($similar->categorie)
                                                <span class="text-xs px-2.5 py-1 bg-blue-50 text-blue-600 rounded-full">
                                                    {{ $similar->categorie->nom }}
                                                </span>
                                            @endif
                                            <span class="text-xs px-2.5 py-1 bg-green-50 text-green-600 rounded-full">
                                                {{ $similar->type_contrat }}
                                            </span>
                                            @if($similar->salaire_min || $similar->salaire_max)
                                                <span class="text-xs px-2.5 py-1 bg-yellow-50 text-yellow-600 rounded-full">
                                                    {{ $similar->salaire_formate }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('jobs.show', $similar) }}"
                                       class="flex-shrink-0 bg-primary text-white text-xs font-semibold
                                              px-4 py-2 rounded-lg hover:bg-primary-dark transition-colors whitespace-nowrap">
                                        Job Details
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

            {{-- ── RIGHT: Sidebar ── --}}
            <aside class="w-full lg:w-80 flex-shrink-0 space-y-5">

                {{-- Apply Button --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    @auth
                        @if(auth()->user()->isCandidat())
                            @if($dejaPostule)
                                <div class="w-full bg-green-50 border border-green-200 text-green-700
                                            py-3 rounded-xl font-semibold text-sm flex items-center
                                            justify-center gap-2">
                                    <i class="fas fa-check-circle"></i> Already Applied
                                </div>
                            @else
                                <a href="{{ route('candidatures.create', $offre) }}"
                                   class="w-full bg-primary text-white py-3.5 rounded-xl font-bold text-sm
                                          hover:bg-primary-dark transition-colors flex items-center
                                          justify-center gap-2 block text-center">
                                    <i class="fas fa-paper-plane"></i> Apply Now
                                </a>
                            @endif
                        @elseif(auth()->user()->isRecruteur())
                            <p class="text-center text-sm text-gray-400">Recruiter accounts cannot apply.</p>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="w-full bg-primary text-white py-3.5 rounded-xl font-bold text-sm
                                  hover:bg-primary-dark transition-colors flex items-center
                                  justify-center gap-2 block text-center">
                            <i class="fas fa-sign-in-alt"></i> Login to Apply
                        </a>
                        <p class="text-center text-xs text-gray-400 mt-3">
                            No account?
                            <a href="{{ route('register') }}" class="text-primary hover:underline font-medium">
                                Register for free
                            </a>
                        </p>
                    @endauth
                </div>

                {{-- Job Overview --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-900 mb-5">Job Overview</h3>
                    <div class="space-y-4">
                        @foreach([
                            ['icon' => 'fas fa-calendar-alt', 'label' => 'Date Posted', 'value' => $offre->created_at->format('d M, Y')],
                            ['icon' => 'fas fa-file-alt', 'label' => 'Job Type', 'value' => $offre->type_contrat],
                            ['icon' => 'fas fa-tag', 'label' => 'Category', 'value' => $offre->categorie?->nom ?? 'N/A'],
                            ['icon' => 'fas fa-graduation-cap', 'label' => 'Degree', 'value' => $offre->niveau_etude ?? 'N/A'],
                            ['icon' => 'fas fa-briefcase', 'label' => 'Experience', 'value' => $offre->experience_requise ?? 'N/A'],
                            ['icon' => 'fas fa-clock', 'label' => 'Expiration', 'value' => $offre->date_expiration?->format('d M, Y') ?? 'N/A'],
                            ['icon' => 'fas fa-money-bill-wave', 'label' => 'Offered Salary', 'value' => $offre->salaire_formate],
                        ] as $item)
                            <div class="flex items-start gap-3.5">
                                <div class="w-9 h-9 bg-primary-light rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="{{ $item['icon'] }} text-primary text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">{{ $item['label'] }}</p>
                                    <p class="text-sm font-semibold text-gray-800 capitalize">
                                        {{ str_replace('_', ' ', $item['value']) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Map / Location --}}
                @if($offre->localisation)
                    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-900 mb-3">Location</h3>
                        <div class="h-32 bg-gradient-to-br from-primary-light to-blue-50 rounded-xl
                                    flex items-center justify-center relative overflow-hidden">
                            <div class="absolute inset-0 opacity-20"
                                 style="background-image: repeating-linear-gradient(0deg, transparent, transparent 20px, #1B7A6B20 20px, #1B7A6B20 21px), repeating-linear-gradient(90deg, transparent, transparent 20px, #1B7A6B20 20px, #1B7A6B20 21px);">
                            </div>
                            <div class="relative z-10 text-center">
                                <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center mx-auto mb-2 shadow-lg">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <p class="text-sm font-semibold text-primary">{{ $offre->localisation }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Send Message (for guests / recruiter context) --}}
                @guest
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-gray-900 mb-4">Send Us Message</h3>
                        <form class="space-y-3">
                            <input type="text" placeholder="Full Name"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                                          text-gray-700 placeholder-gray-400 focus:outline-none
                                          focus:border-primary transition-colors">
                            <input type="email" placeholder="Email Address"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                                          text-gray-700 placeholder-gray-400 focus:outline-none
                                          focus:border-primary transition-colors">
                            <input type="tel" placeholder="Phone Number"
                                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                                          text-gray-700 placeholder-gray-400 focus:outline-none
                                          focus:border-primary transition-colors">
                            <textarea rows="3" placeholder="Your Message"
                                      class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm
                                             text-gray-700 placeholder-gray-400 focus:outline-none
                                             focus:border-primary transition-colors resize-none"></textarea>
                            <button type="submit"
                                    class="w-full bg-primary text-white py-2.5 rounded-xl text-sm font-semibold
                                           hover:bg-primary-dark transition-colors">
                                Send Message
                            </button>
                        </form>
                    </div>
                @endguest

                {{-- Views counter --}}
                <div class="bg-primary-light rounded-2xl p-5 text-center">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-eye text-white text-sm"></i>
                    </div>
                    <p class="text-2xl font-bold text-primary">{{ number_format($offre->vues) }}</p>
                    <p class="text-xs text-primary/70 mt-0.5">People viewed this job</p>
                </div>

            </aside>
        </div>
    </div>
</section>

@endsection