# Framechek — Comparador de Componentes de PC (AV1)

Sistema web completo de catálogo, comparação técnica lado a lado e gerenciamento (CRUD) de componentes de computador, desenvolvido com Front-end (HTML5 semântico, CSS3 e JavaScript vanilla) integrado ao Back-end (PHP com PDO) e banco de dados relacional MySQL/MariaDB.

---

## 1. Objetivo do Sistema

O **Framechek** foi projetado para auxiliar entusiastas e montadores de computadores a analisar e comparar peças de hardware (GPUs, CPUs, memórias RAM, fontes e placas-mãe). O sistema disponibiliza:

1. **Catálogo Geral**: listagem filtrada por categorias com fichas técnicas e testes de desempenho.
2. **Barra de Pesquisa Inteligente**: sugestões imediatas ao focar/digitar por nome, marca, modelo ou categoria.
3. **Comparador Lado a Lado**: seleção visual de exatamente dois componentes da mesma categoria, gerando matriz comparativa com destaque de melhor/pior métrica e benchmarks.
4. **Remoção Rápida de Seleção**: botões dedicados nos slots da barra de comparação para remoção individual ou total das peças selecionadas.
5. **Painel Administrativo (CRUD)**:
   - **Create**: cadastro de novos componentes com especificações dinâmicas e testes de performance.
   - **Read**: listagem administrativa com filtros e paginação lógica.
   - **Update**: edição completa dos registros com histórico de alterações (desfazer/restaurar).
   - **Delete**: exclusão com confirmação e integridade referencial em cascata (`CASCADE`).

---

## 2. Tecnologias Utilizadas

- **Front-end**: HTML5 semântico, CSS3 (variáveis, grid, flexbox, responsividade), JavaScript Vanilla (interação assíncrona, DOM e modais).
- **Back-end**: PHP 8.x estruturado com conexão segura via `PDO` (Prepared Statements).
- **Banco de Dados**: MySQL / MariaDB (InnoDB, chaves primárias e estrangeiras com integridade referencial).
- **Segurança**: proteção contra SQL Injection (consultas parametrizadas), proteção contra XSS (`htmlspecialchars`), validação estrita no servidor e tokens CSRF nas operações administrativas.

---

## 3. Estrutura do Projeto

```text
Framechek/
│
├── index.php                  # Página principal: catálogo, busca e comparação
├── adm.php                    # Painel administrativo: listagem e formulário CRUD
├── database.sql               # Script SQL completo de criação e população do banco
│
├── actions/
│   ├── create_component.php   # Ação de cadastro no banco
│   ├── update_component.php   # Ação de edição e atualização
│   └── delete_component.php   # Ação de exclusão segura
│
├── api/
│   └── components.php         # Endpoint JSON para consulta e busca de peças
│
├── assets/
│   ├── css/
│   │   └── style.css          # Folha de estilo completa e responsiva
│   └── js/
│       ├── adm.js             # Lógica interativa do painel administrativo
│       └── script.js          # Lógica do catálogo, busca e barra de comparação
│
├── config/
│   ├── database.php           # Conexão centralizada PDO com o MySQL
│   └── .env.example           # Variáveis de ambiente de exemplo
│
├── database/
│   └── framechek.sql          # Cópia do script SQL de inicialização
│
└── includes/
    ├── header.php             # Cabeçalho padrão do sistema
    ├── footer.php             # Rodapé padrão
    └── functions.php          # Funções utilitárias de negócio e formatação
```

---

## 4. Banco de Dados e Modelagem Relacional

O banco de dados relacional `framechek` é composto por 4 tabelas normalizadas com engine InnoDB:

1. **`categories`**: Armazena as categorias do sistema (`GPU`, `CPU`, `RAM`, `PSU`, `Motherboard`).
   - `id` (PK, INT AUTO_INCREMENT)
   - `name` (VARCHAR(50), UNIQUE)
2. **`components`**: Dados centrais dos componentes.
   - `id` (PK, INT AUTO_INCREMENT)
   - `category_id` (FK referenciando `categories(id)`)
   - `name`, `brand`, `model`, `price`, `description`, `created_at`
3. **`specifications`**: Especificações técnicas (relação 1:N com `components`).
   - `id` (PK, INT AUTO_INCREMENT)
   - `component_id` (FK referenciando `components(id)` com `ON DELETE CASCADE`)
   - `spec_name`, `spec_value`
4. **`performance_tests`**: Testes e benchmarks (relação 1:N com `components`).
   - `id` (PK, INT AUTO_INCREMENT)
   - `component_id` (FK referenciando `components(id)` com `ON DELETE CASCADE`)
   - `test_name`, `test_result`

---

## 5. Como Instalar e Executar o Projeto

### Pré-requisitos
- Servidor local Apache/PHP (como XAMPP, WampServer ou PHP CLI embutido) com extensão `pdo_mysql` habilitada.
- Servidor MySQL ou MariaDB ativo na porta 3306.

### Passo 1: Configurar o Banco de Dados
1. Abra o phpMyAdmin ou terminal MySQL e execute o script `database.sql`:
   ```bash
   mysql -u root -p < database.sql
   ```
2. O script criará o banco `framechek`, as 4 tabelas com integridade referencial e 12 componentes completos para testes.

### Passo 2: Configurar a Conexão
Verifique o arquivo `config/database.php` ou configure as variáveis de ambiente:
```php
DB_HOST = localhost
DB_NAME = framechek
DB_USER = root
DB_PASS = 
DB_PORT = 3306
```

### Passo 3: Iniciar o Servidor
Você pode executar o servidor embutido do PHP:
```bash
php -S localhost:8000
```
Ou colocar a pasta no `htdocs` do XAMPP (`http://localhost/Framechek`).

### Passo 4: Acessar a Aplicação
- **Catálogo e Comparação**: `http://localhost:8000/index.php` (ou `http://localhost/Framechek/`)
- **Painel Administrativo (CRUD)**: `http://localhost:8000/adm.php` (ou `http://localhost/Framechek/adm.php`)

---

## 6. Funcionalidades CRUD Implementadas

1. **Cadastrar (Create)**: Formulário em `adm.php` com validação de categoria, nome, modelo, marca, preço numérico, especificações dinâmicas e testes. Processado por `actions/create_component.php`.
2. **Consultar (Read)**: Exibição no catálogo com filtros por categoria e busca preditiva. Tabela administrativa em `adm.php` com visualização rápida de especificações.
3. **Editar (Update)**: Formulário preenchido automaticamente ao clicar em "Editar", permitindo alteração de dados e especificações, além de botão para desfazer modificações em tempo real. Processado por `actions/update_component.php`.
4. **Excluir (Delete)**: Modal de confirmação antes da exclusão. Processado por `actions/delete_component.php`, removendo o componente e todas as especificações e testes associados via cascata no MySQL.
