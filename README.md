# Student Records Management System

A web-based Student Records Management System developed for the IT 120 – Integrative Programming and Technologies 2 Final Project. The application uses PHP, MySQL, and Docker to manage student information through a simple dashboard.

## Project Overview

The system allows users to create, view, update, search, filter, and delete student records. It uses a REST-style PHP API to communicate with a MySQL database.

The project also implements the **Repository Design Pattern** to separate database operations from the API logic.

## Features

- Add new student records.
- View all student records.
- Edit existing student information.
- Delete student records.
- Search students by name.
- Filter records by program and year level.
- Dashboard statistics.
- Persistent database storage using Docker volumes.

## Technologies Used

- PHP 8.2
- MySQL 8.0
- HTML, CSS, and JavaScript
- PDO
- Docker
- Docker Compose
- Apache

## Design Pattern

**Repository Pattern**

The `StudentRepository` class handles database operations, including retrieving, creating, updating, and deleting student records.

The API communicates with the repository instead of directly writing database queries for each operation. This improves code organization and maintainability.

## Project Structure

```text
student-records-management/
├── api/
│   └── students.php
├── config/
│   ├── database.example.php
│   └── database.php
├── database/
│   └── schema.sql
├── repositories/
│   └── StudentRepository.php
├── .dockerignore
├── .gitignore
├── Dockerfile
├── docker-compose.yml
├── index.html
└── README.md
```

## Requirements

- Docker Desktop
- Git
- A web browser

## Installation and Setup

1. Clone the repository:

```bash
git clone https://github.com/ybanezelerie-arch/student-records-management.git
cd student-records-management
```

2. Create a `.env` file in the project root using the provided `.env.example` template.

3. Start the application:

```bash
docker compose up --build -d
```

4. Check the containers:

```bash
docker compose ps
```

5. Open the application:

- Dashboard: http://localhost:8080/
- API: http://localhost:8080/api/students.php

## Docker Configuration

The project uses two Docker Compose services:

- **web:** PHP 8.2 with Apache, accessible through port 8080.
- **db:** MySQL 8.0, accessible through port 3307 on the host.

A named Docker volume stores database files to preserve student records even when containers are stopped or recreated.

## Useful Docker Commands

```bash
docker compose up --build -d
docker compose ps
docker compose logs
docker compose restart
docker compose down
```

To remove containers and the database volume and start with a fresh database:

```bash
docker compose down -v
```

**Warning:** Removing the volume permanently deletes the stored Docker database records.

## API Operations

| Method | Operation |
|---|---|
| GET | Retrieve student records |
| POST | Create a student record |
| PUT | Update a student record |
| DELETE | Delete a student record |

## Database Configuration

Database connection settings are provided through environment variables. The `.env` file and local `config/database.php` are excluded from Git to prevent committing local credentials.

## Author

**Elerie O. Ybanez Jr.**

Caraga State University

Bachelor of Science in Information Technology