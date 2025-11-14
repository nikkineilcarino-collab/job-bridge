<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('skills', SkillController::class)->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::apiResource('applicants', ApplicantController::class);
    Route::get('applicants/{applicant}/recommendations', [ApplicantController::class, 'recommendations']);

    Route::apiResource('employers', EmployerController::class);
    Route::get('employers/{employer}/analytics', [EmployerController::class, 'analytics']);

    Route::apiResource('jobs', JobController::class);
    Route::get('jobs/{job}/matches', [JobController::class, 'matches']);
    Route::post('jobs/{job}/instant-apply', [JobController::class, 'instantApply']);
    Route::post('jobs/{job}/restore', [JobController::class, 'restore'])->middleware('role:admin');
    Route::delete('jobs/{job}/force', [JobController::class, 'forceDelete'])->middleware('role:admin');
    Route::get('analytics/jobs', [JobController::class, 'analytics']);

    Route::apiResource('applications', ApplicationController::class);
    Route::post('applications/{application}/restore', [ApplicationController::class, 'restore'])->middleware('role:admin,employer');
    Route::delete('applications/{application}/force', [ApplicationController::class, 'forceDelete'])->middleware('role:admin');
    Route::get('applications/{application}/timeline', [ApplicationController::class, 'timeline']);

    Route::apiResource('interviews', InterviewController::class);

    Route::apiResource('disputes', DisputeController::class);
    Route::post('disputes/{dispute}/resolve', [DisputeController::class, 'resolve'])->middleware('role:admin');
});
