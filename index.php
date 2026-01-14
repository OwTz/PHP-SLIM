<?php 

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

#IMPORTAR BIBLIOTECA
require_once 'vendor/autoload.php';
 
# configuração de error handler

$configuration = [
    'settings' => [
        'displayErrorDetails' => true,
    ],
];
$configuration = new \Slim\Container($configuration);

# criação do servidor da API 
$app = new \Slim\App($configuration);

#definição das rotas
$app->get('/hello', function (Request $request,Response $response,array $args) {
    return $response->getBody()->write("Olá, esta página está funcionando");
});


$app->get('/produtos', function(Request $request,Response $response,array $args){
    $limit = $request->getQueryParams()['limit'] ?? 10;

    return  $response->getBody()->write("Lista de produtos. Limite: " . $limit);
});

# adicionar novo produto 
$app->post('/produtos', function(Request $request,Response $response,array $args){
    $body = $request->getParsedBody();
    $nome = $body['nome'] ?? 'não informado';
    $preco = $body['preco'] ?? 'não informado';
    return  $response->getBody()->write("Cadastrar produto: " . $nome . " - Preço: " . $preco);
});

#iniciar o servidor
$app->run();






