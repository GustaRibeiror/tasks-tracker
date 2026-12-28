# Task Tracker CLI

A simple command-line task management application built with **PHP**. This project was developed to practice PHP fundamentals, object-oriented programming (OOP), file handling, JSON manipulation, and CLI argument processing.

## Features

- Add new tasks.
- Update existing tasks.
- Delete tasks.
- Store tasks in a JSON file.
- Automatically generate unique task IDs.
- Track task creation and update timestamps.
- Manage task descriptions and statuses.

## Technologies

- PHP
- JSON
- Git

No external libraries or frameworks are required.

## Project Structure

```text
task-tracker/
├── Models/
│   └── task.php
├── index.php
├── tasks.json
└── README.md
```

## Requirements

- PHP 8.0 or higher.
- Terminal or command-line interface.

## Getting Started

Clone the repository:

```bash
git clone YOUR_REPOSITORY_URL
```

Navigate to the project directory:

```bash
cd task-tracker
```

Run the application using PHP:

```bash
php index.php
```

The `tasks.json` file is automatically created if it does not exist.

## Usage

All operations are performed through positional command-line arguments.

### Add a task

```bash
php index.php add "Study PHP"
```

### Update a task

```bash
php index.php update 1 "Study PHP and OOP"
```

### Delete a task

```bash
php index.php delete 1
```

## Task Structure

Each task is stored in `tasks.json` with the following properties:

| Property | Description |
|---|---|
| `id` | Unique task identifier |
| `description` | Task description |
| `status` | Current task status |
| `createdAt` | Task creation timestamp |
| `updatedAt` | Last update timestamp |

Example:

```json
[
    {
        "id": 1,
        "description": "Study PHP",
        "status": "todo",
        "createdAt": "2026-12-28 10:00:00",
        "updatedAt": "2026-12-28 10:00:00"
    }
]
```

## Learning Objectives

This project was created as a practical exercise to improve knowledge of:

- PHP Object-Oriented Programming.
- Classes, objects, constructors, and encapsulation.
- Command-line argument handling.
- File system operations.
- JSON encoding and decoding.
- Array manipulation.
- Basic error handling.
- Data persistence.

## Project Status

Work in progress. Additional features, including task status management and task listing, are planned.

---

Developed as part of the [roadmap.sh Task Tracker project](https://roadmap.sh/projects/task-tracker).