<?php

class Produto implements JsonSerializable{
    const MAX_CARACTERES = 100;
    const MIN_CARACTERES = 1;
    const PRECO_MIN = 0;
    public function __construct(
        private int $id = 0,
        private string $nome = '',
        private float $preco = 0.0
    ){
        $this->validar();
    }


    public function validar(){
        $tamanho = mb_strlen($this->nome);

        if($tamanho > self::MAX_CARACTERES){
            throw new DomainException('Nome deve conter até '. self::MAX_CARACTERES . ' caracteres');
        }

        if($tamanho < self::MIN_CARACTERES){
            throw new DomainException('Nome deve conter pelo menos '. self::MIN_CARACTERES . ' caracteres');
        }

        if($this->preco <= self::PRECO_MIN){
            throw new DomainException('Preço deve ser valor superior a 0');
        }

        if($this->id < 0){
            throw new DomainException('Id inválido');
        }
    }

    public function getId():int{
        return $this->id;
    }
    public function getNome():string{
        return $this->nome;
    }
    public function getPreco():float{
        return $this->preco;
    }

    public function setId(int $id){
        $this->id = $id;
    }
    
    public function jsonSerialize(): mixed {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'preco' => $this->preco
        ];
    }

}


?>