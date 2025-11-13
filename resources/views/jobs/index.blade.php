<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Lowongan Pekerjaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Header Section -->
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Kelola Lowongan Kerja</h3>
                                <p class="text-sm text-gray-600">Lihat dan kelola semua lowongan pekerjaan yang tersedia</p>
                            </div>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('jobs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-200">
                                        TAMBAH LOWONGAN
                                    </a>
                                @endif
                            @endauth
                        </div>
                        
                        <!-- Import Form (Admin Only) -->
                        @auth
                            @if(auth()->user()->isAdmin())
                                <div class="bg-yellow-50 p-4 rounded-lg border-2 border-yellow-300 mb-4">
                                    <div class="flex justify-between items-center mb-3">
                                        <h4 class="text-sm font-bold text-gray-900">Import Data Lowongan dari Excel</h4>
                                        <a href="{{ route('jobs.template') }}" style="background-color: #2563eb;" class="hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200">
                                            DOWNLOAD TEMPLATE
                                        </a>
                                    </div>
                                    <form action="{{ route('jobs.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-3">
                                        @csrf
                                        <label class="text-sm font-bold text-gray-900">Pilih File Excel:</label>
                                        <input type="file" name="file" accept=".xlsx,.xls" required class="text-sm border-2 border-gray-400 rounded-lg px-3 py-2 bg-white">
                                        <button type="submit" style="background-color: #f97316;" class="hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200">
                                            UPLOAD & IMPORT
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
                            <p class="font-bold">BERHASIL!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
                            <p class="font-bold">ERROR!</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <!-- Jobs Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-800">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Judul</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Perusahaan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Lokasi</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Gaji</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Logo</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($jobs as $job)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $job->title }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $job->company }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $job->location }}</td>
                                        <td class="px-6 py-4 text-sm font-medium text-green-600">Rp {{ number_format($job->salary, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            @if($job->logo)
                                                <img src="{{ asset('storage/' . $job->logo) }}" alt="Logo" class="h-16 w-16 object-cover rounded border-2 border-gray-300">
                                            @else
                                                <span class="text-gray-400 text-xs">No logo</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col space-y-2">
                                                <!-- Detail Button (All Users) -->
                                                <a href="{{ route('jobs.show', $job->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow transition duration-200">
                                                    DETAIL
                                                </a>
                                                
                                                @auth
                                                    @if(auth()->user()->isAdmin())
                                                        <!-- Admin Actions -->
                                                        <a href="{{ route('jobs.edit', $job->id) }}" style="background-color: #2563eb;" class="inline-flex items-center justify-center px-4 py-2 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-lg transition duration-200">
                                                            EDIT
                                                        </a>
                                                        <a href="{{ route('jobs.applicants', $job->id) }}" style="background-color: #2563eb;" class="inline-flex items-center justify-center px-4 py-2 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-lg transition duration-200">
                                                            PELAMAR ({{ $job->applications->count() }})
                                                        </a>
                                                        <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-lg shadow transition duration-200">
                                                                HAPUS
                                                            </button>
                                                        </form>
                                                    @else
                                                        <!-- User Application Form -->
                                                        @php
                                                            $hasApplied = $job->applications()->where('user_id', auth()->id())->exists();
                                                        @endphp
                                                        
                                                        @if($hasApplied)
                                                            <div style="background-color: #9ca3af;" class="inline-flex items-center justify-center px-4 py-2 text-white text-sm font-bold rounded-lg shadow-lg cursor-not-allowed">
                                                                SUDAH MELAMAR
                                                            </div>
                                                        @else
                                                            <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data" class="space-y-2 bg-blue-50 p-3 rounded-lg border-2 border-blue-200">
                                                                @csrf
                                                                <input type="hidden" name="job_id" value="{{ $job->id }}">
                                                                <label class="block text-xs font-semibold text-blue-900">Upload CV (PDF):</label>
                                                                <input type="file" name="cv" accept=".pdf" required class="text-xs border-2 border-blue-300 rounded-lg px-2 py-2 w-full bg-white">
                                                                @error('cv')
                                                                    <span class="text-red-600 text-xs font-semibold">{{ $message }}</span>
                                                                @enderror
                                                                <button type="submit" style="background-color: #2563eb;" class="w-full inline-flex items-center justify-center px-4 py-2 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-lg transition duration-200">
                                                                    LAMAR SEKARANG
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                @else
                                                    <a href="{{ route('login') }}" style="background-color: #2563eb;" class="inline-flex items-center justify-center px-4 py-2 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-lg transition duration-200">
                                                        LOGIN UNTUK MELAMAR
                                                    </a>
                                                @endauth
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center">
                                            <div class="text-gray-500">
                                                <p class="text-lg font-semibold">Belum ada lowongan tersedia</p>
                                                <p class="text-sm">Silakan tambahkan lowongan baru</p>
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
    </div>
</x-app-layout>
