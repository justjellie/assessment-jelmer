<?php

declare(strict_types=1);

namespace App\Controller;

use App\Factory\Dashboard\DashboardFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/statstieken', name: 'dashboard_')]
class DashboardController extends AbstractController
{
    public function __construct(
        private readonly DashboardFactory $dashboardFactory
    ) {
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $statisticsData = $this->dashboardFactory->getGlobalStatistics();

        return $this->render('dashboard/index.html.twig', [
            'vehicle_data' => $statisticsData->getVehicleStatisticsDto(),
            'task_data' => $statisticsData->getTaskStatisticsDto(),
            'job_data' => $statisticsData->getJobStatisticsDto()
        ]);
    }
}