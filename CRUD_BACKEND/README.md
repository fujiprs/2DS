# CRUD_BACKEND - Sistema de Gerenciamento de Produtos

**Equipe:** IAN, VICTOR, EDUARDO

Sistema CRUD desenvolvido em **HTML, CSS, JavaScript, PHP e MariaDB** para gerenciamento de produtos (cadastrar, listar, editar, excluir e pesquisar).

## Tecnologias
- HTML5 / CSS3
- JavaScript (validação e confirmação)
- PHP 8+ (PDO)
- MariaDB / MySQL (XAMPP)

## Como instalar

1. Instale o **XAMPP** e inicie os serviços **Apache** e **MySQL**.
2. Copie a pasta `CRUD_BACKEND` para dentro de `C:/xampp/htdocs/`.
3. Abra o phpMyAdmin: `http://localhost/phpmyadmin`.
4. Importe o arquivo `database.sql` (cria o banco `db_produtos` e a tabela `produtos`).
5. Se necessário, ajuste usuário/senha em `config/conexao.php` (padrão XAMPP: usuário `root`, senha vazia).
6. Acesse no navegador: `http://localhost/CRUD_BACKEND/`

## Estrutura
```
CRUD_BACKEND/
├── config/conexao.php       # Conexão PDO com MariaDB
├── css/style.css            # Estilos
├── js/script.js             # Validação e confirmação
├── index.php                # Listagem + busca
├── cadastrar.php            # Formulário de cadastro
├── salvar.php               # INSERT
├── editar.php               # Formulário de edição
├── atualizar.php            # UPDATE
├── excluir.php              # DELETE
└── database.sql             # Script do banco de dados
```

## Funcionalidades
- [x] Cadastrar produto
- [x] Listar produtos em tabela
- [x] Editar produto
- [x] Excluir produto (com `confirm()` JS)
- [x] Pesquisar por nome ou categoria
