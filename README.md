## Тестовое задание для Dataloft

**Для запуска проекта достаточно**
- composer install
- Настроить .env
- php artisan key:generate
- php artisan serve

**Настройки базы .env**

DB_CONNECTION=mysql

DB_HOST=sql.freedb.tech

DB_PORT=3306

DB_DATABASE=freedb_yelmikeev-analytics

DB_USERNAME=freedb_yelmikeev-analytics

DB_PASSWORD=35hTGw@?Ega@j**

**Endpoints**
- GET /api/stocks
- GET /api/incomes
- GET /api/sales
- GET /api/orders

**Дополнительно**
- При тестировании через Postman или другую программу добавить заголовок Accept application/json
- Используется бесплатная база дынных MYSQL
- Т.к. база данных бесплатная, вытянуть все данные и записать в бесплатную базу достаточно трудоёмко (Очень медленно). Sales и Orders вытянуто только по 2500 записей. Этого должно хватить для проверки
