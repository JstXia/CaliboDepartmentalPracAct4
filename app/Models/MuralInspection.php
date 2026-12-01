<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['mural_code', 'mural_name', 'site_type', 'inspection_date', 'condition', 'affected_area_percent', 'inspection_notes', 'follow_up_priority'])]
class MuralInspection extends Model
{
    public const SITE_TYPES = ['Park', 'School', 'Public Market', 'Community Center'];
    public const CONDITIONS = ['Good', 'Faded', 'Peeling', 'Damaged'];
    public const PRIORITIES = ['Urgent', 'Scheduled', 'Routine'];

    protected function casts(): array
    {
        return ['inspection_date' => 'date', 'affected_area_percent' => 'integer'];
    }

    public static function calculatePriority(string $condition, int $affectedAreaPercent): string
    {
        // Apply the rules in order: damage or >=50% wins; peeling or >=20% is next; all else is Routine.
        if ($condition === 'Damaged' || $affectedAreaPercent >= 50) {
            return 'Urgent';
        }

        if ($condition === 'Peeling' || $affectedAreaPercent >= 20) {
            return 'Scheduled';
        }

        return 'Routine';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
