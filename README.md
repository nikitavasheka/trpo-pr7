# Практическая работа №7 — PHP MVC

Учебный интернет-магазин без фреймворков. PHP 8.1+, HTML, CSS, CSV, JSON.

## Запуск

В терминале из корня проекта:

```bash
php -S localhost:8007 -t public
```

Открыть http://localhost:8007. Остановка: Ctrl+C.

## Структура и ответственность

- public/index.php — единая точка входа, подключение классов и вызов контроллера.
- src/Core/Router.php — читает routes.csv и сопоставляет метод и путь с действием.
- src/Core/View.php — передаёт данные в шаблон и подключает общий layout.
- src/Model/Page.php — читает pages.json; Product.php — три тестовых товара.
- src/Controller — подготавливает данные и выбирает представление.
- views — HTML-шаблоны без чтения JSON и маршрутизации.
- data — оригинальные файлы dataset; SVG также скопирован в public/assets для показа браузером.

Браузер → index.php → Router → Controller → Model → Controller → View → HTML.

## Маршруты

| Метод и путь | Контроллер | Представление | HTTP |
|---|---|---|---|
| GET / | HomeController::index | home.php | 200 |
| GET /catalog | CatalogController::index | catalog.php | 200 |
| GET /about | HomeController::about | about.php | 200 |
| GET /missing | ErrorController::notFound | 404.php | 404 |
| GET /unknown | ErrorController::notFound | 404.php | 404 |

## Проверка

Открыть все адреса из таблицы, проверить название, описание, преимущества, три товара, логотип, навигацию и страницу ошибки. Для проверки статуса: `curl -i http://localhost:8007/missing`.

При работающем сервере во втором терминале: `php tests/check.php`.

Товары и цены тестовые, поскольку dataset не содержит списка товаров. Корзина, база данных и оформление заказа в этой работе не требуются. При расширении можно добавить репозиторий товаров, автозагрузку и новые контроллеры.
