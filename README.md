### Тестовое задание

Мини-CRM для сбора и обработки заявок с сайта через встраиваемый виджет с админ-панелью для просмотра заявок.

---

### Техническое задание к проекту
![assignment-part1.jpg](https://github.com/flaringmind/test-task/raw/main/storage/readme/assignment-part1.jpg)

![assignment-part2.jpg](https://github.com/flaringmind/test-task/raw/main/storage/readme/assignment-part2.jpg)

---

Проект состоит из встраиваемого виджета (iframe), API для создания заявок и вывода статистики по заявкам, админ-панели доступной для пользователей с ролью менеджер.

Используемые технологии:
PHP 8.4, Laravel 12, MySQL, Docker,
spatie/laravel-permission,
spatie/medialibrary,
darkaonline/l5-swagger для генерации документации Open API

---

### Встраиваемый виджет

Клиенты могут отправлять заявки через iframe. Пример вставки на сайт:
```html
<iframe
    src="http://localhost/feedback-widget"
    width="400"
    height="600"
    style="border:none;"
></iframe>
```

---

### API

#### Создание заявки

POST `/api/tickets`

---

#### Получение статистики

GET `/api/tickets/statistics`

---

### Форма для заявок

![widget.jpg](https://github.com/flaringmind/test-task/raw/main/storage/readme/widget.jpg)

---

### Админ-панель для менеджеров

![admin-index.jpg](https://github.com/flaringmind/test-task/raw/main/storage/readme/admin-index.jpg)

![admin-show.jpg](https://github.com/flaringmind/test-task/raw/main/storage/readme/admin-show.jpg)

---

### Установка и запуск проекта

#### 1. Клонирование репозитория

```bash
git clone git@github.com:flaringmind/test-task.git
cd test-task
```

---

#### 2. Запуск Docker

```bash
docker compose up -d --build
```

---

#### 3. Скрипт composer для запуска проекта

```bash
docker compose exec app setup
```

---

#### Swagger документация доступна по адресу:

```
/api/documentation
```


