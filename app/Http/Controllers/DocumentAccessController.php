<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentAccessController extends Controller
{
    /**
     * Safely stream a private admission document with role & ownership authorization checks.
     *
     * @param  Request  $request
     * @param  ApplicationDocument  $document
     * @return BinaryFileResponse
     */
    public function viewDocument(Request $request, ApplicationDocument $document): \Symfony\Component\HttpFoundation\Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Silakan login terlebih dahulu untuk mengakses dokumen ini.');
        }

        // Ownership and role check
        $application = $document->application;
        $isOwner = $application && (int) $application->user_id === (int) $user->id;
        $isAdmin = $user->hasRole('admin') || $user->role === 'admin';

        if (! $isAdmin && ! $isOwner) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk melihat dokumen ini.');
        }

        if (empty($document->file_path)) {
            abort(404, 'File dokumen tidak tercatat dalam sistem.');
        }

        $disk = null;
        if (Storage::disk('local')->exists($document->file_path)) {
            $disk = Storage::disk('local');
        } elseif (Storage::disk('public')->exists($document->file_path)) {
            $disk = Storage::disk('public');
        }

        if (! $disk) {
            abort(404, 'File fisik dokumen tidak ditemukan di penyimpanan server.');
        }

        $safeName = $document->original_name ?: basename($document->file_path);
        $mimeType = $disk->mimeType($document->file_path) ?: 'application/octet-stream';

        return $disk->response($document->file_path, $safeName, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.addslashes($safeName).'"',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }
}
