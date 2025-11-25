<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    // list uploads (for index page)
    public function index()
    {
        $uploads = Upload::when(!auth()->user()->isAdmin(), function ($q) {
                return $q->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(15);

        return view('uploads.index', compact('uploads'));
    }

    // show create form
    public function create()
    {
        return view('uploads.create');
    }

    public function edit(Upload $upload)
    {
        return view('uploads.edit', compact('upload'));
    }

    public function update(Request $request, Upload $upload)
    {
        $request->validate([
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('file')) {
            // delete old file
            Storage::disk('public')->delete($upload->filepath);

            $path = $request->file('file')->store('uploads', 'public');
            $filename = $request->file('file')->getClientOriginalName();

            $upload->update([
                'filename' => $filename,
                'filepath' => $path,
                'mime_type' => $request->file('file')->getClientMimeType(),
                'size' => $request->file('file')->getSize(),
            ]);
        }

        return redirect()->route('uploads.index')->with('success', 'File berhasil diperbarui!');
    }

    public function destroy(Upload $upload)
    {
        if ($upload->user_id != auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}