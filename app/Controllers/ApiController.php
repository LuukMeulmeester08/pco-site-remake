<?php
namespace App\Controllers;

use App\Models\Course;
use App\Repositories\CourseRepositoryInterface;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;

class ApiController extends ApiBaseController
{
private CourseRepositoryInterface $courseRepository;

public function __construct(
ResponseFactory $responseFactory,
CourseRepositoryInterface $courseRepository
) {
parent::__construct($responseFactory);
$this->courseRepository = $courseRepository;
}

public function courses(Request $request): Response
{
$course = $this->courseRepository->findAll();

$data = array_map([$this, 'courseToArray'], $course);

return $this->apiJson(
'course',
$data,
$request->path,
total: count($data)
);
}

public function courseItem(Request $request): Response
{
$id = (int)$request->get('id');

$course = $this->courseRepository->findOne($id);

if ($course === null) {
return $this->apiError(
'course',
'course record not found',
$request->path,
404,
'/api/course'
);
}

return $this->apiJson(
'course',
$this->courseToArray($course),
$request->path,
'/api/course'
);
}

/** @return array<string, mixed> */
private function courseToArray(Course $course): array
{
         return [
        'id' => $course->id,
        'name' => $course->name,
        'quarter' => $course->quarter,
        'test' => $course->test,
        'grade' => $course->grade,
        'ec' => $course->ec,
        'passed' => $course->passed,
         ];
     }
}
