<?php

namespace App\Shared\UI;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class ApiController extends AbstractController
{
    #[Route('/api', name: 'api_home')]
    public function execute(): JsonResponse
    {
        return new JsonResponse('OK');
    }
}
