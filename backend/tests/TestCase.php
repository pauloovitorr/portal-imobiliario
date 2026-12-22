<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/*
|--------------------------------------------------------------------------
| Classe base dos testes
|--------------------------------------------------------------------------
|
| Aqui defino a classe base utilizada pelos meus testes de Feature,
| conforme a configuração realizada no arquivo Pest.php.
|
| Por meio da herança do TestCase do Laravel, tenho acesso aos recursos
| de requisições HTTP, autenticação, banco de dados, sessão, manipulação
| de tempo, entre outros.
|
| O Laravel também é responsável por inicializar a aplicação antes de
| cada teste através do método setUp() e realizar a limpeza do ambiente
| ao final através do método tearDown().
|
| Posso utilizar esta classe para implementar comportamentos que sejam
| compartilhados entre os meus testes de Feature.
|
| Caso precise sobrescrever os métodos setUp() ou tearDown(), devo
| preservar a execução dos respectivos métodos da classe pai.
|
*/

abstract class TestCase extends BaseTestCase
{
    //
}