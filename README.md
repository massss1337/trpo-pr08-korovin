# Практическая работа №11. Итоговый MVC-магазин

Учебный магазин на PHP 8.1+, HTML и CSS. Для истории изменений используется Git.

## Запуск

Выполнить команду в корне репозитория.

```bash
php -S 127.0.0.1:8011 -t public public/index.php
```

Открыть http://127.0.0.1:8011/. Точка входа `public/index.php` запускает Router, собранный в `bootstrap.php`. Шаблоны в `views` получают данные от контроллеров через `View::render()`.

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

Работа продолжается в том же репозитории. Версия предыдущей работы доступна по тегу `pr10`.

`public/index.php → Router → CatalogController → ProductRepository → Product и Category → View`.
Пространство имён `App` соответствует папке `src`. Репозиторий использует `dataset/products.json` и `dataset/categories.json`. Категория, сортировка и идентификатор поступают из URL. Карточка — `GET /product?id=1`. Отсутствующий товар — 404.

Для ручной проверки используются строки `dataset/catalog_cases.csv`.

| Сценарий | Адрес | Ожидается для набора |
|---|---|---|
| Все товары | `/catalog?sort=name` | 24 товара по названию |
| Книги | `/catalog?category=1&sort=price` | 6 товаров, от 1 410 ₽ до 4 300 ₽ |
| Неизвестная категория | `/catalog?category=99&sort=name` | 0 товаров, виден текст пустого состояния |

## Корзина

- `GET /cart` показывает корзину.
- `POST /cart/add`, `POST /cart/update` и `POST /cart/remove` меняют состояние и отправляют перенаправление 302 на `/cart`.
- `$_SESSION['cart']` содержит только соответствие ID → количество. `$_SESSION['flash']` хранит одно сообщение до показа. Расчёт цены позиции, количества и общей суммы находится в `CartService::summary()`.
- Для товаров 1–4 названия и цены взяты из `dataset/cart/products.json`. В `dataset/cart/cart_scenarios.json` записаны способы проверки. Каждый сценарий начинается с пустой корзины.

| Действия | Состав по ID | Штук | Сумма |
|---|---|---:|---:|
| Добавить 1, добавить 1, добавить 2 | 1 × 2, 2 × 1 | 3 | 4 300 ₽ |
| Добавить 3, удалить 3 | Пусто | 0 | 0 ₽ |
| Добавить 4, поставить 3 | 4 × 3 | 3 | 12 900 ₽ |

## Оформление заказа

`GET /checkout → CheckoutController::show → View → POST /checkout → проверка CSRF → OrderValidator → OrderRepository → очистка корзины → 303 → GET /checkout/success`.

При ошибке заполнения контроллер возвращает форму с HTTP 422 и сохранёнными значениями. Для оформления заказа нужно добавить товар. Для самовывоза адрес можно оставить пустым. Сумма рассчитывается сервером по товарам и `dataset/delivery_methods.json`.

`dataset/orders_seed.json` задаёт начальное содержимое. Репозиторий под блокировкой пишет JSON во временный файл и заменяет `var/orders.json` после полной записи. `var/` игнорируется Git. В подтверждение передаются номер, итог и название доставки.

| Сценарий | Ввод | Результат |
|---|---|---|
| empty | Пустая форма с непустой корзиной | 422, сообщения об обязательных полях |
| bad_email | Иван, bad, курьер | 422, ошибки email и адреса |
| ok | Иван, ivan@example.test, самовывоз | 303, подтверждение, корзина очищена |
| Неизвестный способ | Значение unknown в поле delivery | 422, ошибка способа доставки |
| Курьер | Иван, ivan@example.test, курьер, Тестовая улица, 10 | Для одной Книги итог 1 350 ₽ |

## Схема MVC

`public/index.php → bootstrap.php → Router → Controller → View → HTML`.

- `HomeController` получает данные страницы и передаёт их в общий `View`.
- `CatalogController` получает `ProductRepository`, который читает JSON и создаёт `Product` и `Category`.
- `CartController` читает POST и обновляет сессию. `CartService` получает массив позиций и `ProductRepository`, рассчитывает итог.
- `CheckoutController` использует `Csrf`, `OrderValidator`, `CartService` и `OrderRepository`. После проверки создаёт `Order`.
- `ErrorController` выбирает шаблон для 404 и 405. Точка входа показывает общий экран 500 и передаёт сообщение в локальный журнал PHP.

## Архитектурный чек-лист

| Пункт из `dataset/architecture_checklist.csv` | Где выполнен |
|---|---|
| Single entry point | `public/index.php` обрабатывает запросы приложения |
| Router without HTML | `src/Core/Router.php` вызывает действия и обработчики |
| Controllers choose views | `src/Controller/` передаёт имя шаблона и данные в `View::render()` |
| Models without HTTP globals | `src/Model/` принимает готовые значения через конструкторы |
| Views without data access | `views/` выводит переданные значения и подключает частичные шаблоны |
| Namespaces | Классы внутри `src/` используют `App` и имя своего каталога |
| Autoload | `autoload.php` сопоставляет класс с путём под `src/` |
| 404 handler | `ErrorController::notFound()` используется Router и при отсутствии товара |

Проверка статусов и входных данных — [docs/checks.md](docs/checks.md). Формы изменения корзины и оформления заказа отправляют POST с токеном сессии. Экранирование вывода выполняется функцией `e()`.

## Ограничения проекта

Приложение рассчитано на учебный запуск встроенным сервером PHP. Заказы хранятся в локальном JSON, корзина и последнее подтверждение — в сессии браузера. Интернет-оплата, учёт остатков после заказа и учётные записи покупателей в этой версии отсутствуют.

## Синтаксическая проверка

Из корня проекта:

```bash
find public src config views -type f -name '*.php' -exec php -l {} \;
php -l autoload.php
php -l bootstrap.php
```

Все файлы должны пройти проверку без синтаксических ошибок.

## Итоговая проверка

Проверены все записи `dataset/route_tests.csv`, сценарии `dataset/security_cases.json` и соответствие `dataset/architecture_checklist.csv`. Подробные команды и ожидаемые результаты приведены в `docs/checks.md`.

Общий обработчик исключений возвращает страницу 500 без технических подробностей; сообщение исключения записывается в журнал PHP. Файлы заказов в `var/` и локальные файлы `.env` исключены из Git.
