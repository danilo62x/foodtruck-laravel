# Food Truck / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

App de food truck em Laravel 11 + Tailwind: cardápio digital (alvo de QR), pedido rápido com carrinho, acompanhamento por senha, "onde estamos" (agenda/locais), e operação (fila de pedidos, cardápio, localização) com dashboard. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Cardápio digital por QR + pedido rápido
- Acompanhamento de pedido por senha
- "Onde estamos": agenda e locais do truck
- Fila de pedidos + dashboard
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Cardápio: QR e pedido rápido
- Pedido: Senha e status
- Onde estamos: Agenda do truck
- Fila: Pedidos por status

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `dono@foodtruck.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/foodtruck-react
- Vue 3: https://github.com/danilo62x/foodtruck-vue3
- Angular 19: https://github.com/danilo62x/foodtruck-angular
- HTML estático: https://github.com/danilo62x/foodtruck-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
