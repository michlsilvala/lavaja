# LavaJá

Sistema web para moradores de Bodocó-PE encontrarem lava-jatos e pedirem um horário para o mesmo dia, sem precisar de login.

> Em desenvolvimento.

## Tecnologias

- **Backend:** PHP e Laravel 13
- **Frontend:** Vue 3, TypeScript, Inertia 3 e Tailwind CSS 4
- **Banco de dados:** PostgreSQL

## Como rodar

Você precisa de Git, PHP 8.3 ou mais novo, Composer, Node.js e PostgreSQL. O projeto é desenvolvido com PHP 8.5, Node.js 24 e PostgreSQL 18.

1. Baixe o projeto e instale as dependências:

    ```bash
    git clone https://github.com/michlsilvala/lavaja.git
    cd lavaja
    composer install
    npm install
    ```

2. Crie o arquivo de configuração e a chave do Laravel:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

3. Crie um banco vazio chamado `lavaja` no PostgreSQL. No `.env`, troque as linhas do banco por estas, com o seu usuário e a sua senha:

    ```env
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=lavaja
    DB_USERNAME=seu_usuario
    DB_PASSWORD=sua_senha
    ```

4. Crie as tabelas e ligue o site:

    ```bash
    php artisan migrate
    composer run dev
    ```

O site abre em http://localhost:8000.
