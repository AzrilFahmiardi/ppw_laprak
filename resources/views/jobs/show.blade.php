<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        @if($job->logo)
                            <img src="{{ asset('storage/' . $job->logo) }}" alt="Logo" class="h-32 w-32 object-cover mb-4">
                        @endif
                        <h3 class="text-2xl font-bold mb-2">{{ $job->title }}</h3>
                        <p class="text-gray-600 mb-2"><strong>Perusahaan:</strong> {{ $job->company }}</p>
                        <p class="text-gray-600 mb-2"><strong>Lokasi:</strong> {{ $job->location }}</p>
                        <p class="text-gray-600 mb-2"><strong>Gaji:</strong> Rp {{ number_format($job->salary, 0, ',', '.') }}</p>
                        @if($job->description)
                            <div class="mt-4">
                                <strong>Deskripsi:</strong>
                                <p class="text-gray-700 mt-2">{{ $job->description }}</p>
                            </div>
                        @endif
                    </div>

                    @auth
                        @if(auth()->user()->isUser())
                            @php
                                $hasApplied = $job->applications()->where('user_id', auth()->id())->exists();
                            @endphp
                            
                            @if($hasApplied)
                                <div class="mt-6 border-t-2 border-gray-200 pt-6 bg-gray-50 p-6 rounded-lg">
                                    <div class="text-center">
                                        <div style="background-color: #9ca3af;" class="inline-block px-6 py-3 text-white font-bold rounded-lg cursor-not-allowed">
                                            SUDAH MELAMAR
                                        </div>
                                        <p class="text-gray-600 text-sm mt-3">Anda sudah melamar lowongan ini sebelumnya</p>
                                    </div>
                                </div>
                            @else
                                <div class="mt-6 border-t-2 border-blue-200 pt-6 bg-blue-50 p-6 rounded-lg">
                                    <h4 class="text-lg font-bold mb-4 text-blue-900">Lamar Pekerjaan Ini</h4>
                                    <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="job_id" value="{{ $job->id }}">
                                        
                                        <div class="mb-4">
                                            <label for="cv" class="block text-blue-900 text-sm font-bold mb-2">Upload CV (PDF, Max 2MB)</label>
                                            <input type="file" name="cv" id="cv" accept=".pdf" required class="shadow-sm border-2 border-blue-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            @error('cv')
                                                <span class="text-red-600 text-sm font-semibold mt-1 block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <button type="submit" style="background-color: #2563eb;" class="w-full hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition duration-200">
                                            KIRIM LAMARAN
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endif
                    @endauth

                    <div class="mt-6">
                        <a href="{{ route('jobs.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg shadow transition duration-200">
                            KEMBALI
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
