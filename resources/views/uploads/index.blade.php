@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Daftar Upload</h1>
                    <a href="{{ route('uploads.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Upload Baru</a>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">{{ session('success') }}</div>
                @endif

                @if($uploads->count())
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-gray-700">
                                    <th class="px-4 py-2 text-left">#</th>
                                    <th class="px-4 py-2 text-left">Nama File</th>
                                    <th class="px-4 py-2 text-left">Ukuran</th>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($uploads as $upload)
                                    <tr class="border-t border-gray-200 dark:border-gray-600">
                                        <td class="px-4 py-2">{{ $loop->iteration + (($uploads->currentPage()-1) * $uploads->perPage()) }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ asset('storage/' . $upload->filepath) }}" target="_blank" class="text-blue-600 hover:underline">{{ $upload->filename }}</a>
                                        </td>
                                        <td class="px-4 py-2">{{ $upload->size ? number_format($upload->size / 1024,2) : '-' }} KB</td>
                                        <td class="px-4 py-2">{{ $upload->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('uploads.edit', $upload->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">Edit</a>
                                            <form action="{{ route('uploads.destroy', $upload->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus file ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $uploads->links() }}
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400">Tidak ada file yang diunggah.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
