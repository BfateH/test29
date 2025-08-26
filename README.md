## Тестовое задание для Dataloft

**Для запуска проекта достаточно**
- composer install
- Настроить .env
- php artisan key:generate
- php artisan migrate --seed
- php artisan serve

**Endpoints**
- GET /api/cars?user_id={user_id}
- GET /api/cars/{car_id}?user_id={user_id}
- POST /api/cars
- PATCH /api/cars/{car_id}
- DELETE /api/cars/{car_id}

**Для методов POST, PATCH, DELETE нужно передавать поле user_id**

**Дополнительно**
- При тестировании через Postman или другую программу добавить заголовок Accept application/json
- Используется база дынных Sqlite
