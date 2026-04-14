@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Admin Dashboard</h1>

        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="text-gray-500 text-sm font-medium mb-1">Total Users</div>
                <div class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="text-gray-500 text-sm font-medium mb-1">Pending Recruters</div>
                <div class="text-3xl font-bold text-primary">{{ $stats['pending_recruters'] }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="text-gray-500 text-sm font-medium mb-1">Total Job Offers</div>
                <div class="text-3xl font-bold text-gray-900">{{ $stats['total_offres'] }}</div>
            </div>
        </div>

        {{-- Pending Recruters Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Pending Recruter Validations</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Company</th>
                            <th class="px-6 py-4 font-semibold">User</th>
                            <th class="px-6 py-4 font-semibold">Matricule Fiscal</th>
                            <th class="px-6 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pendingRecruters as $recruteur)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $recruteur->raison_sociale }}</div>
                                    <div class="text-xs text-gray-500">{{ $recruteur->secteur_activite }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $recruteur->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $recruteur->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $recruteur->matricule_fiscal }}
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <form action="{{ route('admin.valider-recruteur', $recruteur) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-white bg-green-500 px-3 py-1.5 rounded-lg hover:bg-green-600">
                                            Valider
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.rejeter-recruteur', $recruteur) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-white bg-red-500 px-3 py-1.5 rounded-lg hover:bg-red-600">
                                            Rejeter
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    No pending validations.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
