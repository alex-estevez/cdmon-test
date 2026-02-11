<?php

namespace App\Infrastructure;

use App\DomainTasks\Task;

class TasksRepository implements  XX // Have to check how is in Laravel. Decouple DB specific like Mysql from busines Logic
{
    /**
     * @return Task[]
     */
    public function getAll(/* Filters*/): array
    {
        return [];
    }
}