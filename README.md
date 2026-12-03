# Cardápio Digital

Aplicação em Laravel com Livewire para cadastro de empresa, autenticação e listagem de produtos em um cardápio digital.

## Funcionalidades

- Cadastro de empresa e responsável
- Criação automática do usuário administrador vinculado à empresa
- Login com autenticação via Laravel Auth
- Busca de produtos por nome e descrição
- Exibição de cardápio em layout responsivo

## Requisitos

- PHP 8.2+
- Composer
- Node.js e npm
- SQLite (configuração padrão do projeto) ou outro banco configurado no `.env`

## Instalação

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Se quiser popular os dados iniciais:

```bash
php artisan db:seed
```

## Execução local

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Acesse:

- `http://localhost:8000/login`
- `http://localhost:8000/cadastro`
- `http://localhost:8000/cardapio`

## Fluxo principal

1. Acesse a página de cadastro.
2. Informe a razão social, WhatsApp, dados do responsável e senha.
3. O sistema cria a empresa e o usuário administrador.
4. Faça login com o e-mail e senha cadastrados.
5. Navegue pelo catálogo de produtos disponíveis.

## Observações

- O projeto foi ajustado para manter funcionalidade básica do fluxo de autenticação.
- Os arquivos principais de customização ficam em `app/Livewire`, `resources/views` e `routes/web.php`.

## Licença

Este projeto usa a mesma licença base do Laravel: MIT.
