<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Document;
use App\Services\CaseWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function createSignedUpload(CaseModel $case)
    {
        $expiresAt = now()->addMinutes(15);

        return response()->json([
            'url' => URL::temporarySignedRoute('documents.store', $expiresAt, ['case' => $case->id]),
            'expires_at' => $expiresAt->toIso8601String(),
        ]);
    }

    public function store(Request $request, CaseModel $case, CaseWorkflowService $workflow)
    {
        $data = $request->validate([
            'document' => ['required', 'file', 'max:10240'],
            'category' => ['required', 'string', 'max:64'],
            'pages' => ['nullable', 'integer', 'min:1'],
        ]);

        $file = $data['document'];
        $extension = $file->getClientOriginalExtension();
        $filename = (string) Str::uuid().($extension ? '.'.$extension : '');
        $path = $file->storeAs("documents/{$case->id}", $filename, 'local');

        $category = strtolower(trim($data['category']));

        $pages = $data['pages'] ?? 1;

        Document::create([
            'id' => (string) Str::uuid(),
            'case_id' => $case->id,
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'storage_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'category' => $category,
            'pages' => $pages,
            'size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
            'meta' => [
                'pages' => $pages,
            ],
        ]);

        $workflow->recordEvent($case, 'document_uploaded', null, null, 'Document uploaded.', [
            'filename' => $filename,
            'category' => $category,
        ], $request->user());

        return back()->with('status', 'Document uploaded.');
    }
}
