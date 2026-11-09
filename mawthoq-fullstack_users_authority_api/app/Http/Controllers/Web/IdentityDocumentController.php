<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Chapter 16.4: identity images never sit in the public web root. They are
 * streamed only to the account owner or to an authority reviewer.
 */
final class IdentityDocumentController extends Controller
{
    public function show(Request $request, User $user): BinaryFileResponse
    {
        $viewer = $request->user();

        abort_if($viewer === null, 403);
        abort_unless($viewer->isAuthorityAdmin() || $viewer->is($user), 403);
        abort_if($user->id_document_path === null, 404);

        $path = Storage::disk('local')->path($user->id_document_path);

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
