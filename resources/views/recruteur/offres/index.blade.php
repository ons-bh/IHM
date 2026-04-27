@extends('layouts.app')

@section('title', 'My Job Offers — Job Portal')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    @include('recruteur.partials.sidebar')
    <main class="flex-1 p-6 lg:p-8">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">My Job Offers</h1>
                <p class="text-gray-500 text-sm mt-0.5">Manage your published job offers.</p>
            </div>
            <a href="{{ route('recruteur.offres.create') }}" class="bg-primary text-white font-bold px-5 py-2 rounded-lg hover:bg-primary-dark transition-colors">
                <i class="fas fa-plus-circle mr-2"></i> Post a New Job
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">All Offers ({{ $offres->total() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Job Title</th>
                            <th class="px-6 py-4 font-semibold">Category</th>
                            <th class="px-6 py-4 font-semibold">Location</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Applications</th>
                            <th class="px-6 py-4 font-semibold">Views</th>
                            <th class="px-6 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($offres as $offre)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $offre->titre }}</div>
                                    <div class="text-xs text-gray-500">{{ $offre->type_contrat }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $offre->categorie->nom }}
                                    @if($offre->specialite)
                                        <span class="text-gray-400">/ {{ $offre->specialite->nom }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $offre->localisation }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $offre->badge_classe }}">
                                        {{ $offre->statut_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $offre->candidatures_count }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $offre->vues }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('recruteur.offres.show', $offre) }}" 
                                           class="w-9 h-9 flex items-center justify-center bg-blue-50 text-primary rounded-lg hover:bg-primary hover:text-white transition-all"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('recruteur.offres.edit', $offre) }}" 
                                           class="w-9 h-9 flex items-center justify-center bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-500 hover:text-white transition-all"
                                           title="Edit Offer">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('recruteur.offres.destroy', $offre) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this offer?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="w-9 h-9 flex items-center justify-center bg-red-50 text-red-600 rounded-lg hover:bg-red-500 hover:text-white transition-all"
                                                    title="Delete Offer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    You haven't posted any job offers yet.
                                    <a href="{{ route('recruteur.offres.create') }}" class="text-primary hover:underline ml-1">Post your first job!</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6">
                {{ $offres->links() }}
            </div>
        </div>

    </main>
</div>
@endsection
