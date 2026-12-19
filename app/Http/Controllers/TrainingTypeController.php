<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainingTypeStoreRequest;
use App\Http\Requests\TrainingTypeUpdateRequest;
use App\Models\TrainingType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrainingTypeController extends Controller
{
    public function index(): View
    {
        $trainingTypes = TrainingType::withCount('trainingSessions')->orderBy('name')->get();

        return view('trainingType.index', [
            'trainingTypes' => $trainingTypes,
        ]);
    }

    public function create(): View
    {
        return view('trainingType.create');
    }

    public function store(TrainingTypeStoreRequest $request): RedirectResponse
    {
        TrainingType::create($request->validated());

        return redirect()->route('training-types.index')->with('success', 'Tip treninga je sačuvan.');
    }

    public function show(TrainingType $trainingType): View
    {
        $trainingType->loadCount('trainingSessions');

        return view('trainingType.show', [
            'trainingType' => $trainingType,
        ]);
    }

    public function edit(TrainingType $trainingType): View
    {
        return view('trainingType.edit', [
            'trainingType' => $trainingType,
        ]);
    }

    public function update(TrainingTypeUpdateRequest $request, TrainingType $trainingType): RedirectResponse
    {
        $trainingType->update($request->validated());

        return redirect()->route('training-types.index')->with('success', 'Tip treninga je izmenjen.');
    }

    public function destroy(TrainingType $trainingType): RedirectResponse
    {
        // Tip koji ima termine ne sme da se obriše (restrict).
        if ($trainingType->trainingSessions()->exists()) {
            return redirect()->route('training-types.index')
                ->with('error', 'Tip treninga ne može da se obriše jer postoje termini tog tipa.');
        }

        $trainingType->delete();

        return redirect()->route('training-types.index')->with('success', 'Tip treninga je obrisan.');
    }
}
