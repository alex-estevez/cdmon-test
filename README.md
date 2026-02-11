


# Laravel + Docker – Technical Test

## Introduction

Used to work with Symfony and its own tools. And not having time to investigate about lavarel in the last days.
I will do the test at the same time I will use "help" from Internet.

- 1.- Installing the Framework and creating a first commit in a git repository.
  - Found some small problems due to not used to use this framework.
  - Did some path adjustments but at last choose the fast solution. Move all on same root (Laravel not on its own directory) cause of the lack of time.
  - Problems with composer /php version. Using a more recent Image should be enough.

One hour, not enough time for all. I am sorry.
So everything is at half work, or even the beginning.
I tried to put a little of all, and not focus only on raise the docker container

Missed to configure and create DB content. But added some basic code ilustrating the process.
I missed to split all in smaller SOLID classes. With time, I will write different controllers, different servces, Dtos, to pass data between controlers, services... even factory classes.


## 🔧 How to run

```bash
cp .env.example .env
docker-compose up --build
```

Then access: [http://localhost:8000](http://localhost:8000)

## 📚 API Documentation

Please describe the endpoints you have implemented in the table below:

| Method | Endpoint        | Description           | Requires Auth |
|--------|------------------|------------------------|----------------|
| GET    | /api/...         | ...                    | ✅ / ❌         |
| POST   | /api/...         | ...                    | ✅ / ❌         |

Feel free to include any notes or assumptions you made.

## 🧪 Tests

If you implemented any tests, describe how to run them below:

```bash
php artisan test
```