# API RESTful de Produtos

API RESTful desenvolvida em PHP para gerenciamento de produtos. O projeto permite cadastrar, listar, buscar, atualizar e remover produtos armazenados em um banco de dados MySQL.

## Tecnologias utilizadas

- PHP
- PDO
- MySQL
- JSON
- Arquitetura em camadas simples: Model, Service e Repository

## Descrição dos arquivos

### `index.php`

Arquivo principal da API. Ele recebe as requisições HTTP, identifica o método utilizado e direciona a chamada para o serviço responsável.

### `conexao.php`

Arquivo responsável por criar e retornar a conexão PDO com o banco de dados MySQL.

### `Produto.php`

Classe que representa a entidade Produto. Possui os atributos `id`, `nome` e `preco`, além de validações e serialização para JSON.

### `ProdutoService.php`

Camada de serviço da aplicação. Ela recebe os dados da API, cria objetos do tipo `Produto` e chama os métodos do repositório.

### `RepositorioProdutoEmBDR.php`

Implementação do repositório usando banco de dados relacional com PDO. Contém as operações de busca, cadastro, atualização e exclusão de produtos.

### `RepositorioException.php`

Classe de exceção personalizada utilizada para representar erros na camada de repositório.

### `produto.sql`

Script SQL responsável por criar o banco de dados, a tabela `produtos` e inserir alguns registros iniciais.

## Banco de dados

O projeto utiliza o banco de dados `web` e a tabela `produtos`.

Exemplo de estrutura da tabela:

```sql
CREATE DATABASE web;

USE web;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    preco DECIMAL(10, 2)
);
```

Exemplo de dados iniciais:

```sql
INSERT INTO produtos (nome, preco)
VALUES
    ('Pepsi 2L', 10.0),
    ('Biscoito Goiabinha', 4.40),
    ('Pipoca', 3.90);
```

## Como executar o projeto

1. Clone ou copie os arquivos do projeto para a pasta do servidor local.

   Exemplo usando XAMPP:

   ```text
   htdocs/api-produtos
   ```

2. Crie o banco de dados executando o script `produto.sql` no MySQL.

3. Verifique as configurações de conexão no arquivo `conexao.php`.

   Exemplo:

   ```php
   return new PDO('mysql:dbname=web;host=localhost;charset=utf8', 'root', '');
   ```

4. Inicie o Apache e o MySQL.

5. Acesse a API pela URL:

   ```text
   http://localhost/api-produtos/api/produtos
   ```

> Observação: a URL pode mudar de acordo com o nome da pasta onde o projeto foi colocado.

## Endpoints da API

### Listar todos os produtos

```http
GET /api/produtos
```

Retorna todos os produtos cadastrados.

Exemplo de resposta:

```json
[
  {
    "id": 1,
    "nome": "Pepsi 2L",
    "preco": 10.0
  },
  {
    "id": 2,
    "nome": "Biscoito Goiabinha",
    "preco": 4.4
  }
]
```

### Buscar produto por ID

```http
GET /api/produtos?id=1
```

Retorna um produto específico de acordo com o ID informado.

Exemplo de resposta:

```json
{
  "id": 1,
  "nome": "Pepsi 2L",
  "preco": 10.0
}
```

Caso o produto não seja encontrado:

```json
{
  "erro": "Produto não encontrado!"
}
```

### Buscar produtos por nome

```http
GET /api/produtos?nome=Pepsi
```

Retorna os produtos cujo nome contenha o texto informado.

Exemplo de resposta:

```json
[
  {
    "id": 1,
    "nome": "Pepsi 2L",
    "preco": 10.0
  }
]
```

### Cadastrar produto

```http
POST /api/produtos
```

Corpo da requisição:

```json
{
  "nome": "Coca-Cola 2L",
  "preco": 9.99
}
```

Resposta esperada:

```http
201 Created
```

### Atualizar produto

```http
PUT /api/produtos?id=1
```

Corpo da requisição:

```json
{
  "nome": "Pepsi 2L Atualizada",
  "preco": 11.50
}
```

Resposta esperada:

```http
200 OK
```

Caso o produto não seja encontrado:

```json
{
  "erro": "Produto não encontrado!"
}
```

### Deletar produto

```http
DELETE /api/produtos?id=1
```

Remove o produto com o ID informado.

Resposta esperada:

```http
204 No Content
```

Caso o produto não seja encontrado:

```json
{
  "erro": "Produto não encontrado!"
}
```

## Validações

A entidade `Produto` possui algumas validações:

- O nome deve ter pelo menos 1 caractere.
- O nome deve ter no máximo 100 caracteres.
- O preço deve ser maior que 0.
- O ID não pode ser negativo.

Quando alguma validação falha, a API retorna erro com status `400 Bad Request`.

## Exemplos de teste

### Cadastrar um produto com cURL

```bash
curl -X POST http://localhost/api-produtos/api/produtos \
-H "Content-Type: application/json" \
-d '{"nome":"Chocolate","preco":6.50}'
```

### Listar produtos

```bash
curl http://localhost/api-produtos/api/produtos
```

### Buscar por ID

```bash
curl http://localhost/api-produtos/api/produtos?id=1
```

### Atualizar produto

```bash
curl -X PUT http://localhost/api-produtos/api/produtos?id=1 \
-H "Content-Type: application/json" \
-d '{"nome":"Chocolate Atualizado","preco":7.00}'
```

### Deletar produto

```bash
curl -X DELETE http://localhost/api-produtos/api/produtos?id=1
```

## Tratamento de erros

A API retorna respostas em JSON para erros comuns.

Exemplo:

```json
{
  "erro": "Página não encontrada!"
}
```

Principais códigos utilizados:

- `200 OK`: requisição realizada com sucesso.
- `201 Created`: produto criado com sucesso.
- `204 No Content`: produto deletado com sucesso.
- `400 Bad Request`: dados inválidos ou ID obrigatório não informado.
- `404 Not Found`: produto ou rota não encontrada.
- `500 Internal Server Error`: erro interno ou erro no repositório.

## Autor

Projeto desenvolvido para estudo de API RESTful em PHP com MySQL.
