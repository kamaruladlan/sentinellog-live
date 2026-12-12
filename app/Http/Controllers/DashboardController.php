<?php

namespace App\Http\Controllers;

use App\Models\Incident;

class DashboardController extends Controller
{
    public function index()
    {
        $byStatus = [];
        foreach (Incident::STATUSES as $status) {
            $byStatus[$status] = Incident::where('status', $status)->count();
        }

        $bySeverity = [];
        foreach (Incident::SEVERITIES as $severity) {
            $bySeverity[$severity] = Incident::where('severity', $severity)->count();
        }

        // Unresolved High/Critical incidents that need attention first.
        $urgent = Incident::with('category')
            ->whereIn('severity', ['High', 'Critical'])
            ->whereIn('status', ['Open', 'Investigating'])
            ->orderByRaw("CASE WHEN severity = 'Critical' THEN 0 ELSE 1 END")
            ->latest('date_detected')
            ->take(5)
            ->get();

        return view('dashboard', [
            'total' => Incident::count(),
            'byStatus' => $byStatus,
            'bySeverity' => $bySeverity,
            'urgent' => $urgent,
        ]);
    }
}
