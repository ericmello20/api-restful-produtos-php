<?php
require_once 'RepositorioProduto.php';
require_once 'Produto.php';
class ProdutoService{
    public function __construct(
        private RepositorioProduto $rp
    ){}

    public function solicitarTodosProdutos():array{
        return $this->rp->obterTodos();
    }

    public function solicitarProdutoPorId(int $id):Produto|null{
        return $this->rp->obterPorId($id);
    }

    public function solicitarProdutosPorFiltroDeNome(string $filtro):array{
        return $this->rp->obterPorFiltroDeNome($filtro);
    }

    public function adicionarProduto(array $dados):void{
        $nome = htmlspecialchars($dados['nome'] ?? '');
        $preco = htmlspecialchars($dados['preco'] ?? 0.0);
        $p = new Produto(0, $nome, $preco);
        $this->rp->adicionar($p);
    }

    public function atualizarProduto(array $dados):bool{
        $id = htmlspecialchars($dados['id'] ?? 0);
        $nome = htmlspecialchars($dados['nome'] ?? '');
        $preco = htmlspecialchars($dados['preco'] ?? 0.0);
        $p = new Produto($id, $nome, $preco);
        return $this->rp->atualizar($p);
    }

    public function deletarProduto(int $id):bool{
        return $this->rp->deletar($id);
    }
}

?>
