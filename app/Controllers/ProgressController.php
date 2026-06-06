<?php

namespace App\Controllers;

use App\Services\CsrfService;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use App\Repositories\CourseRepositoryInterface;

class ProgressController
{
    public function __construct(
        private ResponseFactory $responseFactory,
        private CourseRepositoryInterface $courseRepository,
        private CsrfService $csrfService
    ) {
    }
    public function index(): Response
    {
        $isOwner = isset($_SESSION['role']) && $_SESSION['role'] === 'owner';
        $courses = $this->courseRepository->findAll();
        return $this->responseFactory->view('progress/index.html.twig', ['courses' => $courses, 'isOwner' => $isOwner]);
    }

    public function editForm(Request $request): Response
    {
        $id = (int)$request->get('id');
        $course = $this->courseRepository->findOne($id);
        if (empty($course)) {
            return $this->responseFactory->redirect('/progress');
        }
        return $this->responseFactory->view('progress/edit.html.twig', ['course' => $course,
            'csrftoken' => $this->csrfService->getToken()]);
    }
    public function apiPage(): Response
    {
        return $this->responseFactory->view('progress/api.html.twig');
    }

    public function edit(Request $request): Response
    {
        $id = (int)$request->get('id');
        $courseName = $request->get('name');
        $grade = $request->get('grade');
        $ec = $request->get('ec');
        $quarter = $request->get('quarter');
        $test = $request->get('test');
        $passed = (int) $request->get('passed') == '1' ? 1 : 0;
        if (empty($courseName) || empty($grade) || empty($ec) || empty($quarter) || empty($test)) {
            $course = $this->courseRepository->findOne($id);
            return $this->responseFactory->view(
                '/progress/edit.html.twig',
                ['course' => $course, 'error' => 'vul alle velden in', 'csrftoken' => $this->csrfService->getToken()]
            );
        }
        $this->courseRepository->update($id, $courseName, $grade, $ec, $quarter, $test, $passed);
        return $this->responseFactory->redirect('/progress');
    }
}
