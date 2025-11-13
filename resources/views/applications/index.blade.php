<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($job) ? 'Daftar Pelamar - ' . $job->title : 'Daftar Semua Pelamar' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
                            <p class="font-bold">BERHASIL!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-800">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Nama Pelamar</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Email</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Lowongan</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">CV</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Status</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Tanggal Lamar</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($applications as $app)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $app->user->name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $app->user->email }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $app->job->title }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <div class="flex space-x-2">
                                                <a href="{{ asset('storage/' . $app->cv) }}" target="_blank" style="background-color: #2563eb;" class="inline-flex items-center px-3 py-1 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shadow-lg transition duration-200">
                                                    LIHAT CV
                                                </a>
                                                <a href="{{ asset('storage/' . $app->cv) }}" download style="background-color: #2563eb;" class="inline-flex items-center px-3 py-1 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shadow-lg transition duration-200">
                                                    DOWNLOAD
                                                </a>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full 
                                                {{ $app->status === 'pending' ? 'bg-yellow-200 text-yellow-900' : '' }}
                                                {{ $app->status === 'accepted' ? 'bg-green-200 text-green-900' : '' }}
                                                {{ $app->status === 'rejected' ? 'bg-red-200 text-red-900' : '' }}">
                                                {{ $app->status === 'pending' ? 'PENDING' : '' }}
                                                {{ $app->status === 'accepted' ? 'DITERIMA' : '' }}
                                                {{ $app->status === 'rejected' ? 'DITOLAK' : '' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $app->created_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium">
                                            <div class="flex flex-col space-y-2">
                                                @if($app->status === 'pending')
                                                    <form action="{{ route('applications.update', $app->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="accepted">
                                                        <button type="submit" style="background-color: #2563eb;" class="w-full px-3 py-2 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shadow-lg transition duration-200">
                                                            TERIMA
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('applications.update', $app->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="rejected">
                                                        <button type="submit" class="w-full px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg shadow transition duration-200">
                                                            TOLAK
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-xs text-gray-500 italic">Sudah diproses</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center">
                                            <div class="text-gray-500">
                                                <p class="text-lg font-semibold">Belum ada pelamar</p>
                                                <p class="text-sm">Tunggu hingga ada yang melamar</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex space-x-4">
                        <a href="{{ route('jobs.index') }}" style="background-color: #2563eb;" class="hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200">
                            KEMBALI
                        </a>
                        @if($applications->count() > 0)
                            <a href="{{ route('applications.export', ['job_id' => isset($job) ? $job->id : '']) }}" style="background-color: #2563eb;" class="hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-200">
                                EXPORT KE EXCEL
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
