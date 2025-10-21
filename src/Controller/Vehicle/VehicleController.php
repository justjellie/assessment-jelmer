<?php

namespace App\Controller\Vehicle;

use App\Entity\Vehicle;
use App\Dto\Form\Vehicle\VehicleDto;
use App\Form\Vehicle\VehicleType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Factory\Vehicle\VehicleFactory;
// use Symfony\Component\Security\Http\Attribute\Security;

#[Route('/voertuigen', name: 'vehicle_')]
class VehicleController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    // #[Security("is_granted('VEHICLE_READ') and user.isVerified()")]
    public function index(): Response
    {
        return $this->render('vehicles/overview.html.twig', []);
    }


    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    // #[Security("is_granted('VEHICLE_READ')")]
    public function show(Vehicle $vehicle): Response
    {
        $vehicleMaintenanceStatus = [];

        return $this->render('vehicles/record.html.twig', [
            'vehicle_data' => $vehicle,
            'vehicle_maintenance_status' => $vehicleMaintenanceStatus
        ]);
    }

    #[Route('/create', name: 'create', methods: ['GET', 'POST'])]
    // #[Security("is_granted('VEHICLE_MODIFY')")]
    public function create(Request $request, VehicleFactory $vehicleFactory): Response
    {
        $form = $this->createForm(VehicleType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $vehicle = $vehicleFactory->createVehicle($form->getData());

            return $this->redirectToRoute('vehicle_show', ['id' => $vehicle->getId()]);
        }

        return $this->render('vehicles/create_update.html.twig', [
            'type' => 'create',
            'form' => $form->createView()
        ]);
    }

    #[Route('/update/{id}', name: 'update', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    // #[Security("is_granted('VEHICLE_MODIFY')")]
    public function update(Request $request, Vehicle $vehicle, VehicleFactory $vehicleFactory): Response
    {
        $vehicleDto = VehicleDto::fromEntity($vehicle);

        $form = $this->createForm(
            VehicleType::class,
            $vehicleDto
        );
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $vehicle = $vehicleFactory->updateVehicle($vehicle, $form->getData());

            return $this->redirectToRoute('vehicle_show', ['id' => $vehicle->getId()]);
        }

        return $this->render('vehicles/create_update.html.twig', [
            'type' => 'update',
            'form' => $form->createView()
        ]);
    }
}