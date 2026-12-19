CREATE DATABASE task_manager;
USE task_manager;

CREATE TABLE tasks (
    id INT IDENTITY(1,1) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    completed BIT NOT NULL DEFAULT 0,
    created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME()
);

INSERT INTO tasks (title) VALUES
('Test the website locally'),
('Create Azure App Service'),
('Connect the website to Azure MySQL');
