# Student Task Manager

A simple PHP + MySQL website for testing Azure App Service and Azure Database for MySQL.

## Features

- Add tasks
- View tasks
- Mark tasks as completed
- Delete tasks
- MySQL database
- Works locally and on Azure using environment variables

## Local setup

1. Create a MySQL database using `database.sql`.
2. Make sure PHP and MySQL are running.
3. Open this folder in VS Code.
4. Open the terminal.
5. Run:

```powershell
php -S localhost:8000
```

6. Open:

```text
http://localhost:8000
```

The default local database settings are in `db.php`.

## Azure setup

Deploy the project to Azure App Service using PHP on Linux.

In:

App Service > Settings > Environment variables

create:

```text
DB_HOST
DB_PORT
DB_USERNAME
DB_PASSWORD
DB_DATABASE
```

Use your Azure Database for MySQL Flexible Server details.

Example:

```text
DB_HOST=your-server.mysql.database.azure.com
DB_PORT=3306
DB_USERNAME=your-azure-user
DB_PASSWORD=your-azure-password
DB_DATABASE=task_manager
```

Do not commit real passwords to GitHub.

## Database

For Azure, create the `task_manager` database and `tasks` table on the Azure MySQL server using the SQL in `database.sql`.

## Project structure

```text
azure-task-manager/
├── index.php
├── db.php
├── add.php
├── complete.php
├── delete.php
├── style.css
├── database.sql
├── .env.example
├── .gitignore
└── README.md
```
