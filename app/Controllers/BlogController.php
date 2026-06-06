<?php

namespace App\Controllers;

use App\Models\Blog;
use App\Services\CsrfService;
use Framework\Response;
use Framework\ResponseFactory;
use Framework\Request;
use App\Repositories\BlogRepositoryInterface;

class BlogController
{
    private ResponseFactory $responseFactory;
    private BlogRepositoryInterface $blogRepository;
    public function __construct(
        ResponseFactory $responseFactory,
        BlogRepositoryInterface $blogRepository,
        private CsrfService $csrfService
    ) {
        $this->responseFactory = $responseFactory;
        $this->blogRepository = $blogRepository;
    }
    public function faq(): Response
    {
        return $this->responseFactory->view('faq.html.twig');
    }

    public function index(): Response
    {
        $isOwner = isset($_SESSION['role']) && $_SESSION['role'] === 'owner';
        $blogposts = $isOwner ? $this->blogRepository->findAll() : $this->blogRepository->findPublished();
        return $this->responseFactory->view('blog/index.html.twig', ['blogposts' => $blogposts, 'isOwner' => $isOwner]);
    }
    public function show(Request $request): Response
    {
        $id = (int) $request->get('id');
        $post = $this->blogRepository->findOne($id);
        $isOwner = isset($_SESSION['role']) && $_SESSION['role'] === 'owner';
        return $this->responseFactory->view('blog/show.html.twig', ['post' => $post, 'isOwner' => $isOwner]);
    }
    public function createForm(Request $request): Response
    {
        return $this->responseFactory->view('blog/create.html.twig', ['csrftoken' => $this->csrfService->getToken()]);
    }
    public function create(Request $request): Response
    {
        $title = $request->get('title');
        $blog = $request->get('blog');
        $status = 'published';
        if (empty($title) || empty($blog)) {
            return $this->responseFactory->view(
                'blog/create.html.twig',
                ['error' => 'Please fill in all fields', 'csrftoken' => $this->csrfService->getToken()]
            );
        }
        $this->blogRepository->create($title, $blog, $status);
        return $this->responseFactory->redirect('/blog');
    }
    public function editForm(Request $request): Response
    {
        $id = (int) $request->get('id');
        $post = $this->blogRepository->findOne($id);
        if (!$post) {
            return $this->responseFactory->redirect('/blog');
        }
        return $this->responseFactory->view(
            'blog/edit.html.twig',
            ['post' => $post, 'csrftoken' => $this->csrfService->getToken()]
        );
    }
    public function edit(Request $request): Response
    {
        $id = (int) $request->get('id');
        $title = $request->get('title');
        $blog = $request->get('blog');
        if (empty($title) || empty($blog)) {
            $post = $this->blogRepository->findOne($id);
            return $this->responseFactory->view(
                'blog/edit.html.twig',
                ['post' => $post, 'error' => 'Please fill in all fields', 'csrftoken' => $this->csrfService->getToken()]
            );
        }
        $this->blogRepository->update($id, $title, $blog);
        return $this->responseFactory->redirect('/blog');
    }
    public function delete(Request $request): Response
    {
         $id = (int) $request->get('id');
        $this->blogRepository->delete($id);
        return $this->responseFactory->redirect('/blog');
    }
    public function publish(Request $request): Response
    {
        $id = (int) $request->get('id');
        $this->blogRepository->updateStatus($id, 'published');
        return $this->responseFactory->redirect('/blog');
    }
    public function unpublish(Request $request): Response
    {
        $id = (int) $request->get('id');
        $this->blogRepository->updateStatus($id, 'draft');
        return $this->responseFactory->redirect('/blog');
    }
}
