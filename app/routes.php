<?php

use App\Controllers\HomeController;
use App\Controllers\CarController;
use App\Controllers\CourseController;

$app->get("/", [HomeController::class, 'index']);

// Course Routes
$app->get("/courses", [CourseController::class, 'index']);
$app->get("/courses/create", [CourseController::class, 'create']);
$app->post("/courses", [CourseController::class, 'store']);
$app->get("/courses/{id}", [CourseController::class, 'show']);
$app->get("/courses/{id}/edit", [CourseController::class, 'edit']);
$app->post("/courses/{id}", [CourseController::class, 'update']);
$app->put("/courses/{id}", [CourseController::class, 'update']);
$app->delete("/courses/{id}", [CourseController::class, 'destroy']);
$app->post("/courses/{id}/delete", [CourseController::class, 'destroy']);



