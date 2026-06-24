<?php
require_once 'RepositorioProduto.php';
require_once 'RepositorioException.php';
require_once 'Produto.php';
class RepositorioProdutoEmBDR implements RepositorioProduto{
    public function __construct(private PDO $pdo){}
    public function obterTodos():array{
        try{
            $stmt = $this->pdo->prepare('SELECT * FROM produtos');
            $stmt->execute([]);
            $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $produtos = [];
            foreach($registros as $r){
                $produtos []= new Produto($r['id'], $r['nome'], $r['preco']); 
            }
            return $produtos;
        }catch(PDOException $ex){
            throw new RepositorioException('Erro ao obter todos os produtos');
        }
    }
    public function obterPorId(int $id):Produto|null{
        try{
            $stmt = $this->pdo->prepare('SELECT * FROM produtos WHERE id = ?');
            $stmt->execute([$id]);
            if($stmt->rowCount() < 1) return null;
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            $produto = new Produto($r['id'], $r['nome'], $r['preco']);
            return $produto;
        }catch(PDOException $ex){
            throw new RepositorioException('Erro ao obter produto por id');
        }
    }
    public function obterPorFiltroDeNome(string $filtro):array{
        try{
            $stmt = $this->pdo->prepare('SELECT * FROM produtos WHERE nome LIKE ?');
            $stmt->execute(["%$filtro%"]);
            $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $produtos = [];
            foreach($registros as $r){
                $produtos []= new Produto($r['id'], $r['nome'], $r['preco']);
            }
            return $produtos;
        }catch(PDOException $ex){
            throw new RepositorioException('Erro ao obter produtos por filtro');
        }
    }
    public function atualizar(Produto $p):bool{
        try{
            $stmt = $this->pdo->prepare('UPDATE produtos SET nome = ?, preco = ? WHERE id = ?');
            $stmt->execute([$p->getNome(), $p->getPreco(), $p->getId()]);
            return $stmt->rowCount() > 0;
        }catch(PDOException $ex){
            throw new RepositorioException('Erro ao atualizar produto');
        }
    }
    public function adicionar(Produto $p):void{
        try{
            $stmt = $this->pdo->prepare('INSERT INTO produtos(nome, preco) VALUES(?, ?)');
            $stmt->execute([$p->getNome(), $p->getPreco()]);
            $ultimoId = (int)$this->pdo->lastInsertId();
            $p->setId($ultimoId);
        }catch(PDOException $ex){
            throw new RepositorioException('Erro ao adicionar produto');
        }
    }
    public function deletar(int $id):bool{
        try{
            $stmt = $this->pdo->prepare('DELETE FROM produtos WHERE id = ?');
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        }catch(PDOException $ex){
            throw new RepositorioException('Erro ao deletar produto');
        }
    }
}