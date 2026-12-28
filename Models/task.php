<?php

class Task implements JsonSerializable {
    private static int $nextId = 1;
    private int $id;
    public string $description;
    public string $status;

    public function __construct(
        string $description
    )
    {
        $this->id = self::$nextId++;
        $this->description = $description;
        $this->status = "toDo";
    }
    
    public function getId(): int {
        return $this->id;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function jsonSerialize(): mixed {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'status' => $this->status
        ];
    }
}