@extends('layouts.app')

@section('title', 'Find Your Dream Job Today — Job Portal')

@section('content')

{{-- ══════════════════════════ 1. HERO AVEC IMAGE ENTRETIEN ══════════════════════════════ --}}
<section class="relative min-h-[500px] flex items-center">
    {{-- Image d'entretien d'embauche --}}
    <div class="absolute inset-0 z-0">
        <img src="https://www.adecco.com/-/media/project/adecco/adeccoca/images/job-seekers/resources/article/job-interview-success-tips.jpg?h=1080&iar=0&w=1920&hash=EA80B5A1A3F1B672212E11CC90AD0A48" 
             alt="Job interview professional meeting" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
    </div> 
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="max-w-2xl">
            <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold text-white leading-tight mb-4 uppercase tracking-tighter">
                Find Your Dream Job Today!
            </h1>
            <p class="text-gray-200 text-lg mb-8 font-medium">
                Connect with the best opportunities and companies worldwide
            </p>

            {{-- Barre de recherche --}}
            <form action="{{ route('jobs.index') }}" method="GET"
                  class="bg-white rounded-full p-2 flex flex-col md:flex-row gap-2 shadow-2xl max-w-3xl border border-gray-100 mb-10">
                
                {{-- Mot-clé --}}
                <div class="flex flex-1 items-center gap-3 px-6 py-3">
                    <i class="fas fa-search text-gray-400 flex-shrink-0"></i>
                    <input type="text" name="q"
                           value="{{ request('q') }}"
                           placeholder="Job Title, Keywords..."
                           class="flex-1 text-gray-700 text-sm outline-none placeholder-gray-400 bg-transparent min-w-0">
                </div>

                <div class="hidden md:block w-px bg-gray-200 my-2"></div>

                {{-- Localisation --}}
                <div class="flex flex-1 items-center gap-3 px-6 py-3">
                    <i class="fas fa-map-marker-alt text-gray-400 flex-shrink-0"></i>
                    <select name="ville"
                            class="flex-1 text-sm text-gray-600 outline-none bg-transparent cursor-pointer">
                        <option value="">City, state...</option>
                        @foreach(['Tunis','Sfax','Sousse','Bizerte','Nabeul','Monastir','Gabès'] as $ville)
                            <option value="{{ $ville }}"
                                    {{ request('ville') === $ville ? 'selected' : '' }}>
                                {{ $ville }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Bouton recherche --}}
                <button type="submit"
                        class="bg-primary text-white px-10 py-3 rounded-full text-sm font-bold
                               hover:bg-primary-dark transition-colors flex items-center justify-center gap-2 flex-shrink-0">
                    Search
                </button>
            </form>

          
        </div>
    </div>
</section>

{{-- ══════════════════════ 2. BROWSE BY CATEGORY ═══════════════════════ --}}
<section class="py-20 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Browse by Category</h2>
            <p class="text-gray-500 text-sm mt-2">
                Find the job that fits your skills in your desired industry
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($categories ?? [] as $categorie)
                <a href="{{ route('jobs.index', ['categorie' => $categorie->id]) }}"
                   class="group bg-gray-100 rounded-2xl overflow-hidden border border-gray-100 shadow-sm
                          hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                    {{-- Image de la catégorie --}}
                    <div class="h-48 overflow-hidden relative">
                        @if($categorie->image)
                            <img src="{{ asset('storage/' . $categorie->image) }}" 
                                 alt="{{ $categorie->nom }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            @php
                                $defaultImages = [
                                    'informatique' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
                                    'Informatique' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
                                    'mécanique' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=800&q=80',
                                    'Mécanique' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=800&q=80',
                                    'Mecanique' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=800&q=80',
                                    'électrique' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80',
                                    'Électrique' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80',
                                    'Electrique' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80',
                                    'agriculture' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=800&q=80',
                                    'Agriculture' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=800&q=80',
                                ];
                                $defaultImage = $defaultImages[$categorie->nom] ?? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80';
                            @endphp
                            <img src="{{ $defaultImage }}" 
                                 alt="{{ $categorie->nom }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @endif
                    </div>
                    {{-- Contenu --}}
                    <div class="p-6 text-center bg-gray-100">
                        <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $categorie->nom }}</h3>
                        <span class="text-sm text-primary font-semibold">
                            {{ $categorie->offres_count ?? 0 }} jobs available
                        </span>
                    </div>
                </a>
            @empty
                @php
                $fallback_categories = [
                    ['nom' => 'Computer Science', 'count' => 1247, 'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80'],
                    ['nom' => 'Mechanical', 'count' => 823, 'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=800&q=80'],
                    ['nom' => 'Electrical', 'count' => 956, 'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80'],
                ];
                @endphp

                @foreach($fallback_categories as $cat)
                    <a href="{{ route('jobs.index') }}"
                       class="group bg-gray-100 rounded-2xl overflow-hidden border border-gray-100 shadow-sm
                              hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                        <div class="h-48 overflow-hidden relative">
                            <img src="{{ $cat['image'] }}" 
                                 alt="{{ $cat['nom'] }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="p-6 text-center bg-gray-100">
                            <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $cat['nom'] }}</h3>
                            <span class="text-sm text-primary font-semibold">
                                {{ $cat['count'] }} jobs available
                            </span>
                        </div>
                    </a>
                @endforeach
            @endforelse
        </div>

    </div>
</section>

{{-- ══════════════════════ 3. RECENT JOBS AVAILABLE ═════════════════════════ --}}
<section class="py-20 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- En-tête de section --}}
        <div class="flex items-end justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Recent Jobs Available</h2>
                <p class="text-gray-500 text-sm mt-2">
                    Discover the latest career opportunities
                </p>
            </div>
            <a href="{{ route('jobs.index') }}"
               class="text-primary text-sm font-bold hover:underline flex items-center gap-1 flex-shrink-0">
                View all <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        {{-- Liste des offres --}}
        <div class="space-y-6">
            @forelse($offres ?? [] as $offre)
                <div class="job-card bg-gray-100 border border-gray-100 rounded-2xl p-6
                            flex flex-col sm:flex-row sm:items-center gap-6 hover:shadow-xl transition-all duration-300">

                    {{-- Logo entreprise --}}
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 rounded-2xl overflow-hidden bg-primary-light flex items-center justify-center border border-primary/10">
                            @if($offre->recruteur?->recruteur?->logo_path)
                                <img src="{{ asset('storage/' . $offre->recruteur->recruteur->logo_path) }}"
                                     alt="{{ $offre->recruteur->recruteur->raison_sociale }}"
                                     class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-building text-primary text-2xl"></i>
                            @endif
                        </div>
                    </div>

                    {{-- Infos job --}}
                    <div class="flex-grow">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 hover:text-primary transition-colors cursor-pointer">
                            {{ $offre->titre }}
                        </h3>
                        <div class="flex flex-wrap items-center gap-y-2 gap-x-4 text-sm text-gray-500">
                            <span class="flex items-center gap-1.5 font-medium text-gray-700">
                                {{ $offre->recruteur?->recruteur?->raison_sociale ?? 'Entreprise' }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i class="fas fa-map-marker-alt text-primary/60"></i> {{ $offre->localisation ?? $offre->lieu }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i class="far fa-clock text-primary/60"></i> {{ $offre->type_contrat }}
                            </span>
                            <span class="flex items-center gap-1.5 font-semibold text-primary">
                                <i class="fas fa-money-bill-wave"></i> {{ $offre->salaire_formate ?? ($offre->salaire ? number_format($offre->salaire) . ' DT' : 'Negotiable') }}
                            </span>
                        </div>
                    </div>

                    {{-- Action --}}
                    <div class="flex-shrink-0">
                        <a href="{{ route('jobs.show', $offre->id) }}"
                           class="bg-primary text-white px-8 py-2.5 rounded-full text-sm font-bold
                                  hover:bg-primary-dark transition-colors shadow-md block text-center">
                            Apply
                        </a>
                    </div>
                </div>
            @empty
                {{-- Mockup si aucune offre --}}
                <div class="job-card bg-gray-100 border border-gray-100 rounded-2xl p-6
                            flex flex-col sm:flex-row sm:items-center gap-6 hover:shadow-xl transition-all duration-300">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 rounded-2xl overflow-hidden bg-primary-dark flex items-center justify-center">
                            <i class="fas fa-palette text-white text-2xl"></i>
                        </div>
                    </div>
                    <div class="flex-grow">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">Senior Product Designer</h3>
                        <div class="flex flex-wrap items-center gap-y-2 gap-x-4 text-sm text-gray-500">
                            <span class="font-medium text-gray-700">Meta</span>
                            <span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt text-primary/60"></i> Remote, USA</span>
                            <span class="flex items-center gap-1.5"><i class="far fa-clock text-primary/60"></i> Full time</span>
                            <span class="flex items-center gap-1.5 font-semibold text-primary"><i class="fas fa-money-bill-wave"></i> $120k - $160k</span>
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        <button class="bg-primary text-white px-10 py-2.5 rounded-full text-sm font-bold hover:bg-primary-dark transition-colors shadow-md">
                            Apply
                        </button>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>

@endsection

@section('styles')
<style>
    .job-card { transition: all 0.3s ease; }
    .job-card:hover { border-color: #00008B; }
</style>
@endsection