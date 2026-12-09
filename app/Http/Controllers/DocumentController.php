<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documents = Document::query()->with('uploader')->latest()->paginate(20);

        return view('documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Document::class);

        return view('documents.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Document::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv', 'max:10240'],
        ]);

        $file = $request->file('file');
        $storedPath = $file->store('documents', 'public');

        Document::create([
            'uploader_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'stored_path' => $storedPath,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return redirect()->route('documents.index')->with('status', 'Document uploaded.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        $document->load('uploader');

        return view('documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        Gate::authorize('delete', $document);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($document->stored_path);
        $document->delete();

        return redirect()->route('documents.index')->with('status', 'Document deleted.');
    }

    public function download(Document $document)
    {
        Gate::authorize('view', $document);

        return \Illuminate\Support\Facades\Storage::disk('public')->download($document->stored_path, $document->original_name);
    }
}
