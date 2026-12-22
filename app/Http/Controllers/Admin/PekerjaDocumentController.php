<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pekerja;
use App\Models\PekerjaDocument;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PekerjaDocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function store(Request $request, $id)
    {
        $pekerja = Pekerja::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'category' => 'required|in:ktp,passport,sim,other',
            'title' => 'required_if:category,other|nullable|string|max:150',
            'notes' => 'nullable|string|max:500',
            'file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [
            'title.required_if' => 'Document name is required.',
            'file.required' => 'Please select a file to upload.',
            'file.mimes' => 'File must be JPG, PNG, WEBP, or PDF.',
            'file.max' => 'File size may not exceed 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $category = $request->input('category');
        $defaultTitles = [
            'ktp' => 'KTP',
            'passport' => 'Passport',
            'sim' => 'SIM (Driving License)',
        ];
        $title = trim((string) $request->input('title'));
        if ($title === '') {
            $title = $defaultTitles[$category] ?? 'Document';
        }

        $uploadedFile = $request->file('file');
        $mime = (string) $uploadedFile->getMimeType();
        $ext = strtolower((string) $uploadedFile->getClientOriginalExtension());
        $isImage = str_starts_with(strtolower($mime), 'image/') || in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);

        if ($isImage) {
            $storedPath = ImageUploadService::storeOptimized($uploadedFile, 'local', 'private/pekerja/documents', 1600, 84);
        } else {
            $fileName = Str::random(32) . '.' . ($ext ?: 'pdf');
            $storedPath = Storage::disk('local')->putFileAs('private/pekerja/documents', $uploadedFile, $fileName);
        }

        $fileSize = Storage::disk('local')->exists($storedPath)
            ? Storage::disk('local')->size($storedPath)
            : (int) $uploadedFile->getSize();

        // For primary single-slot categories (ktp, passport, sim), replace existing slot document cleanly
        if (in_array($category, ['ktp', 'passport', 'sim'], true)) {
            $existingDocs = PekerjaDocument::where('pekerja_id', $pekerja->id)
                ->where('category', $category)
                ->get();
            foreach ($existingDocs as $oldDoc) {
                if ($oldDoc->file_path && Storage::disk('local')->exists($oldDoc->file_path)) {
                    Storage::disk('local')->delete($oldDoc->file_path);
                }
                $oldDoc->delete();
            }
        }

        $admin = auth()->guard('admin')->user();
        $doc = PekerjaDocument::create([
            'pekerja_id' => $pekerja->id,
            'category' => $category,
            'title' => $title,
            'file_path' => $storedPath,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'mime_type' => $mime ?: ($isImage ? 'image/jpeg' : 'application/pdf'),
            'file_size' => $fileSize,
            'notes' => $request->filled('notes') ? trim((string) $request->input('notes')) : null,
            'uploaded_by' => $admin?->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded successfully.',
            'document' => $doc,
        ], 201);
    }

    public function show(Request $request, $id, $docId)
    {
        $pekerja = Pekerja::findOrFail($id);
        $admin = auth()->guard('admin')->user();
        if ($admin && $admin->isAdminIndonesia() && (int) $pekerja->created_by !== (int) $admin->id) {
            abort(403, 'Anda hanya dapat mengakses dokumen biodata yang Anda buat sendiri.');
        }

        $doc = PekerjaDocument::where('pekerja_id', $pekerja->id)->findOrFail($docId);

        if (!$doc->file_path || !Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'Document file not found.');
        }

        $fullPath = Storage::disk('local')->path($doc->file_path);
        $downloadName = $doc->original_name ?: (Str::slug($pekerja->kode_pekerja . '-' . $doc->title) . '.' . pathinfo($fullPath, PATHINFO_EXTENSION));

        if ($request->boolean('download')) {
            return response()->download($fullPath, $downloadName);
        }

        return response()->file($fullPath, [
            'Content-Type' => $doc->mime_type ?: 'application/octet-stream',
        ]);
    }

    public function destroy($id, $docId)
    {
        $pekerja = Pekerja::findOrFail($id);
        $doc = PekerjaDocument::where('pekerja_id', $pekerja->id)->findOrFail($docId);

        if ($doc->file_path && Storage::disk('local')->exists($doc->file_path)) {
            Storage::disk('local')->delete($doc->file_path);
        }

        $doc->delete();

        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully.',
        ]);
    }
}
