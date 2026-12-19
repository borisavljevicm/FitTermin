<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainingTypeStoreRequest;
use App\Http\Requests\TrainingTypeUpdateRequest;
use App\Models\TrainingType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingTypeController extends Controller
{
    public function index(Request $request): Response
    {
        $trainingTypes = TrainingType::all();

        return view('trainingType.index', [
            'trainingTypes' => $trainingTypes,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('trainingType.create');
    }

    public function store(TrainingTypeStoreRequest $request): Response
    {
        $trainingType = TrainingType::create($request->validated());

        $request->session()->flash('trainingType.id', $trainingType->id);

        return redirect()->route('trainingTypes.index');
    }

    public function show(Request $request, TrainingType $trainingType): Response
    {
        return view('trainingType.show', [
            'trainingType' => $trainingType,
        ]);
    }

    public function edit(Request $request, TrainingType $trainingType): Response
    {
        return view('trainingType.edit', [
            'trainingType' => $trainingType,
        ]);
    }

    public function update(TrainingTypeUpdateRequest $request, TrainingType $trainingType): Response
    {
        $trainingType->update($request->validated());

        $request->session()->flash('trainingType.id', $trainingType->id);

        return redirect()->route('trainingTypes.index');
    }

    public function destroy(Request $request, TrainingType $trainingType): Response
    {
        $trainingType->delete();

        return redirect()->route('trainingTypes.index');
    }
}
