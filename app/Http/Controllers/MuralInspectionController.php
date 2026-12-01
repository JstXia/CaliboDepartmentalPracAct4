<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class MuralInspectionController extends Controller
{
    public function index(): View
    {
        $inspections = MuralInspection::query()->orderByDesc('inspection_date')->orderByDesc('id')->paginate(12);
        return view('inspections.index', compact('inspections'));
    }
    public function create(): View { return view('inspections.create', ['inspection' => new MuralInspection()]); }
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['follow_up_priority'] = MuralInspection::calculatePriority($validated['condition'], (int) $validated['affected_area_percent']);
        // Assign the creator from the authenticated session; never accept user_id from request data.
        $request->user()->muralInspections()->create($validated);
        return redirect()->route('inspections.index')->with('success', 'Inspection added successfully.');
    }
    public function show(MuralInspection $inspection): View { return view('inspections.show', compact('inspection')); }
    public function edit(MuralInspection $inspection): View { return view('inspections.edit', compact('inspection')); }
    public function update(Request $request, MuralInspection $inspection): RedirectResponse
    {
        $validated = $this->validatedData($request, $inspection);
        $validated['follow_up_priority'] = MuralInspection::calculatePriority($validated['condition'], (int) $validated['affected_area_percent']);
        $inspection->update($validated);
        return redirect()->route('inspections.show', $inspection)->with('success', 'Inspection updated successfully.');
    }
    public function destroy(MuralInspection $inspection): RedirectResponse
    {
        $inspection->delete();
        return redirect()->route('inspections.index')->with('success', 'Inspection deleted successfully.');
    }
    private function validatedData(Request $request, ?MuralInspection $inspection = null): array
    {
        return $request->validate([
            'mural_code' => ['required', 'string', 'max:255', Rule::unique('mural_inspections', 'mural_code')->where(fn ($query) => $query->whereDate('inspection_date', Carbon::parse($request->input('inspection_date'))->toDateString()))->ignore($inspection?->id)],
            'mural_name' => ['required', 'string', 'max:255'],
            'site_type' => ['required', Rule::in(MuralInspection::SITE_TYPES)],
            'inspection_date' => ['required', 'date', 'before_or_equal:today'],
            'condition' => ['required', Rule::in(MuralInspection::CONDITIONS)],
            'affected_area_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'inspection_notes' => ['required', 'string', 'max:10000'],
        ], ['mural_code.unique' => 'This mural already has an inspection recorded for that date.', 'inspection_date.before_or_equal' => 'Inspection date must be today or earlier.']);
    }
}
