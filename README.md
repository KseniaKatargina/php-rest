# PHP REST API Users

Простой REST API для работы с пользователями на чистом PHP, используя MySQL, с архитектурой **Controller → Service → Repository → Database**.  

---

## Структура проекта

php-rest-api-users/
│
├─ public/
│   └─ index.php             
├─ src/
│   ├─ Controllers/
│   │   └─ UserController.php
│   ├─ Services/
│   │   └─ UserService.php
│   ├─ Repositories/
│   │   └─ UserRepository.php
│   ├─ Models/
│   │   └─ User.php
│   └─ Core/
│       └─ Database.php
├─ .env
├─ .env.example
├─ composer.json
└─ database.sql


---

## Установка

1. Клонируем проект:
git clone https://github.com/KseniaKatargina/php-rest.git
cd php-rest

2. Установка зщависимостей:
composer install

3. Создаем файл .env по примеру .env.example

4. Создаем базу данных:
mysql -u root -p < database.sql

5. Запускаем сервер:
 cd public
php -S localhost:8000


# REST API Методы

## 1. Создание пользователя

- **Метод:** `POST`  
- **Эндпоинт:** `/create`  
- **Описание:** Создает нового пользователя в системе.  

**Тело запроса (JSON):**

{
  "name": "Alice",
  "email": "alice@test.com",
  "password": "123"
}

**Успешный ответ (JSON):**

{
  "status": "success",
  "user": {
    "id": 1,
    "name": "Alice",
    "email": "alice@test.com",
    "created_at": ""
  }
}

## 2. Авторизация пользователя

- **Метод:** `POST`  
- **Эндпоинт:** `/login`  
- **Описание:** Проверяет email и пароль пользователя, возвращает данные при успешной авторизации.  

**Тело запроса (JSON):**

{
  "email": "alice@test.com",
  "password": "123"
}


**Успешный ответ (JSON):**

{
  "status": "success",
  "user": {
    "id": 1,
    "name": "Alice",
    "email": "alice@test.com",
    "created_at": "2025-09-09 12:00:00"
  }
}

## 3. Получение информации о пользователе

- **Метод:** `GET`  
- **Эндпоинт:** `/user`
- **Параметры:** id (query string)
- **Описание:** Возвращает информацию о пользователе по его ID.  

**Пример запроса:**
GET /user?id=1  

**Успешный ответ (JSON):**
{
  "status": "success",
  "user": {
    "id": 1,
    "name": "Alice",
    "email": "alice@test.com",
    "created_at": "2025-09-09 12:00:00"
  }
}

## 4. Обновление пользователя  

- **Метод:** `PUT`  
- **Эндпоинт:** `/update`
- **Описание:** Обновляет данные пользователя (имя, email, пароль).  

**Тело запроса (JSON):**

{
  "id": 1,
  "name": "Alice Smith",
  "email": "alice.smith@test.com",
  "password": "newpassword"
}


**Успешный ответ (JSON):**
{
  "status": "success",
  "message": "User updated"
}

## 5. Удаление пользователя  

- **Метод:** `DELETE`  
- **Эндпоинт:** `/delete`
- **Параметры:** id (query string)
- **Описание:**Удаляет пользователя по его ID.  

**Пример запроса:**
DELETE /delete?id=1

**Успешный ответ (JSON):**
{
  "status": "success",
  "message": "User deleted"
}






