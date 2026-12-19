<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrainingSessionStoreRequest;
use App\Http\Requests\Api\TrainingSessionUpdateRequest;
use App\Http\Requests\TrainingSessionStoreRequest;
use App\Http\Requests\TrainingSessionUpdateRequest;
use App\Http\Resources\Api\TrainingSessionCollection;
use App\Http\Resources\Api\TrainingSessionResource;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TrainingSessionController extends Controller
{
    public function index(Request $request): Response
    {
        $trainingSessions = TrainingSession::all();

        return new TrainingSessionCollection($trainingSessions);
    }

    public function store(TrainingSessionStoreRequest $request): Response
    {
        $trainingSession = TrainingSession::create($request->validated());

        return new TrainingSessionResource($trainingSession);
    }

    public function show(Request $request, TrainingSession $trainingSession): Response
    {
        return new TrainingSessionResource($trainingSession);
    }

    public function update(TrainingSessionUpdateRequest $request, TrainingSession $trainingSession): Response
    {
        $trainingSession->update($request->validated());

        return new TrainingSessionResource($trainingSession);
    }

    public function destroy(Request $request, TrainingSession $trainingSession): Response
    {
        $trainingSession->delete();

        return response()->noContent();
    }
}
