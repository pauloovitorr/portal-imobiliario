<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $id, string $hash)
    {
        $nuxtUrl = rtrim((string) env('FRONTEND_URL', 'http://localhost:3000'), '/');
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->away("{$nuxtUrl}/email-verificado?status=invalid");
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->away("{$nuxtUrl}/email-verificado?status=already_verified");
        }

        $user->markEmailAsVerified();

        return redirect()->away("{$nuxtUrl}/email-verificado?status=success");
    }
}