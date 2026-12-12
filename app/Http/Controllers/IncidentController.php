<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncidentController extends Controller
{
    /**
     * View Incident List, with Search & Filter (extension).
     */
    public function index(Request $request)
    {
        $query = Incident::with(['category', 'reporter']);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('reference_no', 'like', "%{$search}%")
                    ->orWhere('affected_asset', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($severity = $request->query('severity')) {
            $query->where('severity', $severity);
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $incidents = $query->latest('date_detected')->latest('id')->paginate(10)->withQueryString();

        return view('incidents.index', [
            'incidents' => $incidents,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Record Incident – step 1: display the form.
     */
    public function create()
    {
        return view('incidents.create', [
            'incident' => new Incident(['status' => 'Open', 'date_detected' => now()]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Record Incident – validate and save.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['reported_by'] = $request->user()->id;

        $incident = Incident::create($data);

        $message = "Incident {$incident->reference_no} has been recorded.";
        if ($incident->isCritical()) {
            // Alternative flow A2: critical incident alert
            return redirect()->route('incidents.show', $incident)
                ->with('success', $message)
                ->with('warning', 'CRITICAL incident recorded. Please notify the IT Team Lead immediately.');
        }

        return redirect()->route('incidents.show', $incident)->with('success', $message);
    }

    public function show(Incident $incident)
    {
        $incident->load(['category', 'reporter']);

        return view('incidents.show', compact('incident'));
    }

    public function edit(Incident $incident)
    {
        return view('incidents.edit', [
            'incident' => $incident,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Incident $incident)
    {
        $incident->update($this->validated($request));

        return redirect()->route('incidents.show', $incident)
            ->with('success', "Incident {$incident->reference_no} has been updated.");
    }

    /**
     * Delete Incident – IT Team Lead only.
     */
    public function destroy(Request $request, Incident $incident)
    {
        abort_unless($request->user()->isLead(), 403, 'Only the IT Team Lead can delete incident records.');

        $ref = $incident->reference_no;
        $incident->delete();

        return redirect()->route('incidents.index')->with('success', "Incident {$ref} has been deleted.");
    }

    /**
     * Business rules for an incident record (shared by create and update).
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'severity' => ['required', Rule::in(Incident::SEVERITIES)],
            'status' => ['required', Rule::in(Incident::STATUSES)],
            'affected_asset' => ['required', 'string', 'max:100'],
            'date_detected' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'action_taken' => ['nullable', 'string', 'max:2000'],
        ], [
            'date_detected.before_or_equal' => 'The date detected cannot be in the future.',
            'category_id.required' => 'Please select a category.',
        ]);
    }
}
