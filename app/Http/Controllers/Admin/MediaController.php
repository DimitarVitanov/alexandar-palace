<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PublicAsset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Single image upload endpoint used by the admin ImagePicker component.
 *
 * POST /admin/media/upload  (multipart: file)
 * -> 201 {"path": "uploads/2026/12/lobby-a1b2c3.webp", "url": "https://host/assets/paradise/uploads/2026/12/lobby-a1b2c3.webp"}
 *
 * The returned `path` is what forms store; the public site renders it as /assets/paradise/<path>.
 */
class MediaController extends Controller
{
    public const DISK = 'paradise';

    public const MAX_KILOBYTES = 8192;

    public function upload(Request $request): JsonResponse
    {
        // Validated manually so errors are always JSON (bootstrap/app.php only renders
        // JSON exceptions for api/* routes; a redirect would break the picker's fetch()).
        $validator = Validator::make($request->all(), [
            'file' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp,gif,avif',
                'max:'.self::MAX_KILOBYTES,
            ],
        ], [
            'file.max' => 'The image may not be larger than '.(self::MAX_KILOBYTES / 1024).' MB.',
            'file.image' => 'The file must be an image (JPG, PNG, WebP, GIF or AVIF).',
            'file.mimes' => 'The file must be an image (JPG, PNG, WebP, GIF or AVIF).',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $file = $request->file('file');
        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $base = Str::limit($base, 60, '');
        $directory = 'uploads/'.now()->format('Y/m');
        $name = $base.'-'.Str::lower(Str::random(6)).'.'.$extension;

        $path = Storage::disk(self::DISK)->putFileAs($directory, $file, $name);

        return response()->json([
            'path' => $path,
            'url' => PublicAsset::url($path),
            'size' => $file->getSize(),
        ], 201);
    }
}
