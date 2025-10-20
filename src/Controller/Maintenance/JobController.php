<?php

namespace App\Controller\Maintenance;

use App\Dto\Form\Maintenance\JobDto;
use App\Entity\Maintenance\Job;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Factory\Maintenance\JobFactory;
use App\Form\Maintenance\JobType;

#[Route('/onderhoudsbeurt', name: 'maintenance_jobs_')]
class JobController extends AbstractController
{
    public function __construct(
        private readonly JobFactory $jobFactory
    ) {
    }

    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(): Response
    {
        $jobs = $this->jobFactory->getAllJobs();
     
        return $this->render('maintenance/job/overview.html.twig', [
            'jobs' => $jobs
        ]);
    }


    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Job $job): Response
    {
        return $this->render('maintenance/job/record.html.twig', [
            'job' => $job,
        ]);
    }

    #[Route('/create', name: 'create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        $form = $this->createForm(JobType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $job = $this->jobFactory->createJob($form->getData());

            return $this->redirectToRoute('maintenance_jobs_show', ['id' => $job->getId()]);
        }

        return $this->render('maintenance/job/create_update.html.twig', [
            'type' => 'create',
            'form' => $form->createView()
        ]);
    }

    #[Route('/update/{id}', name: 'update', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function update(Request $request, Job $job): Response
    {
        $jobDto = JobDto::fromEntity($job);

        $form = $this->createForm(
            JobType::class,
            $jobDto
        );
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $job = $this->jobFactory->updateJob($job, $form->getData());

            return $this->redirectToRoute('maintenance_jobs_show', ['id' => $job->getId()]);
        }

        return $this->render('maintenance/job/create_update.html.twig', [
            'type' => 'update',
            'form' => $form->createView()
        ]);
    }
}