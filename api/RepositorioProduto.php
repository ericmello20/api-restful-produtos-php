<?php

interface RepositorioProduto{
    /**
     * Summary of obterTodos
     * @return Produto[]
     */
    public function obterTodos():array;
    /**
     * Summary of obterPorId
     * @param int $id
     * @return Produto|null
     */
    public function obterPorId(int $id):Produto|null;
    /**
     * Summary of obterPorFiltroDeNome
     * @param string $filtro
     * @return Produto[]
     */
    public function obterPorFiltroDeNome(string $filtro):array;
    /**
     * Summary of atualizar
     * @param Produto $p
     * @return bool
     */
    public function atualizar(Produto $p):bool;
    /**
     * Summary of adicionar
     * @param Produto $p
     * @return void
     */
    public function adicionar(Produto $p):void;
    /**
     * Summary of deletar
     * @param int $id
     * @return bool
     */
    public function deletar(int $id):bool;
}