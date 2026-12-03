# Framechek — Comparador de Componentes de PC

Aplicação web para **catalogar, pesquisar e comparar lado a lado** componentes de computador (placas de vídeo, processadores, memórias RAM, fontes e placas-mãe), com um painel administrativo para gerenciar o catálogo (CRUD).

Feito com **PHP 8 (PDO)**, **MySQL/MariaDB**, **HTML5**, **CSS3** e **JavaScript puro** (sem frameworks e sem dependências externas).

---

## Sumário

- [Funcionalidades](#funcionalidades)
- [Tecnologias](#tecnologias)
- [Estrutura do projeto](#estrutura-do-projeto)
- [Banco de dados](#banco-de-dados)
- [Instalação](#instalação)
- [Configuração](#configuração)
- [Como usar](#como-usar)
- [API JSON](#api-json)
- [Segurança](#segurança)
- [Limitações conhecidas](#limitações-conhecidas)

---

## Funcionalidades

### Catálogo e comparação (`index.php`)

- Listagem de componentes por categoria (GPU, CPU, RAM, PSU e Placa-mãe), com abas de filtro.
- Ficha detalhada de cada peça (especificações, testes de desempenho e preço em R$).
- Busca com sugestões por nome, marca ou modelo.
- Seleção de **dois componentes da mesma categoria** para comparar; a tentativa de misturar categorias é bloqueada com um aviso.
- Barra de comparação com botões para remover um slot ou limpar a seleção. A seleção é mantida durante a sessão do navegador (`sessionStorage`).
- Tela de comparação lado a lado: especificações em linhas, destacando em **melhor/pior** os valores numéricos diferentes (o maior valor é marcado como "melhor"), seguida dos testes de desempenho.

### Painel administrativo (`adm.php`)

- **Create**: cadastro de componente com categoria, marca, nome, modelo/SKU, preço, descrição, além de especificações e testes de desempenho dinâmicos (linhas adicionadas/removidas no formulário).
- **Read**: tabela com todos os componentes e filtro em tempo real por nome, marca ou modelo.
- **Update**: formulário pré-preenchido; ao salvar, as especificações e os testes são regravados com o conteúdo do formulário.
- **Delete**: exclusão com confirmação; especificações e testes são removidos em cascata pelo banco.
- **Desfazer** (botão ou `Ctrl/Cmd + Z`) no formulário: reverte, no navegador e antes de salvar, a adição ou remoção de linhas e a edição de campos.

---

## Tecnologias

| Camada | Tecnologia |
| --- | --- |
| Front-end | HTML5, CSS3 (variáveis, grid, flexbox), JavaScript vanilla |
| Back-end | PHP 8.x (usa `str_starts_with`/`str_contains`), PDO com prepared statements |
| Banco de dados | MySQL / MariaDB (InnoDB, utf8mb4) |

---

## Estrutura do projeto

```text
Framechek/
├── index.php                 # Catálogo, busca, detalhes e comparação
├── adm.php                   # Painel administrativo (listagem + formulário)
├── database.sql              # Criação e população do banco
│
├── actions/
│   ├── create_component.php  # Cadastro (POST)
│   ├── update_component.php  # Edição (POST)
│   └── delete_component.php  # Exclusão (POST)
│
├── api/
│   └── components.php        # Endpoint JSON de consulta
│
├── assets/
│   ├── css/style.css         # Estilos e responsividade
│   └── js/
│       ├── script.js         # Catálogo, busca e barra de comparação
│       └── adm.js            # Formulário dinâmico, filtro e desfazer
│
├── config/
│   ├── database.php          # Conexão PDO e leitura do .env
│   └── .env.example          # Modelo de variáveis de ambiente
│
├── database/
│   └── framechek.sql         # Cópia idêntica de database.sql
│
└── includes/
    ├── header.php            # Cabeçalho e início da sessão
    ├── footer.php            # Rodapé
    └── functions.php         # Consultas, formatação, CSRF e utilitários
```

---

## Banco de dados

Banco `framechek` com 4 tabelas InnoDB:

```text
categories 1 ──< components 1 ──< specifications
                            1 ──< performance_tests
```

| Tabela | Campos principais |
| --- | --- |
| `categories` | `id`, `name` (único): `GPU`, `CPU`, `RAM`, `PSU`, `Motherboard` |
| `components` | `id`, `category_id` (FK), `name`, `brand`, `model`, `price` (DECIMAL 10,2), `description`, `created_at` |
| `specifications` | `id`, `component_id` (FK, `ON DELETE CASCADE`), `spec_name`, `spec_value` |
| `performance_tests` | `id`, `component_id` (FK, `ON DELETE CASCADE`), `test_name`, `test_result` |

O script `database.sql` cria o banco, as tabelas e insere **12 componentes de exemplo** com especificações e testes.

---

## Instalação

### Pré-requisitos

- PHP 8.0 ou superior com a extensão `pdo_mysql` habilitada
- MySQL ou MariaDB em execução
- Apache (XAMPP, WampServer etc.) ou o servidor embutido do PHP

### Passo a passo

1. **Importar o banco de dados**

   ```bash
   mysql -u root -p < database.sql
   ```

   Ou importe o arquivo `database.sql` pelo phpMyAdmin.

2. **Configurar a conexão** (veja a seção [Configuração](#configuração)).

3. **Iniciar a aplicação**

   Com o servidor embutido do PHP, a partir da pasta do projeto:

   ```bash
   php -S localhost:8000
   ```

   Ou copie a pasta para o `htdocs` do XAMPP e acesse `http://localhost/Framechek/`.

4. **Acessar**

   | Página | URL (servidor embutido) |
   | --- | --- |
   | Catálogo e comparação | `http://localhost:8000/index.php` |
   | Área administrativa | `http://localhost:8000/adm.php` |

---

## Configuração

A conexão lê variáveis de ambiente e, se existir, um arquivo `.env` na raiz do projeto ou em `config/`. Para usar:

```bash
cp config/.env.example config/.env
```

| Variável | Padrão | Descrição |
| --- | --- | --- |
| `DB_HOST` | `localhost` | Servidor do banco |
| `DB_USER` | `root` | Usuário |
| `DB_PASS` | *(vazio)* | Senha |
| `DB_NAME` | `framechek` | Nome do banco |
| `APP_ENV` | `development` | Presente no exemplo, mas não utilizada pelo código atual |

> A porta não é configurável: a conexão usa a porta padrão do MySQL (3306).

Variáveis já definidas no ambiente do sistema têm prioridade sobre o `.env`.

---

## Como usar

**Comparar componentes**

1. No catálogo, escolha uma categoria nas abas.
2. Selecione dois componentes (ou busque pelo nome/marca/modelo).
3. Clique em comparar na barra inferior para abrir a matriz lado a lado.

Também é possível abrir uma comparação direto pela URL:

```text
index.php?c1=1&c2=2          # compara os componentes de id 1 e 2 (mesma categoria)
index.php?detail=1           # ficha do componente de id 1
index.php?category=CPU       # abre a categoria CPU
```

**Gerenciar o catálogo**

1. Acesse `adm.php`.
2. Use **+ Novo componente** para cadastrar, **Editar** para alterar ou **Excluir** para remover.

---

## API JSON

`GET api/components.php` retorna JSON com os componentes, incluindo `specs` e `tests`.

| Parâmetro | Exemplo | Resultado |
| --- | --- | --- |
| *(nenhum)* | `api/components.php` | Todos os componentes, ordenados por categoria e nome |
| `id` | `api/components.php?id=3` | Um componente (404 se não existir) |
| `search` | `api/components.php?search=ryzen` | Até 7 resultados por nome, marca ou modelo |
| `category` | `api/components.php?category=GPU` | Componentes da categoria informada |

Exemplo de item retornado:

```json
{
  "id": 1,
  "name": "GeForce RTX 4090",
  "brand": "NVIDIA",
  "model": "RTX 4090",
  "category": "GPU",
  "category_name": "Placas de Vídeo",
  "price": 9499.0,
  "description": "...",
  "specs": { "Nome da especificação": "valor" },
  "tests": [["Nome do teste", "resultado"]]
}
```

---

## Segurança

- **SQL Injection**: todas as consultas usam prepared statements do PDO (`ATTR_EMULATE_PREPARES` desativado).
- **XSS**: saídas HTML escapadas com `htmlspecialchars`.
- **CSRF**: os formulários de criar, editar e excluir exigem token de sessão, validado com `hash_equals`.
- **Validação no servidor**: campos obrigatórios, categoria existente e ID válido são conferidos antes de gravar.

---

## Limitações conhecidas

- **Não há autenticação**: `adm.php` e as ações de CRUD ficam abertos a qualquer visitante. Antes de publicar em um servidor, proteja a área administrativa (login, autenticação HTTP ou restrição por rede).
- O "melhor/pior" na comparação considera apenas o maior número encontrado no valor, sem distinguir métricas em que menor é melhor (como consumo, latência ou preço).
- Os testes de desempenho são exibidos lado a lado, mas não recebem destaque de melhor/pior.
- O histórico de **Desfazer** existe apenas no formulário aberto e é perdido ao salvar ou recarregar a página.
- Não há paginação na listagem do catálogo nem do painel administrativo.
- `database.sql` e `database/framechek.sql` são cópias idênticas; mantenha apenas uma se for evoluir o esquema.
