@extends('layouts.app')

@section('title', 'My Interviews — Job Portal')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    @include('recruteur.partials.sidebar')
    <main class="flex-1 p-6 lg:p-8">
        
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">My Interviews</h1>
            <p class="text-gray-500 text-sm mt-0.5">Manage your scheduled interviews with candidates.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">All Interviews ({{ $entretiens->total() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Candidate</th>
                            <th class="px-6 py-4 font-semibold">Job Offer</th>
                            <th class="px-6 py-4 font-semibold">Date & Time</th>
                            <th class="px-6 py-4 font-semibold">Type</th>
                            <th class="px-6 py-4 font-semibold">Location</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($entretiens as $entretien)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $entretien->candidature->candidat->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $entretien->candidature->candidat->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <a href="{{ route('recruteur.offres.show', $entretien->candidature->offre) }}" class="text-primary hover:underline">
                                        {{ $entretien->candidature->offre->titre }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $entretien->date_entretien ? $entretien->date_entretien->format('d M Y H:i') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $entretien->type ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $entretien->lieu ?? 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $entretien->badge_classe }}">
                                        {{ $entretien->statut_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('recruteur.entretiens.show', $entretien) }}" 
                                           class="w-9 h-9 flex items-center justify-center bg-blue-50 text-primary rounded-lg hover:bg-primary hover:text-white transition-all"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('recruteur.entretiens.edit', $entretien) }}" 
                                           class="w-9 h-9 flex items-center justify-center bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-500 hover:text-white transition-all"
                                           title="Edit Interview">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('recruteur.entretiens.destroy', $entretien) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel this interview?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="w-9 h-9 flex items-center justify-center bg-red-50 text-red-600 rounded-lg hover:bg-red-500 hover:text-white transition-all"
                                                    title="Cancel Interview">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    No interviews scheduled yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6">
                {{ $entretiens->links() }}
            </div>
        </div>

    </main>
</div>
@endsection