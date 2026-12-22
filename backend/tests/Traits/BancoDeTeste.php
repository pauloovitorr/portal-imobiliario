<?php

namespace Tests\Traits;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

trait BancoDeTeste
{
    // Utilizo a Trait original do Laravel.
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | Proteção do banco de testes
    |--------------------------------------------------------------------------
    |
    | Sobrescrevo o Hook original do RefreshDatabase para validar a conexão
    | antes que o Laravel execute as migrations.
    |
    */

    protected function beforeRefreshingDatabase(): void
    {
        // Verifico se estou no ambiente de testes.
        if (! app()->environment('testing')) {
            throw new RuntimeException('Ambiente inválido para testes.');
        }

        // Impedo a utilização de configurações armazenadas em cache.
        if (app()->configurationIsCached()) {
            throw new RuntimeException('Execute php artisan config:clear.');
        }

        // Recupero as configurações da conexão MySQL.
        $mysql = config('database.connections.mysql');

        // Verifico se a conexão corresponde ao meu banco de testes.
        if (
            config('database.default') !== 'mysql'
            || $mysql['driver'] !== 'mysql'
            || $mysql['host'] !== '127.0.0.1'
            || (string) $mysql['port'] !== '3306'
            || $mysql['database'] !== 'meulugar_testing'
            || ! empty($mysql['url'])
            || ! empty($mysql['unix_socket'])
            || isset($mysql['read'])
            || isset($mysql['write'])
        ) {
            throw new RuntimeException('Conexão de testes não autorizada.');
        }

        // Confirmo diretamente no MySQL qual banco está selecionado.
        $banco = DB::connection('mysql')
            ->getPdo()
            ->query('SELECT DATABASE()')
            ->fetchColumn();

        if ($banco !== 'meulugar_testing') {
            throw new RuntimeException('Banco de dados incorreto.');
        }
    }
}