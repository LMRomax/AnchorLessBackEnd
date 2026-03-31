<?php

namespace App\Http\Controllers\API;

use App\Enums\FileCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\UploadFileRequest;
use App\Http\Resources\FileResource;
use App\Models\File;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    /**
     * GET /api/files
     *
     * Returns files grouped by category.
     * Grouping happens server-side — the frontend only has to render,
     * not to process. This matches AnchorLess's pattern of keeping
     * the front as a pure display layer.
     */
    public function index(): JsonResponse
    {
        $files = File::orderByDesc('created_at')->get()->groupBy('category');

        $grouped = collect(FileCategory::cases())->mapWithKeys(function (FileCategory $category) use ($files) {
            return [
                $category->value => [
                    'label' => $category->label(),
                    'files' => FileResource::collection(
                        $files->get($category->value, collect())
                    ),
                ],
            ];
        });

        return response()->json([
            'data' => $grouped,
            'categories' => FileCategory::options(),
        ]);
    }

    /**
     * POST /api/files
     *
     * Validates, stores the file on disk, persists metadata in DB.
     * Using storePublicly() so the file is accessible via the public symlink
     * without exposing the full storage path.
     */
    public function store(UploadFileRequest $request): JsonResponse
    {
        try {
            $file = $request->file('file');
            $storedName = $file->hashName(); // unique name, avoids collisions
            $path = $file->storePubliclyAs('files', $storedName, 'public');

            $dossierFile = File::create([
                'original_name' => $file->getClientOriginalName(),
                'stored_name' => $storedName,
                'path' => $path,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'category' => $request->input('category'),
            ]);

            return response()->json([
                'message' => 'File uploaded successfully.',
                'data' => new FileResource($dossierFile),
            ], 201);
        } catch (\Throwable $e) {
            \Log::error('File upload failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Upload failed.',
            ], 500);
        }
    }

    /**
     * DELETE /api/files/{id}
     *
     * Deletes the physical file first, then the DB record.
     * Order matters: if the DB delete fails, we'd rather have an orphan
     * record (fixable) than an orphan file (storage leak, no reference).
     */
    public function destroy(File $file): JsonResponse
    {
        try {
            if ($file->path) {
                Storage::disk('public')->delete($file->path);
            }

            $file->delete();

            return response()->json([
                'message' => 'File deleted successfully.',
            ]);
        } catch (\Throwable $e) {
            \Log::error('File deletion failed', [
                'file_id' => $file->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Deletion failed.',
            ], 500);
        }
    }
}
