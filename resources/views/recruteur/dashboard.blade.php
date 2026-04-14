@extends('layouts.app')

@section('title', 'Tableau de bord Recruteur — Job Portal')

@section('content')

<div class="flex min-h-screen bg-gray-50">

    {{-- ─────────────────── SIDEBAR ─────────────────── --}}
    @include('recruteur.partials.sidebar')

    {{-- ─────────────────── CONTENU PRINCIPAL ─────────────────── --}}
    <main class="flex-1 p-6 lg:p-8 min-w-0 overflow-y-auto">

        {{-- En-tête --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-500 text-sm mt-0.5">
                    Welcome back, {{ auth()->user()->name }}
                </p>
            </div>
            <a href="{{ route('recruteur.offres.create') }}"
               class="bg-primary text-white text-sm font-semibold px-5 py-2.5 rounded-lg
                      hover:bg-primary-dark transition-colors flex items-center gap-2">
                <i class="fas fa-plus"></i>Post a Job
            </a>
        </div>

        {{-- Alerte validation en attente --}}
        @if(auth()->user()->recruteur && !auth()->user()->recruteur->estValide())
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 flex items-start gap-3">
                <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5 flex-shrink-0"></i>
                <div>
                    <p class="text-sm font-medium text-yellow-800">Account pending validation</p>
                    <p class="text-xs text-yellow-600 mt-0.5">
                        Your company profile is being reviewed by an administrator.
                        You will be able to post jobs once approved.
                    </p>
                </div>
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            @foreach([
                ['label' => 'Active Jobs',      'value' => $stats['offres_actives'],       'icon' => 'fas fa-briefcase',   'color' => 'text-primary',    'bg' => 'bg-primary-light'],
                ['label' => 'Total Applications','value' => $stats['total_candidatures'],  'icon' => 'fas fa-users',       'color' => 'text-blue-600',   'bg' => 'bg-blue-50'],
                ['label' => 'Pending Review',   'value' => $stats['candidatures_attente'], 'icon' => 'fas fa-clock',       'color' => 'text-yellow-600', 'bg' => 'bg-yellow-50'],
                ['label' => 'Interviews',       'value' => $stats['entretiens_planifies'], 'icon' => 'fas fa-calendar-check','color' => 'text-green-600','bg' => 'bg-green-50'],
            ] as $kpi)
                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $kpi['value'] }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $kpi['label'] }}</p>
                        </div>
                        <div class="w-11 h-11 {{ $kpi['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="{{ $kpi['icon'] }} {{ $kpi['color'] }} text-base"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Mes offres récentes --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between p-5 border-b border-gray-50">
                    <h2 class="font-semibold text-gray-900">Recent Jobs</h2>
                    <a href="{{ route('recruteur.offres') }}"
                       class="text-primary text-xs font-medium hover:underline">View all →</a>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($offresRecentes as $offre)
                        <div class="p-4 flex items-center justify-between gap-3 hover:bg-gray-50 transition-colors">
                            <div class="min-w-0">
                                <h3 class="text-sm font-medium text-gray-800 truncate">{{ $offre->titre }}</h3>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $offre->candidatures_count }} applications
                                    · expires {{ $offre->date_expiration->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($offre->estValide())
                                    <span class="text-xs px-2 py-0.5 bg-green-100 text-green-700 rounded-full font-medium">
                                        Active
                                    </span>
                                @else
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full font-medium">
                                        Expired
                                    </span>
                                @endif
                                <a href="{{ route('recruteur.offres.edit', $offre) }}"
                                   class="text-gray-400 hover:text-primary transition-colors text-xs">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-400 text-sm">
                            No jobs posted yet.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Dernières candidatures --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between p-5 border-b border-gray-50">
                    <h2 class="font-semibold text-gray-900">Recent Applications</h2>
                    <a href="{{ route('recruteur.candidatures') }}"
                       class="text-primary text-xs font-medium hover:underline">View all →</a>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($candidaturesRecentes as $cand)
                        <div class="p-4 flex items-center justify-between gap-3 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 bg-primary rounded-full flex items-center
                                            justify-center flex-shrink-0">
                                    <span class="text-white text-xs font-bold">
                                        {{ strtoupper(substr($cand->candidat->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">
                                        {{ $cand->candidat->name }}
                                    </p>
                                    <p class="text-xs text-gray-400 truncate">{{ $cand->offre->titre }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @php
                                $badge = match($cand->statut) {
                                    'en_attente' => 'bg-yellow-100 text-yellow-700',
                                    'en_cours'   => 'bg-blue-100 text-blue-700',
                                    'accepte'    => 'bg-green-100 text-green-700',
                                    'refuse'     => 'bg-red-100 text-red-700',
                                    default      => 'bg-gray-100 text-gray-500',
                                };
                                @endphp
                                <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $badge }}">
                                    {{ $cand->statut_label }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-400 text-sm">
                            No applications received yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>
</div>

@endsection