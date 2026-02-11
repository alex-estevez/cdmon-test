<?php

namespace App\DomainTasks;
use DateTimeImmutable;

class Task
{
    public function __construct(
        readonly public string $title,
        readonly public bool  $isDone,
        readonly public DateTimeImmutable $timestamp
    ) {}

    // NO id, just "domain data": ID maybe depends on infrastructure.
}