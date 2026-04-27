@extends('layouts.app')

@section('title', 'Job Details — ' . $offre->titre)

@section('content')
<div class="flex min-h-screen bg-gray-100">
    @include('recruteur.partials.sidebar')
    
    <main class="flex-1 p-6 lg:p-8">
        {{-- Header --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <a href="{{ route('recruteur.offres') }}" class="text-gray-500 hover:text-primary transition-colors">
                        <i class="fas fa-arrow-left"></i> Back to Offers
                    </a>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $offre->titre }}</h1>
                <p class="text-gray-500 text-sm mt-0.5">Manage and view details for this job posting.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('recruteur.offres.edit', $offre) }}" class="bg-white text-gray-700 font-bold px-5 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 transition-all flex items-center gap-2">
                    <i class="fas fa-edit"></i> 
                </a>
                <form action="{{ route('recruteur.offres.destroy', $offre) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-50 text-red-600 font-bold px-5 py-2.5 rounded-xl border border-red-100 hover:bg-red-100 transition-all flex items-center gap-2">
                        <i class="fas fa-trash"></i> 
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Job Details --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Main Info Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex flex-wrap items-center gap-6 mb-8 pb-8 border-b border-gray-100">
                        <div>
                            <div class="text-xs text-gray-400 uppercase tracking-widest font-bold mb-1">Status</div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $offre->badge_classe }}">
                                {{ $offre->statut_label }}
                            </span>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 uppercase tracking-widest font-bold mb-1">Category</div>
                            <div class="text-sm font-bold text-gray-900">{{ $offre->categorie->nom }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 uppercase tracking-widest font-bold mb-1">Contract</div>
                            <div class="text-sm font-bold text-gray-900">{{ $offre->type_contrat }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 uppercase tracking-widest font-bold mb-1">Location</div>
                            <div class="text-sm font-bold text-gray-900">{{ $offre->localisation }}</div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Description</h3>
                            <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                                {{ $offre->description }}
                            </div>
                        </div>

                        @if($offre->exigences)
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Requirements</h3>
                            <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                                {{ $offre->exigences }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Applications Section --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900">Recent Applications</h3>
                        <span class="text-xs font-bold text-primary uppercase tracking-widest">
                            {{ $offre->candidatures->count() }} Total
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-widest font-black">
                                <tr>
                                    <th class="px-6 py-4">Candidate</th>
                                    <th class="px-6 py-4">Applied Date</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($offre->candidatures->take(5) as $candidature)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">{{ $candidature->candidat->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $candidature->candidat->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $candidature->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('recruteur.candidatures.show', $candidature) }}" class="text-primary font-bold text-xs uppercase tracking-widest hover:underline">View Details</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                                        No applications yet for this offer.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($offre->candidatures->count() > 5)
                    <div class="p-4 bg-gray-50 text-center">
                        <a href="{{ route('recruteur.candidatures') }}?offre_id={{ $offre->id }}" class="text-sm font-bold text-primary hover:underline">View All Applications</a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Stats & Meta --}}
            <div class="space-y-6">
                {{-- Stats Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-6">Performance</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-blue-50 rounded-2xl">
                            <div class="text-blue-600 text-2xl font-black mb-1">{{ $offre->vues }}</div>
                            <div class="text-[10px] text-blue-400 font-bold uppercase tracking-widest">Total Views</div>
                        </div>
                        <div class="p-4 bg-emerald-50 rounded-2xl">
                            <div class="text-emerald-600 text-2xl font-black mb-1">{{ $offre->candidatures->count() }}</div>
                            <div class="text-[10px] text-emerald-400 font-bold uppercase tracking-widest">Applications</div>
                        </div>
                    </div>
                </div>

                {{-- Details List --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-6">Offer Details</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Experience Required</div>
                            <div class="text-sm font-bold text-gray-900">{{ $offre->experience_requise ?? 'Not specified' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Education Level</div>
                            <div class="text-sm font-bold text-gray-900">{{ $offre->niveau_etude ?? 'Not specified' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Salary Range</div>
                            <div class="text-sm font-bold text-gray-900">{{ $offre->salaire_formate }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Expiration Date</div>
                            <div class="text-sm font-bold text-gray-900">{{ $offre->date_expiration ? $offre->date_expiration->format('M d, Y') : 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
