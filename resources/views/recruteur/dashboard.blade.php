@extends('layouts.app')

@section('title', 'Tableau de bord Recruteur — Job Portal')

@section('content')

<div class="flex min-h-screen bg-gray-100">

    {{-- ─────────────────── SIDEBAR ─────────────────── --}}
    @include('recruteur.partials.sidebar')

    {{-- ─────────────────── CONTENU PRINCIPAL ─────────────────── --}}
    <main class="flex-1 p-8 min-w-0 overflow-y-auto">

        {{-- En-tête --}}
        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-widest relative inline-block">
                    Dashboard
                    <span class="absolute -bottom-3 left-0 w-12 h-1 bg-primary rounded-full"></span>
                </h1>
                <p class="text-gray-500 text-sm mt-4 font-medium uppercase tracking-wider">
                    Welcome back, <span class="text-primary">{{ auth()->user()->name }}</span>
                </p>
            </div>
            <a href="{{ route('recruteur.offres.create') }}"
               class="bg-gray-900 text-white text-xs font-black uppercase tracking-[0.15em] px-8 py-4 rounded-2xl
                      hover:bg-black transition-all shadow-xl shadow-black/10 flex items-center gap-3">
                <i class="fas fa-plus text-[10px]"></i> Post a Job
            </a>
        </div>

        {{-- Alerte validation en attente --}}
        @if(auth()->user()->recruteur && !auth()->user()->recruteur->estValide())
            <div class="bg-amber-50 border border-amber-200 rounded-3xl p-6 mb-8 flex items-start gap-4 shadow-sm">
                <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-hourglass-half text-amber-600"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-amber-900 uppercase tracking-tight">Account pending validation</p>
                    <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                        Your company profile is being reviewed by an administrator.
                        You will be able to post jobs once approved.
                    </p>
                </div>
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @foreach([
                ['label' => 'Active Jobs',      'value' => $stats['offres_actives'],       'icon' => 'fas fa-briefcase',   'color' => 'text-primary',    'bg' => 'bg-indigo-50'],
                ['label' => 'Total Applications','value' => $stats['total_candidatures'],  'icon' => 'fas fa-users',       'color' => 'text-blue-600',   'bg' => 'bg-blue-50'],
                ['label' => 'Pending Review',   'value' => $stats['candidatures_attente'], 'icon' => 'fas fa-clock',       'color' => 'text-amber-600',  'bg' => 'bg-amber-50'],
                ['label' => 'Interviews',       'value' => $stats['entretiens_planifies'], 'icon' => 'fas fa-calendar-check','color' => 'text-emerald-600','bg' => 'bg-emerald-50'],
            ] as $kpi)
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm group hover:shadow-md transition-all">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-3xl font-black text-gray-900 tracking-tight">{{ $kpi['value'] }}</p>
                            <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest mt-2">{{ $kpi['label'] }}</p>
                        </div>
                        <div class="w-12 h-12 {{ $kpi['bg'] }} rounded-2xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="{{ $kpi['icon'] }} {{ $kpi['color'] }} text-xl"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Mes offres récentes --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gray-50/50">
                    <h2 class="font-black text-gray-900 uppercase tracking-widest text-xs">Recent Jobs</h2>
                    <a href="{{ route('recruteur.offres') }}"
                       class="bg-primary/10 text-primary text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-full hover:bg-primary hover:text-white transition-all">View all</a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($offresRecentes as $offre)
                        <div class="p-5 flex items-center justify-between gap-4 hover:bg-gray-50 transition-colors">
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-gray-800 truncate">{{ $offre->titre }}</h3>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">
                                    {{ $offre->candidatures_count }} applications
                                    · expires {{ $offre->date_expiration->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0">
                                @if($offre->estValide())
                                    <span class="text-[9px] px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-md font-black uppercase tracking-widest">
                                        Active
                                    </span>
                                @else
                                    <span class="text-[9px] px-2 py-0.5 bg-gray-200 text-gray-500 rounded-md font-black uppercase tracking-widest">
                                        Expired
                                    </span>
                                @endif
                                <a href="{{ route('recruteur.offres.edit', $offre) }}"
                                   class="w-8 h-8 flex items-center justify-center bg-gray-200 text-gray-500 rounded-lg hover:bg-primary hover:text-white transition-all">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <i class="fas fa-briefcase text-gray-200 text-4xl mb-3"></i>
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">No jobs posted yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Dernières candidatures --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gray-50/50">
                    <h2 class="font-black text-gray-900 uppercase tracking-widest text-xs">Recent Applications</h2>
                    <a href="{{ route('recruteur.candidatures') }}"
                       class="bg-primary/10 text-primary text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-full hover:bg-primary hover:text-white transition-all">View all</a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($candidaturesRecentes as $cand)
                        <div class="p-5 flex items-center justify-between gap-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0 border border-indigo-100">
                                    <span class="text-primary text-xs font-black">
                                        {{ strtoupper(substr($cand->candidat->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-800 truncate">
                                        {{ $cand->candidat->name }}
                                    </p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest truncate mt-0.5">{{ $cand->offre->titre }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @php
                                $badge = match($cand->statut) {
                                    'en_attente' => 'bg-amber-100 text-amber-700',
                                    'en_cours'   => 'bg-blue-100 text-blue-700',
                                    'accepte'    => 'bg-emerald-100 text-emerald-700',
                                    'refuse'     => 'bg-rose-100 text-rose-700',
                                    default      => 'bg-gray-200 text-gray-500',
                                };
                                @endphp
                                <span class="text-[9px] px-2.5 py-1 rounded-md font-black uppercase tracking-widest {{ $badge }}">
                                    {{ $cand->statut_label }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <i class="fas fa-users text-gray-200 text-4xl mb-3"></i>
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">No applications received yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>
</div>

@endsection