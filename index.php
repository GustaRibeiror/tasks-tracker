<?php

require_once __DIR__ . '/Models/task.php';

echo "Welcome to Task Tracker!\n\n";

$fileJson = __DIR__ . '/tasks.json';

// Create the JSON file if it does not exist
if (!file_exists($fileJson)) {
    file_put_contents($fileJson, '[]');
}

// Get command-line arguments
$command = $argv[1] ?? null;

switch ($command) {

    case "add":

        $description = $argv[2] ?? null;

        if (!$description || trim($description) === '') {
            echo "Error: Please provide a task description.\n";
            break;
        }

        // Retrieve existing tasks
        $tasks = json_decode(file_get_contents($fileJson), true);

        if (!is_array($tasks)) {
            echo "Error: Invalid JSON file.\n";
            break;
        }

        // Generate the next task ID
        $nextId = empty($tasks) ? 1 : max(array_column($tasks, 'id')) + 1;

        // Create a new task
        $newTask = new Task($nextId, $description);

        // Convert the task object into an array
        $taskData = [
            'id' => $newTask->getId(),
            'description' => $newTask->getDescription(),
            'status' => $newTask->getStatus(),
            'createdAt' => $newTask->getCreatedAt(),
            'updatedAt' => $newTask->getUpdatedAt()
        ];

        // Add the new task to the existing array
        $tasks[] = $taskData;

        // Save all tasks to the JSON file
        $json = json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if (file_put_contents($fileJson, $json) === false) {
            echo "Error: Could not save the task.\n";
            break;
        }

        echo "Task created successfully!\n";
        echo "ID: " . $newTask->getId() . "\n";
        echo "Description: " . $newTask->getDescription() . "\n";
        echo "Status: " . $newTask->getStatus() . "\n";

        break;


    case "update":

        $id = $argv[2] ?? null;
        $newDescription = $argv[3] ?? null;

        if (!filter_var($id, FILTER_VALIDATE_INT) || !$newDescription || trim($newDescription) === '') {
            echo "Error: Please provide a valid task ID and a new description.\n";
            break;
        }

        $tasks = json_decode(file_get_contents($fileJson), true);

        if (!is_array($tasks)) {
            echo "Error: Invalid JSON file.\n";
            break;
        }

        $taskFound = false;

        foreach ($tasks as &$task) {

            if ($task['id'] == (int) $id) {

                $task['description'] = $newDescription;
                $task['updatedAt'] = date('Y-m-d H:i:s');

                $taskFound = true;
                break;
            }
        }

        unset($task);

        if (!$taskFound) {
            echo "Error: Task not found.\n";
            break;
        }

        file_put_contents(
            $fileJson,
            json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        echo "Task updated successfully!\n";

        break;


    case "delete":

        $id = $argv[2] ?? null;

        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            echo "Error: Please provide a valid task ID.\n";
            break;
        }

        $tasks = json_decode(file_get_contents($fileJson), true);

        if (!is_array($tasks)) {
            echo "Error: Invalid JSON file.\n";
            break;
        }

        $originalCount = count($tasks);

        // Remove the task with the specified ID
        $tasks = array_filter($tasks, function ($task) use ($id) {
            return $task['id'] != (int) $id;
        });

        if (count($tasks) === $originalCount) {
            echo "Error: Task not found.\n";
            break;
        }

        $tasks = array_values($tasks);

        file_put_contents(
            $fileJson,
            json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        echo "Task deleted successfully!\n";

        break;


    default:

        echo "Error: Unknown command.\n";
        echo "Available commands: add, update, delete.\n";

        break;
}
