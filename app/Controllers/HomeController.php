<?php

namespace App\Controllers;

use App\Repositories\BiographyRepositoryInterface;
use App\Services\CsrfService;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use App\Models\Biography;

class HomeController
{
    private ResponseFactory $responseFactory;

    public function __construct(
        ResponseFactory $responseFactory,
        private BiographyRepositoryInterface $biographyRepository
    ) {
        $this->responseFactory = $responseFactory;
    }

    public function index(): Response
    {
        $bio1 = $this->biographyRepository->findOne(1);
        $bio2 = $this->biographyRepository->findOne(2);
        $bio3 = $this->biographyRepository->findOne(3);
        $isOwner = isset($_SESSION['role']) && $_SESSION['role'] === 'owner';
        return $this->responseFactory->view(
            "index.html.twig",
            ['bio1' => $bio1, 'bio2' => $bio2, 'bio3' => $bio3, 'isOwner' => $isOwner]
        );
    }

    public function about(): Response
    {
        return $this->responseFactory->view("about.html.twig");
    }
    public function edit(Request $request): Response
    {
        $isOwner = isset($_SESSION['role']) && $_SESSION['role'] === 'owner';
        if (!$isOwner) {
            return $this->responseFactory->redirect('/');
        }
        $this->biographyRepository->update((int)$request->get('id1'), trim((string)$request->get('bio1')));
        $this->biographyRepository->update((int)$request->get('id2'), trim((string)$request->get('bio2')));
        $this->biographyRepository->update((int)$request->get('id3'), trim((string)$request->get('bio3')));
        return $this->responseFactory->redirect('/');
    }
    public function editForm(): Response
    {
        $isOwner = isset($_SESSION['role']) && $_SESSION['role'] === 'owner';
        if (!$isOwner) {
            return $this->responseFactory->redirect('/');
        }
        return $this->responseFactory->view(
            "edit.html.twig",
            ['bio1' => $this->biographyRepository->findOne(1), 'bio2' => $this->biographyRepository->findOne(2)
            , 'bio3' => $this->biographyRepository->findOne(3)]
        );
    }
}
