# BlogTest

Простой блог на PHP 8.1+ с MySQL и шаблонизатором Smarty.

## Быстрый старт (локально)

1. Установите зависимости:
   ```bash
   composer install
   ```
2. Создайте БД и пользователя, затем выполните схему:
   ```bash
   mysql -u root -p blogtest < sql/schema.sql
   ```
3. Проверьте настройки подключения в `config/config.php`.
4. Запустите сидинг:
   ```bash
   php scripts/seed.php
   ```
5. Запустите встроенный сервер:
   ```bash
   php -S localhost:8000 -t public
   ```
6. Откройте `http://localhost:8000`.

## Docker (опционально)

При первом запуске схема и сид применяются автоматически из папки `sql/`.

1. Соберите и запустите контейнеры:
   ```bash
   docker compose up --build -d
   ```
2. Установите зависимости внутри контейнера:
   ```bash
   docker compose exec app composer install
   ```
3. Сайт будет доступен по адресу `http://localhost:8080`.

Если база уже была создана ранее и нужно заново применить схему + сид:

```bash
docker compose down -v
docker compose up --build -d
```

## SCSS в Docker

В `docker-compose.yml` есть сервис `sass`, который следит за `assets/scss` и пересобирает CSS.

Запуск:
```bash
docker compose up -d sass
```
## Полезные заметки

- Стили лежат в `assets/scss/styles.scss`, собранный CSS — в `public/assets/css/styles.css`.
- Шаблоны Smarty находятся в `templates/`.
- `templates_c/` и `cache/` должны быть доступны для записи веб-серверу.
