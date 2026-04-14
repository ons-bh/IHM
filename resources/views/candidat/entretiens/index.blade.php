@extends('layouts.app')

@section('title', 'My Interviews — Job Portal')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Interviews</h1>
            <p class="text-gray-500 mt-1">View your scheduled interviews.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Upcoming & Past Interviews</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Job Offer</th>
                            <th class="px-6 py-4 font-semibold">Recruiter</th>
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
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <a href="{{ route('jobs.show', $entretien->candidature->offre) }}" class="text-primary hover:underline">
                                        {{ $entretien->candidature->offre->titre }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $entretien->candidature->offre->recruteur->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $entretien->date_entretien->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $entretien->type }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $entretien->lieu }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $entretien->badge_classe }}">
                                        {{ $entretien->statut_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('candidat.entretiens.show', $entretien) }}" class="text-primary hover:text-primary-dark text-sm font-medium">View Details</a>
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
            {{-- No pagination needed here as we are flattening a collection --}}
        </div>

    </div>
</div>
@endsection
