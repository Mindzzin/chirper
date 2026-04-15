# Chirper Brasil (Laravel)

Projeto de microblog criado com Laravel, com autenticação, publicação de posts (chirps), edição de perfil e interface em tema escuro.

## Tecnologias usadas

- PHP `^8.2`
- Laravel Framework `^12.0`
- Composer
- Node.js + NPM
- Vite + Tailwind CSS
- SQLite (padrão local) ou outro banco suportado pelo Laravel

## Pré-requisitos

Antes de rodar o projeto, instale:

### 1) PHP

- Versão recomendada: `8.2` ou superior  
- Verificar:

```bash
php -v
```

### 2) Composer

Gerenciador de dependências do PHP (necessário para instalar Laravel e pacotes do projeto).

- Verificar:

```bash
composer -V
```

### 3) Laravel (opcional globalmente)

Para **este projeto já clonado**, não é obrigatório instalar o comando global `laravel`, mas é útil para criar novos projetos.

- Instalação global opcional:

```bash
composer global require laravel/installer
```

- Verificar:

```bash
laravel --version
```

### 4) Node.js e NPM

Usados para compilar os assets front-end (Vite/Tailwind).

- Verificar:

```bash
node -v
npm -v
```

## Como rodar o projeto

No diretório do projeto (`chirper`), execute:

### 1) Instalar dependências PHP

```bash
composer install
```

### 2) Configurar ambiente

```bash
cp .env.example .env
php artisan key:generate
```

> No Windows PowerShell, se `cp` não funcionar como esperado:
>
> ```powershell
> Copy-Item .env.example .env
> ```

### 3) Configurar banco de dados

Opção mais simples (SQLite):

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
```

Se quiser MySQL/PostgreSQL, ajuste o `.env` antes de rodar as migrations.

### 4) Instalar dependências front-end

```bash
npm install
```

### 5) Rodar em desenvolvimento

Em dois terminais:

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Acesse: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

Também é possível rodar tudo com um comando:

```bash
composer run dev
```

## Scripts úteis

- Rodar testes:

```bash
php artisan test
```

- Gerar build de produção:

```bash
npm run build
```

## O que foi aprendido durante a criação

Durante o desenvolvimento do projeto, os principais aprendizados foram:

- Estrutura MVC do Laravel (Models, Controllers, Views e rotas).
- Uso do Eloquent ORM para modelagem e persistência de dados.
- Sistema de autenticação com Laravel Breeze (login, cadastro, recuperação de senha e perfil).
- Criação e execução de migrations para versionamento de banco.
- Organização de layout com Blade Components para reaproveitamento de UI.
- Integração de front-end com Vite e Tailwind CSS.
- Customização visual completa (tema escuro único, identidade visual e favicon).
- Internacionalização para português do Brasil (traduções e padronização de textos).
- Boas práticas de setup local e comandos de desenvolvimento.

## Observações finais

- O projeto está configurado para funcionar localmente com fluxo simples (`artisan serve` + `npm run dev`).
- Caso altere variáveis de ambiente, reinicie o servidor Laravel.
- Para ambiente de produção, use `npm run build` e configure web server (Nginx/Apache) adequadamente.
