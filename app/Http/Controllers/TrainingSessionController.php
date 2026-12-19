<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainingSessionStoreRequest;
use App\Http\Requests\TrainingSessionUpdateRequest;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingSessionController extends Controller
{
    public function index(Request $request): Response
    {
        $trainingSessions = TrainingSession::all();

        return view('trainingSession.index', [
            'trainingSessions' => $trainingSessions,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('trainingSession.create');
    }

    public function store(TrainingSessionStoreRequest $request): Response
    {
        $trainingSession = TrainingSession::create($request->validated());

        $request->session()->flash('trainingSession.id', $trainingSession->id);

        return redirect()->route('trainingSessions.index');
    }

    public function show(Request $request, TrainingSession $trainingSession): Response
    {
        return view('trainingSession.show', [
            'trainingSession' => $trainingSession,
        ]);
    }

    public function edit(Request $request, TrainingSession $trainingSession): Response
    {
        return view('trainingSession.edit', [
            'trainingSession' => $trainingSession,
        ]);
    }

    public function update(TrainingSessionUpdateRequest $request, TrainingSession $trainingSession): Response
    {
        $trainingSession->update($request->validated());

        $request->session()->flash('trainingSession.id', $trainingSession->id);

        return redirect()->route('trainingSessions.index');
    }

    public function destroy(Request $request, TrainingSession $trainingSession): Response
    {
        $trainingSession->delete();

        return redirect()->route('trainingSessions.index');
    }
}
