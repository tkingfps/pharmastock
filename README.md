# PharmaStock - Controle de Estoque Farmaceutico

Projeto Acadêmico para gerenciamento de estoque de farmácias, atendendo requisitos da Portaria 344/98 e conformidade Anvisa.

## Tecnologias Utilizadas
* Backend: PHP (PDO)
* Banco de Dados: MySQL
* Frontend: HTML5, CSS (Tailwind CSS), Vanilla JS

## Como Rodar o Projeto com o XAMPP
1. Baixe e instale o XAMPP ou WampServer.
2. Cole a pasta deste projeto dentro do diretorio htdocs (geralmente em C:/xampp/htdocs/pharma-stock).
3. Abra o phpMyAdmin (acessando http://localhost/phpmyadmin).
4. Crie uma base de dados com o nome "pharma_stock".
5. Va na aba "Importar" e carregue o arquivo "banco.sql".
6. Abra seu navegador e acesse: http://localhost/pharma-stock/.

## Estrutura de Entregas no GitHub
* api/ - Contém as rotas em PHP que agem como API REST.
* config/ - Contém conexao.php para conexao com banco.
* js/ - Contém a lógica JavaScript de consumo de API.
* index.php - Tela principal integrada.
* banco.sql - Estrutura de tabelas.