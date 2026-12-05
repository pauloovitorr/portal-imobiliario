<?php

namespace App\Services\Register;

use App\Events\UserRegistered;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class RegisteredUserService
{
    /**
     * @param  array<string, mixed>  $data
     *
     * @throws Throwable
     */
    public function createUser(array $data): User
    {
        try {
            return DB::transaction(function () use ($data): User {
                $normalizedEmail = mb_strtolower(trim((string) $data['email']));
                $normalizedPhone = preg_replace('/\D+/', '', (string) $data['telefone']);

                $user = User::create([
                    'name' => trim((string) $data['nome']),
                    'email' => $normalizedEmail,
                    'telefone' => $normalizedPhone,
                    'password' => $data['senha'],
                ]);

                DB::afterCommit(function () use ($user): void {
                    event(new UserRegistered($user));
                });

                return $user;

            });
        } catch (Throwable $exception) {
            Log::error('Erro ao cadastrar usuário.', [
                'email' => $data['email'] ?? null,
                'date' => now()->toDateTimeString(),
                'exception' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    public function generateEmailHash(string $email, ?int $minutes): string
    {

        if ($minutes === null) {
            $payload = json_encode([
                'email' => mb_strtolower(trim($email)),
            ], JSON_THROW_ON_ERROR);
        } else {
            $payload = json_encode([
                'email' => mb_strtolower(trim($email)),
                'expires_at' => now()->addMinutes($minutes)->timestamp,
            ], JSON_THROW_ON_ERROR);
        }

        return Crypt::encryptString($payload);
    }
}
