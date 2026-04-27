@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-widest relative inline-block">
                Admin Dashboard
                <span class="absolute -bottom-3 left-0 w-12 h-1 bg-primary rounded-full"></span>
            </h1>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            {{-- Total Users --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Total Users</div>
                    <div class="text-4xl font-black text-gray-900">{{ $stats['total_users'] }}</div>
                </div>
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-users"></i>
                </div>
            </div>

            {{-- Pending Recruiters --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Pending Recruiters</div>
                    <div class="text-4xl font-black text-primary">{{ $stats['pending_recruters'] }}</div>
                </div>
                <div class="w-14 h-14 bg-indigo-50 text-primary rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>

            {{-- Total Job Offers --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <div class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Total Job Offers</div>
                    <div class="text-4xl font-black text-gray-900">{{ $stats['total_offres'] }}</div>
                </div>
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    <i class="fas fa-briefcase"></i>
                </div>
            </div>
        </div>

        {{-- Pending Recruiters Table --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
                <h2 class="text-xl font-bold text-gray-900 uppercase tracking-wider flex items-center gap-3">
                    <i class="fas fa-clipboard-check text-primary"></i>
                    Pending Recruiter Validations
                </h2>
                <span class="px-4 py-1.5 bg-primary/10 text-primary text-xs font-bold rounded-full uppercase">
                    {{ count($pendingRecruters) }} Actions Required
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-[0.2em] font-black">
                        <tr>
                            <th class="px-8 py-5">Company Details</th>
                            <th class="px-8 py-5">Contact Person</th>
                            <th class="px-8 py-5">Matricule Fiscal</th>
                            <th class="px-8 py-5 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($pendingRecruters as $recruteur)
                            <tr class="hover:bg-white/50 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="font-bold text-gray-900 text-sm">{{ $recruteur->raison_sociale }}</div>
                                    <div class="text-xs text-gray-500 font-medium mt-1 uppercase tracking-wide">{{ $recruteur->secteur_activite }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="text-sm text-gray-900 font-semibold">{{ $recruteur->user->name }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $recruteur->user->email }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-xs font-mono bg-gray-200 px-2 py-1 rounded text-gray-600">{{ $recruteur->matricule_fiscal }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center justify-center gap-3">
                                        <form action="{{ route('admin.valider-recruteur', $recruteur) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    title="Valider"
                                                    class="w-10 h-10 flex items-center justify-center bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 hover:shadow-lg hover:shadow-emerald-200 transition-all">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.rejeter-recruteur', $recruteur) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    title="Rejeter"
                                                    class="w-10 h-10 flex items-center justify-center bg-rose-500 text-white rounded-xl hover:bg-rose-600 hover:shadow-lg hover:shadow-rose-200 transition-all">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center text-gray-400 text-2xl">
                                            <i class="fas fa-inbox"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium tracking-wide">No pending validations at the moment.</p>
                                    </div>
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
