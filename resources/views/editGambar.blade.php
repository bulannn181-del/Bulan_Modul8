@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h1 class="text-2xl font-bold mb-6">Edit File</h1>

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Current File Information -->
                <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-3">📄 File Saat Ini</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">Nama File</p>
                            <p class="font-medium text-gray-900 dark:text-white break-words">{{ $upload->filename }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">Ukuran</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $upload->size ? number_format($upload->size / 1024, 2) : '-' }} KB</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">Tipe File</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $upload->mime_type ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 font-semibold">Diunggah</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $upload->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-blue-200 dark:border-blue-700">
                        <a href="{{ asset('storage/' . $upload->filepath) }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Lihat File
                        </a>
                    </div>
                </div>

                <!-- Edit Form -->
                <form action="{{ route('uploads.update', $upload) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="file" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                            🔄 Ganti File (Opsional)
                        </label>
                        <div class="relative">
                            <input 
                                type="file" 
                                name="file" 
                                id="file" 
                                class="w-full px-4 py-3 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition"
                            >
                        </div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">💡 Biarkan kosong untuk tetap menggunakan file saat ini. Maksimal ukuran: 10 MB</p>
                        @error('file')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button 
                            type="submit" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition flex items-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                        <a 
                            href="{{ url()->previous() }}" 
                            class="px-6 py-2 bg-gray-300 dark:bg-gray-600 text-gray-900 dark:text-white rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 font-semibold transition"
                        >
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
