<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:scheduled,in_progress,completed,cancelled'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $records = MaintenanceRecord::query()
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($recordQuery) use ($search): void {
                    $recordQuery
                        ->where('asset_name', 'like', "%{$search}%")
                        ->orWhere('maintenance_type', 'like', "%{$search}%")
                        ->orWhere('service_provider', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
            ->orderByRaw('scheduled_date IS NULL')
            ->orderBy('scheduled_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $scheduledCount = MaintenanceRecord::query()->where('status', 'scheduled')->count();
        $inProgressCount = MaintenanceRecord::query()->where('status', 'in_progress')->count();
        $monthCost = MaintenanceRecord::query()
            ->where('status', 'completed')
            ->whereBetween('completed_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('cost');

        return view('maintenance.index', compact('records', 'filters', 'scheduledCount', 'inProgressCount', 'monthCost'));
    }

    public function create(): View
    {
        return view('maintenance.create');
    }

    public function store(Request $request): RedirectResponse
    {
        MaintenanceRecord::create($request->validate($this->rules()));

        return redirect()->route('maintenance-records.index')->with('success', 'Maintenance record created.');
    }

    public function edit(MaintenanceRecord $maintenanceRecord): View
    {
        return view('maintenance.edit', compact('maintenanceRecord'));
    }

    public function update(Request $request, MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $maintenanceRecord->update($request->validate($this->rules()));

        return redirect()->route('maintenance-records.index')->with('success', 'Maintenance record updated.');
    }

    public function destroy(MaintenanceRecord $maintenanceRecord): RedirectResponse
    {
        $maintenanceRecord->delete();

        return redirect()->route('maintenance-records.index')->with('success', 'Maintenance record deleted.');
    }

    private function rules(): array
    {
        return [
            'asset_name' => ['required', 'string', 'max:255'],
            'maintenance_type' => ['required', 'in:routine,repair,inspection,other'],
            'description' => ['required', 'string', 'max:2000'],
            'cost' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'status' => ['required', 'in:scheduled,in_progress,completed,cancelled'],
            'scheduled_date' => ['nullable', 'date'],
            'completed_date' => ['nullable', 'date', 'after_or_equal:scheduled_date'],
            'service_provider' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
