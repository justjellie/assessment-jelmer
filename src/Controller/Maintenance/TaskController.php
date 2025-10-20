<?php

namespace App\Controller\Maintenance;

use App\Dto\Form\Maintenance\TaskDto;
use App\Entity\Maintenance\Task;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Factory\Maintenance\TaskFactory;
use App\Form\Maintenance\TaskType;

#[Route('/onderhoudstype', name: 'maintenance_tasks_')]
class TaskController extends AbstractController
{
    public function __construct(
        private readonly TaskFactory $taskFactory
    ) {
    }

    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(): Response
    {
        $tasks = $this->taskFactory->getTasks();

        return $this->render('maintenance/task/overview.html.twig', [
            'tasks' => $tasks
        ]);
    }


    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Task $task): Response
    {
        return $this->render('maintenance/task/record.html.twig', [
            'task' => $task,
        ]);
    }

    #[Route('/create', name: 'create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        $form = $this->createForm(TaskType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $task = $this->taskFactory->createTask($form->getData());

            return $this->redirectToRoute('maintenance_tasks_show', ['id' => $task->getId()]);
        }

        return $this->render('maintenance/task/create_update.html.twig', [
            'type' => 'create',
            'form' => $form->createView()
        ]);
    }

    #[Route('/update/{id}', name: 'update', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function update(Request $request, Task $task): Response
    {
        $taskDto = TaskDto::fromEntity($task);

        $form = $this->createForm(
            TaskType::class,
            $taskDto
        );
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $task = $this->taskFactory->updateTask($task, $form->getData());

            return $this->redirectToRoute('maintenance_tasks_show', ['id' => $task->getId()]);
        }

        return $this->render('maintenance/task/create_update.html.twig', [
            'type' => 'update',
            'form' => $form->createView()
        ]);
    }
}