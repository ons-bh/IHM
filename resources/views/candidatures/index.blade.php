@extends('layouts.app')

@section('title', 'My Applications — Job Portal')

@section('content')

<section class="bg-gray-900 py-12 text-center">
    <h1 class="text-3xl font-bold text-white">My Applications</h1>
    <p class="text-gray-400 text-sm mt-2">
        <a href="{{ route('home') }}" class="hover:text-primary">Home</a>
        <span class="mx-2">›</span>
        <span class="text-gray-300">My Applications</span>
    </p>
</section>

<section class="py-10 bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Stats bar --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            @foreach([
                ['label' => 'Total', 'value' => $candidatures->total(), 'color' => 'text-gray-700', 'bg' => 'bg-white'],
                ['label' => 'Pending', 'value' => $candidatures->where('statut','en_attente')->count(), 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-50'],
                ['label' => 'Accepted', 'value' => $candidatures->where('statut','accepte')->count(), 'color' => 'text-green-600', 'bg' => 'bg-green-50'],
                ['label' => 'Refused', 'value' => $candidatures->where('statut','refuse')->count(), 'color' => 'text-red-500', 'bg' => 'bg-red-50'],
            ] as $stat)
                <div class="{{ $stat['bg'] }} rounded-2xl border border-gray-100 p-5 shadow-sm text-center">
                    <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Applications list --}}
        <div class="space-y-4">
            @forelse($candidatures as $cand)
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm
                            hover:shadow-md transition-shadow">
                    <div class="flex flex-col sm:flex-row gap-4 sm:items-center">

                        {{-- Company logo --}}
                        <div class="w-12 h-12 rounded-xl bg-primary-light flex items-center justify-center flex-shrink-0">
                            @if($cand->offre->recruteur?->recruteur?->logo_path)
                                <img src="{{ asset('storage/' . $cand->offre->recruteur->recruteur->logo_path) }}"
                                     class="w-full h-full object-cover rounded-xl" alt="">
                            @else
                                <i class="fas fa-building text-primary text-base"></i>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-start gap-2 justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-base">
                                        {{ $cand->offre->titre }}
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        {{ $cand->offre->recruteur?->recruteur?->raison_sociale ?? $cand->offre->recruteur?->name }}
                                        · {{ $cand->offre->localisation }}
                                    </p>
                                </div>
                                {{-- Status badge --}}
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ match($cand->statut) {
                                        'en_attente' => 'bg-yellow-100 text-yellow-700',
                                        'en_cours'   => 'bg-blue-100 text-blue-700',
                                        'accepte'    => 'bg-green-100 text-green-700',
                                        'refuse'     => 'bg-red-100 text-red-600',
                                        'bloque'     => 'bg-gray-200 text-gray-600',
                                        default      => 'bg-gray-100 text-gray-500',
                                    } }}">
                                    <i class="fas fa-circle text-[7px]"></i>
                                    {{ $cand->statut_label }}
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-2 mt-3">
                                <span class="text-xs text-gray-400 bg-gray-50 px-3 py-1 rounded-full">
                                    <i class="far fa-calendar mr-1"></i>Applied {{ $cand->date_soumission->diffForHumans() }}
                                </span>
                                <span class="text-xs text-gray-400 bg-gray-50 px-3 py-1 rounded-full">
                                    <i class="far fa-clock mr-1"></i>{{ $cand->offre->type_contrat }}
                                </span>
                                @if($cand->offre->localisation)
                                    <span class="text-xs text-gray-400 bg-gray-50 px-3 py-1 rounded-full">
                                        <i class="fas fa-map-marker-alt mr-1"></i>{{ $cand->offre->localisation }}
                                    </span>
                                @endif
                            </div>

                            {{-- Recruiter comment --}}
                            @if($cand->commentaire_recruteur)
                                <div class="mt-3 p-3 bg-blue-50 rounded-xl border border-blue-100">
                                    <p class="text-xs font-semibold text-blue-700 mb-1">
                                        <i class="fas fa-comment-alt mr-1"></i>Recruiter Note:
                                    </p>
                                    <p class="text-xs text-blue-600">{{ $cand->commentaire_recruteur }}</p>
                                </div>
                            @endif

                            {{-- Interview info --}}
                            @if($cand->dernierEntretien)
                                <div class="mt-3 p-3 bg-purple-50 rounded-xl border border-purple-100">
                                    <p class="text-xs font-semibold text-purple-700 mb-1">
                                        <i class="fas fa-calendar-check mr-1"></i>Interview Scheduled:
                                    </p>
                                    <p class="text-xs text-purple-600">
                                        {{ $cand->dernierEntretien->date_heure->format('d M Y à H:i') }}
                                        · {{ $cand->dernierEntretien->type_label }}
                                        @if($cand->dernierEntretien->lieu_ou_lien)
                                            · {{ $cand->dernierEntretien->lieu_ou_lien }}
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex sm:flex-col gap-2 flex-shrink-0">
                            <a href="{{ route('jobs.show', $cand->offre) }}"
                               class="text-xs px-4 py-2 border border-gray-200 rounded-lg text-gray-600
                                      hover:border-primary hover:text-primary transition-colors whitespace-nowrap">
                                View Job
                            </a>
                            @if($cand->cv_path)
                                <a href="{{ $cand->cv_url }}" target="_blank"
                                   class="text-xs px-4 py-2 bg-primary-light text-primary rounded-lg
                                          hover:bg-primary hover:text-white transition-colors whitespace-nowrap text-center">
                                    <i class="fas fa-file-pdf mr-1"></i>My CV
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center shadow-sm">
                    <i class="fas fa-file-alt text-5xl text-gray-200 mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">No Applications Yet</h3>
                    <p class="text-gray-400 text-sm mb-6">You haven't applied to any jobs yet. Start your job search!</p>
                    <a href="{{ route('jobs.index') }}"
                       class="inline-block bg-primary text-white px-8 py-3 rounded-xl text-sm font-semibold
                              hover:bg-primary-dark transition-colors">
                        Browse Jobs
                    </a>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($candidatures->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $candidatures->links() }}
            </div>
        @endif

    </div>
</section>

@endsection