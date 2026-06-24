<?php

require_once 'conexao.php';
require_once 'RepositorioException.php';
require_once 'ProdutoService.php';
require_once 'Produto.php';
require_once 'RepositorioProdutoEmBDR.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$url = trim($_SERVER['REQUEST_URI'],'/');

header('Content-Type: application/json');

try{
    $pdo = getConexaoPDO();
    $produtoService = new ProdutoService(
        new RepositorioProdutoEmBDR($pdo)
    );
}catch(Exception $ex){
    http_response_code(500);
    die(json_encode(['erro'=>$ex->getMessage()]));
}
    
//buscar por filtro
if($metodo === 'GET' && str_starts_with($url, 'api/produtos') && isset($_GET['nome']) && $_GET['nome'] !== ''){
    $filtro = $_GET['nome'];
    try{
        $produtos = $produtoService->solicitarProdutosPorFiltroDeNome((string)$filtro);
    }catch(DomainException $ex){
        http_response_code(400); // bad request
        die(json_encode(['erro'=>$ex->getMessage()]));
    }catch(RepositorioException $ex){
        http_response_code(500);
        die(json_encode(['erro'=>$ex->getMessage()]));
    }
    $conteudo = json_encode($produtos);
    http_response_code(200);
    header('Content-Length: '. strlen($conteudo));
    echo $conteudo;
}
//buscar por id
else if($metodo === 'GET' && str_starts_with($url, 'api/produtos') && isset($_GET['id']) && $_GET !== ''){
    $id = $_GET['id'];
    try{
        $produto = $produtoService->solicitarProdutoPorId((int)$id);
        if($produto === null){
            http_response_code(404);
            die(json_encode(['erro'=>'Produto não encontrado!']));
        }
    }catch(DomainException $ex){
        http_response_code(400); // bad request
        die(json_encode(['erro'=>$ex->getMessage()]));
    }catch(RepositorioException $ex){
        http_response_code(500);
        die(json_encode(['erro'=>$ex->getMessage()]));
    }
    $conteudo = json_encode($produto);
    http_response_code(200);
    header('Content-Length: '. strlen($conteudo));
    echo $conteudo;
}
//buscar todos
else if($metodo === 'GET' && $url === 'api/produtos'){
    try{
        $produtos = $produtoService->solicitarTodosProdutos();
    }catch(DomainException $ex){
        http_response_code(400); // bad request
        die(json_encode(['erro'=>$ex->getMessage()]));
    }catch(RepositorioException $ex){
        http_response_code(500);
        die(json_encode(['erro'=>$ex->getMessage()]));
    }
    $conteudo = json_encode($produtos);
    http_response_code(200);
    header('Content-Length: '. strlen($conteudo));
    echo $conteudo;
}
//adicionar
else if($metodo === 'POST' && $url === 'api/produtos'){
    $conteudo = json_decode(file_get_contents('php://input'), true);
    try{
        $produtoService->adicionarProduto($conteudo);
        http_response_code(201);
    }catch(DomainException $ex){
        http_response_code(400); // bad request
        die(json_encode(['erro'=>$ex->getMessage()]));
    }catch(RepositorioException $ex){
        http_response_code(500);
        die(json_encode(['erro'=>$ex->getMessage()]));
    }
}
//atualizar
else if($metodo === 'PUT' && str_starts_with($url, 'api/produtos')){
    
    if(!isset($_GET['id'])){
        http_response_code(400);
        die(json_encode(['erro' => 'ID é obrigatório']));
    }

    $id = (int)$_GET['id'];
    $conteudo = json_decode(file_get_contents('php://input'), true);
    $conteudo['id'] = $id; // adiciona um campo id com o id na requisição
    try{
        $alterou = $produtoService->atualizarProduto($conteudo);
        if(!$alterou){
            http_response_code(404);
            die(json_encode(['erro'=>'Produto não encontrado!']));
        }
        http_response_code(200);
    }catch(DomainException $ex){
        http_response_code(400); // bad request
        die(json_encode(['erro'=>$ex->getMessage()]));
    }catch(RepositorioException $ex){
        http_response_code(500);
        die(json_encode(['erro'=>$ex->getMessage()]));
    }
}
//deletar
else if($metodo === 'DELETE' && str_starts_with($url, 'api/produtos')){
    
    if(!isset($_GET['id'])){
        http_response_code(400);
        die(json_encode(['erro' => 'ID é obrigatório']));
    }

    $id = $_GET['id'];
        try{
        $deletou = $produtoService->deletarProduto((int)$id);
        if(!$deletou){
            http_response_code(404);
            die(json_encode(['erro'=>'Produto não encontrado!']));
        }
        http_response_code(204);
    }catch(DomainException $ex){
        http_response_code(400); // bad request
        die(json_encode(['erro'=>$ex->getMessage()]));
    }catch(RepositorioException $ex){
        http_response_code(500);
        die(json_encode(['erro'=>$ex->getMessage()]));
    }
}
else{
    http_response_code(404);
    die(json_encode(['erro'=>'Página não encontrada!']));
}
