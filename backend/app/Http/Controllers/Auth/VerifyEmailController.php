<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class VerifyEmailController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function verifyEmail(Request $request, string $id, string $hash)
    {
        $nuxtUrl = rtrim((string) env('FRONTEND_URL', 'http://localhost:3000'), '/');
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->away("{$nuxtUrl}/email-verificado?status=invalido");
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->away("{$nuxtUrl}/email-verificado?status=verificado");
        }

        $user->markEmailAsVerified();

        return redirect()->away("{$nuxtUrl}/email-verificado?status=success");
    }

    public function verifyEmailnotice(Request $request, string $hash)
    {
        try {
            $decrypted = Crypt::decryptString($hash);
            $data = json_decode($decrypted, true, 512, JSON_THROW_ON_ERROR);
        } catch (DecryptException|\JsonException) {
            return ['valido' => false, 'motivo' => 'hash invalido'];
        }

        $email = $data['email'] ?? null;
        $expiresAt = $data['expires_at'] ?? null;

        if (!is_string($email) || !is_int($expiresAt)) {
            return ['valido' => false, 'motivo' => 'payload mal formado'];
        }

        if (now()->timestamp > $expiresAt) {
            return ['valido' => false, 'motivo' => 'expirado'];
        }

        return [
            'valido' => true,
            'email' => $email,
            'expires_at' => $expiresAt,
        ];
    }
}
