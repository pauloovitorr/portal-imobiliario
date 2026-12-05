<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class VerifyEmailController extends Controller
{
    /**
     * Handle the incoming request.
     */

    // Marco o e-mail como verificado e retorno um json com o status da operação
    public function verifyEmail(Request $request, string $id, string $hash): JsonResponse
    {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return response()->json([
                'message' => 'O link de verificação de e-mail é inválido.',
                'code' => 'INVALID_VERIFICATION_HASH',
                'status' => 'invalido',
            ], 422);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Este e-mail já foi verificado.',
                'code' => 'EMAIL_ALREADY_VERIFIED',
                'status' => 'verificado',
            ], 200);
        }

        if ($user->markEmailAsVerified()) {
            return response()->json([
                'message' => 'E-mail verificado com sucesso.',
                'code' => 'EMAIL_VERIFIED',
                'status' => 'success',
            ], 200);
        }

        return response()->json([
            'message' => 'Não foi possível verificar o e-mail.',
            'code' => 'EMAIL_VERIFICATION_FAILED',
            'status' => 'erro',
        ], 500);
    }

    // Verifico se o hash é válido e retorno um json com o status da operação
    public function verifyEmailnotice(Request $request, string $hash): JsonResponse
    {
        try {
            $decrypted = Crypt::decryptString($hash);
            $data = json_decode($decrypted, true, 512, JSON_THROW_ON_ERROR);
        } catch (DecryptException|\JsonException) {
            return response()->json([
                'valido' => false,
                'motivo' => 'hash invalido',
            ], 422);
        }

        $email = $data['email'] ?? null;
        $expiresAt = $data['expires_at'] ?? null;

        $user = User::where('email', $email)->first();
        $jaVerificado = $user !== null && $user->hasVerifiedEmail();

        if (! is_string($email) || ! is_int($expiresAt)) {
            return response()->json([
                'valido' => false,
                'motivo' => 'payload mal formado',
            ], 422);
        }

        // Mesmo se a URL já tiver expirado, ainda podemos verificar se o usuário já verificou o e-mail e informo o frontend
        if (now()->timestamp > $expiresAt) {
            return response()->json([
                'valido' => false,
                'motivo' => 'expirado',
                'verificado' => $jaVerificado,
            ], 422);
        }

        return response()->json([
            'valido' => true,
            'email' => $email,
            'expires_at' => $expiresAt,
            'verificado' => $jaVerificado,
        ], 200);
    }
}
