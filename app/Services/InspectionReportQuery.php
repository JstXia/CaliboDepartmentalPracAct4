<?php

namespace App\Services;

use App\Models\MuralInspection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InspectionReportQuery
{
    public function build(Request $request): Builder
    {
        // Reuse this filtered query for the screen, PDF, and XLSX so every output contains matching records.
        $filters = $request->validate([
            'site_type' => ['nullable', 'string', 'in:'.implode(',', MuralInspection::SITE_TYPES)],
            'priority' => ['nullable', 'string', 'in:'.implode(',', MuralInspection::PRIORITIES)],
            'mural_code' => ['nullable', 'string', 'max:255'],
            'report' => ['nullable', 'string', 'in:register,urgent,site,history'],
        ]);
        return MuralInspection::query()
            ->when(($filters['report'] ?? null) === 'urgent', fn (Builder $query) => $query->where('follow_up_priority', 'Urgent'))
            ->when(($filters['report'] ?? null) === 'site' && empty($filters['site_type']), fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->when(($filters['report'] ?? null) === 'history' && empty($filters['mural_code']), fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->when($filters['site_type'] ?? null, fn (Builder $query, string $value) => $query->where('site_type', $value))
            ->when($filters['priority'] ?? null, fn (Builder $query, string $value) => $query->where('follow_up_priority', $value))
            ->when($filters['mural_code'] ?? null, fn (Builder $query, string $value) => $query->where('mural_code', $value))
            ->orderByDesc('inspection_date')->orderByDesc('id');
    }
}
