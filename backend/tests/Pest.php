<?php

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\BancoDeTeste;

/*
|--------------------------------------------------------------------------
| Configuração dos testes
|--------------------------------------------------------------------------
|
| Aqui defino as configurações compartilhadas entre os testes.
|
| extend() -> Defino de qual classe meus testes vão herdar os recursos.
| Ao utilizar o TestCase do Laravel, tenho acesso aos métodos getJson(),
| postJson(), actingAs(), assertDatabaseHas(), entre outros.
|
| use() -> Permite adicionar Traits aos meus testes. Nesse caso, o
| RefreshDatabase é responsável por auxiliar no isolamento do banco
| de dados, evitando que um teste interfira nos resultados de outro.
|
| in() -> Defino em quais pastas essas configurações serão aplicadas,
| incluindo suas respectivas subpastas.
|
| Mantenho os testes da pasta Unit fora dessa configuração para que
| possam executar de forma independente, sem inicializar o Laravel.
|
*/

pest()->extend(TestCase::class)
    // ->use(RefreshDatabase::class)
    ->use(BancoDeTeste::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations personalizadas
|--------------------------------------------------------------------------
|
| Aqui posso criar minhas próprias verificações, permitindo reutilizar
| validações recorrentes e melhorar a legibilidade dos meus testes.
|
| Exemplo de utilização:
|
| expect(1)->toBeOne();
|
| Equivalente a:
|
| expect(1)->toBe(1);
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Funções auxiliares
|--------------------------------------------------------------------------
|
| Aqui posso criar funções globais para reutilizar em diferentes testes,
| evitando a duplicação de código.
|
| Posso utilizar essas funções para preparar dados, montar payloads ou
| executar operações recorrentes durante os testes.
|
| Devo evitar adicionar funções muito específicas de uma funcionalidade,
| mantendo aqui apenas aquelas que fazem sentido compartilhar.
|
*/

function something()
{
    // ...
}