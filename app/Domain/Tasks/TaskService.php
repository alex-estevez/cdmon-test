<?php

namespace App\DomainTasks;

use App\Infrastructure\TasksRepository;

class TaskService
{
 // Do busines Logic, using repository
    public function __construct(
        readonly private TasksRepository $tasksRepository,
    )
    {}

    public function getAll(/*filters*/): array
    {
        return $this->tasksRepository->getAll(/*filters*/);
    }
}