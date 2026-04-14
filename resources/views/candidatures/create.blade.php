@extends('layouts.app')

@section('title', 'Apply — ' . $offre->titre)

@section('content')

<section class="bg-gray-900 py-12 text-center">
    <h1 class="text-3xl font-bold text-white">Apply for Job</h1>
    <p class="text-gray-400 text-sm mt-2">
        <a href="{{ route('home') }}" class="hover:text-primary">Home</a>
        <span class="mx-2">›</span>
        <a href="{{ route('jobs.index') }}" class="hover:text-primary">Jobs</a>
        <span class="mx-2">›</span>
        <a href="{{ route('jobs.show', $offre) }}" class="hover:text-primary">{{ Str::limit($offre->titre, 30) }}</a>
        <span class="mx-2">›</span>
        <span class="text-gray-300">Apply</span>
    </p>
</section>

<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4">

        {{-- Job summary --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-primary-light flex items-center justify-center flex-shrink-0">
                    @if($offre->recruteur?->recruteur?->logo_path)
                        <img src="{{ asset('storage/' . $offre->recruteur->recruteur->logo_path) }}"
                             class="w-full h-full object-cover rounded-xl" alt="">
                    @else
                        <i class="fas fa-building text-primary text-xl"></i>
                    @endif
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">{{ $offre->titre }}</h2>
                    <p class="text-sm text-gray-500">
                        {{ $offre->recruteur?->recruteur?->raison_sociale ?? $offre->recruteur?->name }}
                        · {{ $offre->localisation }}
                        · {{ $offre->type_contrat }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Application form --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Application Form</h3>

            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                    @foreach($errors->all() as $e)
                        <p class="text-sm text-red-600">{{ $e }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('candidatures.store', $offre) }}" enctype="multipart/form-data"
                  class="space-y-6">
                @csrf

                {{-- CV upload --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Upload CV <span class="text-red-500">*</span>
                    </label>
                    @if(auth()->user()->profileCandidat?->cv_path)
                        <div class="mb-3 flex items-center gap-3 p-3 bg-green-50 rounded-xl border border-green-200">
                            <i class="fas fa-file-pdf text-green-600"></i>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-green-700">Profile CV available</p>
                                <p class="text-xs text-green-600">You can use your profile CV or upload a new one</p>
                            </div>
                            <label class="flex items-center gap-2 text-sm text-gray-500 cursor-pointer">
                                <input type="checkbox" name="use_profile_cv" value="1" checked
                                       class="rounded text-primary focus:ring-primary">
                                Use this
                            </label>
                        </div>
                    @endif
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center
                                hover:border-primary transition-colors cursor-pointer"
                         onclick="document.getElementById('cvInput').click()">
                        <input type="file" id="cvInput" name="cv" accept=".pdf,.doc,.docx" class="hidden"
                               onchange="updateFileName(this)">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-300 mb-3"></i>
                        <p class="text-sm font-medium text-gray-600" id="cvLabel">
                            Click to upload or drag and drop
                        </p>
                        <p class="text-xs text-gray-400 mt-1">PDF, DOC or DOCX — Max 10MB</p>
                    </div>
                </div>

                {{-- Cover letter --}}
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-semibold text-gray-700">
                            Cover Letter <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-4 text-xs">
                            <button type="button" onclick="toggleLetterMode('text')" id="btnTextMode" class="text-primary font-bold">Write Text</button>
                            <button type="button" onclick="toggleLetterMode('file')" id="btnFileMode" class="text-gray-400 hover:text-primary transition-colors">Upload File</button>
                        </div>
                    </div>

                    <div id="letterTextSection">
                        <textarea name="lettre_motivation" rows="6" id="letterTextarea"
                                placeholder="Write a brief cover letter explaining why you're a great fit for this role..."
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                                        placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                                        focus:ring-primary/10 transition-all resize-none
                                        @error('lettre_motivation') border-red-400 @enderror">{{ old('lettre_motivation') }}</textarea>
                        <p class="text-xs text-gray-400 mt-1">Minimum 100 characters</p>
                    </div>

                    <div id="letterFileSection" class="hidden">
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center
                                    hover:border-primary transition-colors cursor-pointer"
                             onclick="document.getElementById('letterInput').click()">
                            <input type="file" id="letterInput" name="lettre_motivation_file" accept=".pdf,.doc,.docx" class="hidden"
                                   onchange="updateLetterFileName(this)">
                            <i class="fas fa-file-alt text-2xl text-gray-300 mb-2"></i>
                            <p class="text-sm font-medium text-gray-600" id="letterLabel">
                                Click to upload motivation letter
                            </p>
                            <p class="text-xs text-gray-400 mt-1">PDF, DOC or DOCX — Max 10MB</p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit"
                            class="flex-1 bg-primary text-white py-3.5 rounded-xl font-bold text-sm
                                   hover:bg-primary-dark transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane"></i> Submit Application
                    </button>
                    <a href="{{ route('jobs.show', $offre) }}"
                       class="flex-1 border-2 border-gray-200 text-gray-700 py-3.5 rounded-xl font-semibold
                              text-sm hover:border-gray-300 transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-arrow-left"></i> Back to Job
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function updateFileName(input) {
    const label = document.getElementById('cvLabel');
    if (input.files && input.files[0]) {
        label.textContent = input.files[0].name;
        label.classList.add('text-primary', 'font-semibold');
    }
}

function updateLetterFileName(input) {
    const label = document.getElementById('letterLabel');
    if (input.files && input.files[0]) {
        label.textContent = input.files[0].name;
        label.classList.add('text-primary', 'font-semibold');
    }
}

function toggleLetterMode(mode) {
    const textSection = document.getElementById('letterTextSection');
    const fileSection = document.getElementById('letterFileSection');
    const btnText = document.getElementById('btnTextMode');
    const btnFile = document.getElementById('btnFileMode');
    const textarea = document.getElementById('letterTextarea');
    const fileInput = document.getElementById('letterInput');

    if (mode === 'text') {
        textSection.classList.remove('hidden');
        fileSection.classList.add('hidden');
        btnText.classList.add('text-primary', 'font-bold');
        btnText.classList.remove('text-gray-400');
        btnFile.classList.remove('text-primary', 'font-bold');
        btnFile.classList.add('text-gray-400');
        textarea.required = true;
        fileInput.required = false;
    } else {
        textSection.classList.add('hidden');
        fileSection.classList.remove('hidden');
        btnFile.classList.add('text-primary', 'font-bold');
        btnFile.classList.remove('text-gray-400');
        btnText.classList.remove('text-primary', 'font-bold');
        btnText.classList.add('text-gray-400');
        textarea.required = false;
        fileInput.required = true;
    }
}
// Drag & drop
const dropZone = document.querySelector('[onclick]');
if (dropZone) {
    ['dragenter','dragover'].forEach(e => dropZone.addEventListener(e, ev => {
        ev.preventDefault(); dropZone.classList.add('border-primary','bg-primary-light');
    }));
    ['dragleave','drop'].forEach(e => dropZone.addEventListener(e, ev => {
        ev.preventDefault(); dropZone.classList.remove('border-primary','bg-primary-light');
    }));
    dropZone.addEventListener('drop', ev => {
        const file = ev.dataTransfer.files[0];
        if (file) {
            document.getElementById('cvInput').files = ev.dataTransfer.files;
            document.getElementById('cvLabel').textContent = file.name;
        }
    });
}
</script>
@endpush