# 💼 GManager — Sistema de Gestão Comercial e Controle de Estoque

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP Version">
  <img src="https://img.shields.io/badge/Laravel-11%2B%20%2F%2013-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Version">
  <img src="https://img.shields.io/badge/TailwindCSS-v3%2Fv4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="TailwindCSS">
  <img src="https://img.shields.io/badge/Alpine.js-v3-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/Vite-v5-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/Database-SQLite%20%7C%20MySQL-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="Database">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

---

## 📌 Visão Geral

O **GManager** é uma aplicação web fullstack corporativa para controle gerencial de estoque, registro de movimentações, ponto de venda (PDV), fluxo de pedidos e controle de permissões de acesso baseado em papéis (RBAC).

Construído sobre o ecossistema moderno do **Laravel**, o sistema oferece interface dinâmica com **Blade**, **Tailwind CSS**, e **SweetAlert2**, além de relatórios imprimíveis em PDF via **DomPDF**.

### Principais Módulos
- 📦 **Cadastro de Produtos & Categorias**: Gestão completa de inventário com SKU, preços de custo e venda.
- 🔄 **Movimentações de Estoque**: Registro rastreado de entradas e saídas de mercadorias.
- 🛒 **Vendas & PDV**: Carrinho de itens de venda, totalização automática e controle de status de pagamento (Pendente / Pago).
- 📄 **Exportação e Relatórios em PDF**: Emissão de documentos e comprovantes gerenciais.
- 🗑️ **Lixeira Inteligente (Soft Deletes)**: Gestão de itens excluídos com restauração individual/em massa e expurgo definitivo para produtos, vendas e movimentações.
- 🛡️ **Painel Administrativo & Controle de Acesso**: Gerenciamento de usuários, atribuição de cargos e sincronização granular de permissões (via Spatie Permission).

---

## 🚀 Stack Tecnológica

| Camada | Tecnologia | Detalhes |
| :--- | :--- | :--- |
| **Backend** | PHP 8.3+ / Laravel | Framework robusto com arquitetura MVC, Service Providers e Eloquent ORM |
| **Autenticação & ACL** | Laravel Breeze & Spatie Permission | Autenticação segura de sessão e controle de permissões por roles/policies |
| **Frontend** | Blade + Tailwind CSS | UI moderna, responsiva, com validações reativas e modais assíncronos |
| **Alertas & Notificações** | SweetAlert2 | Feedback visual aprimorado para ações do usuário |
| **Relatórios** | Barryvdh Laravel DomPDF | Renderização server-side de relatórios e faturas em PDF |
| **Build Tool** | Vite | Compilação ultrarrápida de assets com Hot Module Replacement (HMR) |
| **Banco de Dados** | MySQL | Flexível via variáveis de ambiente |

---

## 📋 Pré-requisitos

Antes de iniciar, certifique-se de possuir em seu ambiente de desenvolvimento:

- **PHP** >= 8.3 com as seguintes extensões ativas:
  - `pdo`, `pdo_sqlite` (ou `pdo_mysql`), `mbstring`, `openssl`, `xml`, `curl`, `gd`, `fileinfo`
- **Composer** >= 2.2+
- **Node.js** >= 18.x e **npm** >= 9.x
- **Git**

---

## ⚡ Instalação Rápida (Recomendado)

O projeto conta com scripts automatizados no `composer.json` que executam todas as etapas de inicialização com poucos comandos:

```bash
# 1. Clone o repositório e acesse a pasta
git clone https://github.com/josemarmartins21/gmanager.git
cd serve

# 2. Execute a rotina de setup automatizado
composer run setup

# 3. Popule o banco de dados com dados iniciais e permissões
php artisan db:seed

# 4. Inicie o servidor unificado de desenvolvimento
composer run dev
```

A aplicação estará acessível em: **[http://localhost:8000](http://localhost:8000)**.

---

## 🛠️ Instalação Passo a Passo Manual

Caso prefira configurar cada etapa individualmente:

### 1. Clonar o projeto e instalar dependências PHP
```bash
git clone https://github.com/josemarmartins21/gmanager.git
cd serve
composer install
```

### 2. Instalar dependências de Frontend
```bash
npm install
```

### 3. Configurar Variáveis de Ambiente
Copie o arquivo de exemplo `.env.example` para `.env`:

```bash
# No Windows (PowerShell):
copy .env.example .env

# No Linux/macOS:
cp .env.example .env
```

Gere a chave de criptografia da aplicação:
```bash
php artisan key:generate
```

### 4. Configurar o Banco de Dados

Por padrão, a aplicação está configurada para usar **SQLite**. Se desejar manter o SQLite, crie o arquivo do banco caso ainda não exista:

```bash
# Windows (PowerShell)
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }

# Linux / macOS
touch database/database.sqlite
```

> **Nota:** Para usar **MySQL**, edite o arquivo `.env`:
> ```env
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=gmanager
> DB_USERNAME=root
> DB_PASSWORD=sua_senha
> ```

### 5. Executar Migrações e Seeders
Crie as tabelas e popule os perfis, permissões, categorias, produtos e o usuário administrador padrão:

```bash
php artisan migrate --seed
```

### 6. Compilar os Assets de Frontend
Para ambiente de produção ou primeira carga:
```bash
npm run build
```

---

## 🏃‍♂️ Boot da Aplicação (Ambiente de Desenvolvimento)

### Opção A: Execução Unificada (Tudo em um único terminal)
O comando abaixo usa o `concurrently` para subir o servidor HTTP, o listener de filas, o monitor de logs em tempo real e o Vite simultaneamente:

```bash
composer run dev
```

Este comando inicia:
- 🌐 **Server**: `php artisan serve` (Porta `8000`)
- ⚙️ **Queue**: `php artisan queue:listen` (Processamento de filas)
- 📝 **Logs**: `php artisan pail` (Streaming de logs)
- ⚡ **Vite**: `npm run dev` (HMR e build dinâmico de CSS/JS)

---

### Opção B: Execução Manual (Terminais separados)

Se preferir monitorar cada serviço de forma independente:

**Terminal 1 — Servidor Laravel:**
```bash
php artisan serve
```

**Terminal 2 — Servidor Vite (HMR):**
```bash
npm run dev
```

**Terminal 3 (Opcional) — Fila de Tarefas:**
```bash
php artisan queue:listen --tries=1 --timeout=0
```

---

## 🔐 Credenciais de Acesso (Seeders)

Após rodar `php artisan db:seed`, o sistema estará pré-configurado com a seguinte conta de acesso administrativo:

| Campo | Valor |
| :--- | :--- |
| **URL de Login** | `http://localhost:8000/login` |
| **E-mail** | `josemar@email.com` |
| **Senha** | `password` |
| **Perfil (Role)** | `admin` (com acesso completo ao `/admin/dashboard`) |

---

## 📁 Estrutura do Projeto

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controllers de Produtos, Vendas, Categorias, Estoque, PDFs, etc.
│   │   └── Requests/          # Form Requests com regras de validação
│   └── Models/                # Entidades Eloquent (Product, Sale, StockMovement, User, Role, etc.)
├── database/
│   ├── factories/             # Model Factories para geração de dados falsos
│   ├── migrations/            # Definição das tabelas e relacionamentos do banco de dados
│   └── seeders/               # Seeders de permissões, cargos, usuários e inventário inicial
├── resources/
│   ├── css/                   # Estilos globais Tailwind CSS
│   ├── js/                    # Scripts Alpine.js, SweetAlert e Bootstrap front-end
│   └── views/                 # Templates Blade organizados por módulos
├── routes/
│   ├── web.php                # Rotas da aplicação web e do painel admin
│   ├── auth.php               # Rotas de autenticação (Breeze)
│   └── api.php                # Endpoints de API caso aplicável
├── storage/                   # Logs da aplicação, relatórios e arquivos temporários
└── vite.config.js             # Configuração do Vite com plugin Laravel e Tailwind
```

---

## 📄 Licença

Este projeto é desenvolvido sob os termos da licença [MIT](https://opensource.org/licenses/MIT).
