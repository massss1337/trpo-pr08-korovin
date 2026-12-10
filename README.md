# Практическая работа №8. Модели и каталог

Автор — Виктор Коровин.

Учебный магазин на PHP 8.1+, HTML и CSS. Для истории изменений используется Git.

## Запуск

Выполнить команду в корне репозитория.

```bash
php -S 127.0.0.1:8008 -t public public/index.php
```

Открыть http://127.0.0.1:8008/. Точка входа `public/index.php` собирает зависимости и вызывает Router. Шаблоны в `views` получают данные от контроллеров через `View::render()`.

## Маршруты

| Путь | Контроллер | Представление | Статус |
|---|---|---|---:|
| `/` | `HomeController::index` | `views/home.php` | 200 |
| `/catalog` | `CatalogController::index` | `views/catalog.php` | 200 |
| `/about` | `HomeController::about` | `views/about.php` | 200 |
| `/missing` | `ErrorController::notFound` | `views/error.php` | 404 |
| Другой неизвестный адрес | `ErrorController::notFound` | `views/error.php` | 404 |

## Данные

`dataset/routes.csv` задаёт маршруты. Из `dataset/pages.json` загружаются название, описание и преимущества. Исходный SVG из `dataset/assets` скопирован в `public/assets` для вывода в шапке.

## Каталог

Работа продолжает код практики №7. Для сдачи №8 используется отдельный репозиторий `trpo-pr08-korovin`, содержащий копию основы предыдущей работы и новые модели каталога.

`public/index.php → Router → CatalogController → ProductRepository → Product и Category → View`.
Пространство имён `App` соответствует папке `src`. Репозиторий использует `dataset/products.json` и `dataset/categories.json`. Категория, сортировка и идентификатор поступают из URL. Карточка — `GET /product?id=1`. Отсутствующий товар — 404.

Для ручной проверки используются строки `dataset/catalog_cases.csv`.

| Сценарий | Адрес | Ожидается для набора |
|---|---|---|
| Все товары | `/catalog?sort=name` | 24 товара по названию |
| Книги | `/catalog?category=1&sort=price` | 6 товаров, от 930 ₽ до 3 330 ₽ |
| Неизвестная категория | `/catalog?category=99&sort=name` | 0 товаров, виден текст пустого состояния |

## Структура

- `public` — точка входа и стили.
- `src/Controller` — обработка запросов.
- `src/Model` — модели товара и категории.
- `src/Repository` — чтение JSON и создание моделей.
- `src/Core` — Router и View.
- `views` — HTML-шаблоны.
- `dataset` — исходные данные.

## Путь запроса

`public/index.php → Router → CatalogController → ProductRepository → Product и Category → CatalogController → View → views/catalog.php`.

Карточка товара: `/product?id=1`, контроллер `CatalogController::show`, шаблон `views/product.php`. Для неизвестного, отсутствующего или неверного идентификатора возвращается 404.

Проверка сортировки по цене: `/catalog?category=1&sort=price`. Параметры фильтра и сортировки остаются в URL. Дополнительное свойство модели товара — остаток `stock`. Цены форматируются функцией `money`.

## Результаты проверки

| Проверка | Результат |
|---|---|
| `/catalog` | Отображаются 24 товара |
| `/catalog?category=1&sort=price` | Отображаются 6 товаров по возрастанию цены |
| `/catalog?category=99` | Выводится сообщение «Товары не найдены» |
| `/product?id=1` | Открывается карточка товара |
| `/product?id=99999` | Возвращается страница 404 |
| `/product?id=abc` | Возвращается страница 404 |