<?php
require_once __DIR__ . '/Models/task.php';

echo "Welcome to the System! \n\n";


$directoryJson = __DIR__ . '/tasks.json';
if (!is_dir($directoryJson)) {
    mkdir(dirname($directoryJson), 0755, true);
}

$command = $argv[1] ?? null;
$description = $argv[2] ?? null;

 switch ($command){

    case ("add"):
        $newTask = new Task("$description");
        $taskDescription = $newTask->getDescription();
        $taskStatus = $newTask->getStatus();
        
        json_encode($newTask);
        file_put_contents($directoryJson, json_encode($newTask), FILE_APPEND);
    
        echo "Task criada: $taskDescription - Status: $taskStatus";
        break;

    default:
        echo "Comando não reconhecido.";
        break;
}
