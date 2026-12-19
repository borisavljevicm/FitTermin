<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrainingSessionStoreRequest;
use App\Http\Requests\Api\TrainingSessionUpdateRequest;
use App\Http\Resources\Api\TrainingSessionCollection;
use App\Http\Resources\Api\TrainingSessionResource;
use App\Models\TrainingSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * REST API resurs /api/training-sessions (CRUD nad terminima).
 */
class TrainingSessionController extends Controller
{
    /** GET /api/training-sessions → 200 */
    public function index(): TrainingSessionCollection
    {
        $trainingSessions = TrainingSession::with(['trainingType', 'room', 'trainer'])
            ->withBookedCount()
            ->orderBy('starts_at')
            ->get();

        return new TrainingSessionCollection($trainingSessions);
    }

    /** POST /api/training-sessions → 201 (ili 422 pri grešci validacije) */
    public function store(TrainingSessionStoreRequest $request): JsonResponse
    {
        $trainingSession = TrainingSession::create($request->validated());

        return (new TrainingSessionResource($this->loadDetails($trainingSession)))
            ->response()
            ->setStatusCode(201);
    }

    /** GET /api/training-sessions/{id} → 200 (ili 404) */
    public function show(TrainingSession $trainingSession): TrainingSessionResource
    {
        return new TrainingSessionResource($this->loadDetails($trainingSession));
    }

    /** PUT/PATCH /api/training-sessions/{id} → 200 (ili 404, 422) */
    public function update(TrainingSessionUpdateRequest $request, TrainingSession $trainingSession): TrainingSessionResource
    {
        $trainingSession->update($request->validated());

        return new TrainingSessionResource($this->loadDetails($trainingSession));
    }

    /** DELETE /api/training-sessions/{id} → 204 (ili 404) */
    public function destroy(TrainingSession $trainingSession): Response
    {
        $trainingSession->delete();

        return response()->noContent();
    }

    private function loadDetails(TrainingSession $trainingSession): TrainingSession
    {
        return $trainingSession->load(['trainingType', 'room', 'trainer'])->loadBookedCount();
    }
}
