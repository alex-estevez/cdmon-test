<?php

namespace App\Http\Controllers;

use App\DomainTasks\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class TasksController extends Controller
{
    public function __construct(
        readonly private TaskService $taskService
    ) {}
    public function show(): Response
    {
        $result = $this->taskService->getAll();

        // Use a DTO to transform the Task[] array of tasks inside $result to a propper HTTP response.
    }

    public function create(Request $request): Response
    {
        $data = $request->json()->all(); // Extract data from Request

        // Use Some HTTP level Validation

        $this->taskService->create(); // Create the Task (Service must do Busines Logic validation.

    }
}
