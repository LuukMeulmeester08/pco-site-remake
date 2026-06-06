<?php

namespace App\Models;

class Course
{
    public ?int $id;
    public ?string $name;
    public ?string $quarter;
    public ?string $test;
    public ?string $ec;

    public ?string $grade;
    public ?int $passed;
}
