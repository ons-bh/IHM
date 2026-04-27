@extends('layouts.app')

@section('title', 'Post a Job — Job Portal')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    @include('recruteur.partials.sidebar')
    <main class="flex-1 p-6 lg:p-8">
        
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Post a New Job</h1>
            <p class="text-gray-500 text-sm mt-0.5">Reach thousands of candidates by posting your job offer.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('recruteur.offres.store') }}" method="POST" class="space-y-8 max-w-4xl">
            @csrf

            {{-- Job Details --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Job Details</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Job Title</label>
                        <input type="text" name="titre" value="{{ old('titre') }}" placeholder="e.g. Senior Laravel Developer" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('titre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Location</label>
                        <input type="text" name="localisation" value="{{ old('localisation') }}" placeholder="e.g. Tunis, Ariana" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('localisation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Job Description</label>
                        <textarea name="description" rows="6" placeholder="Describe the job responsibilities..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Requirements</label>
                        <textarea name="exigences" rows="4" placeholder="List the required skills and qualifications..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">{{ old('exigences') }}</textarea>
                        @error('exigences') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Categories & Type --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Category & Type</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                        <select name="categorie_id" id="categorie_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                            <option value="">Select Category</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                            @endforeach
                        </select>
                        @error('categorie_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Speciality</label>
                        <select name="specialite_id" id="specialite_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                            <option value="">Select Speciality</option>
                            {{-- Options will be loaded dynamically via JavaScript --}}
                        </select>
                        @error('specialite_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Contract Type</label>
                        <select name="type_contrat" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                            <option value="">Select Type</option>
                            @foreach(['CDI', 'CDD', 'Stage', 'Freelance', 'Alternance'] as $type)
                                <option value="{{ $type }}" {{ old('type_contrat') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('type_contrat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Experience Level</label>
                        <input type="text" name="experience_requise" value="{{ old('experience_requise') }}" placeholder="e.g. 2-5 years" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('experience_requise') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Education Level</label>
                        <input type="text" name="niveau_etude" value="{{ old('niveau_etude') }}" placeholder="e.g. Bachelor's Degree" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('niveau_etude') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Application Deadline</label>
                        <input type="date" name="date_expiration" value="{{ old('date_expiration') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('date_expiration') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Salary & Tags --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Salary & Tags</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Minimum Salary (DT)</label>
                        <input type="number" name="salaire_min" value="{{ old('salaire_min') }}" placeholder="e.g. 1000" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('salaire_min') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Maximum Salary (DT)</label>
                        <input type="number" name="salaire_max" value="{{ old('salaire_max') }}" placeholder="e.g. 2000" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('salaire_max') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tags (comma separated)</label>
                        <input type="text" name="tags" value="{{ old('tags') }}" placeholder="e.g. PHP, Laravel, VueJS" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('tags') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-primary text-white font-bold px-8 py-3 rounded-xl hover:bg-primary-dark transition-colors shadow-lg shadow-primary/20">
                    Publish Job Offer
                </button>
            </div>
        </form>

    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categorieSelect = document.getElementById('categorie_id');
        const specialiteSelect = document.getElementById('specialite_id');
        const categoriesData = @json($categories->keyBy('id'));

        function updateSpecialites(selectedCategoryId) {
            specialiteSelect.innerHTML = '<option value="">Select Speciality</option>';
            if (selectedCategoryId && categoriesData[selectedCategoryId]) {
                const specialites = categoriesData[selectedCategoryId].specialites;
                specialites.forEach(specialite => {
                    const option = document.createElement('option');
                    option.value = specialite.id;
                    option.textContent = specialite.nom;
                    if (specialite.id == {{ old('specialite_id', 'null') }}) {
                        option.selected = true;
                    }
                    specialiteSelect.appendChild(option);
                });
            }
        }

        // Initial load
        updateSpecialites(categorieSelect.value);

        // Event listener for category change
        categorieSelect.addEventListener('change', function () {
            updateSpecialites(this.value);
        });
    });
</script>
@endsection
