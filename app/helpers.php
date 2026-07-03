<?php

use App\Models\ActivityLog;
use Illuminate\Http\Request;

if (!function_exists('activity_log')) {
    function activity_log($user, string $action, string $modelType, ?int $modelId, string $description, $oldValues = null, $newValues = null, ?Request $request = null): void
    {
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}

if (!function_exists('short_number')) {
    function short_number(int|float|null $number): string
    {
        if ($number === null) return '0';
        $number = (int) $number;

        if ($number >= 1_000_000_000) {
            return number_format($number / 1_000_000_000, 1) . 'M';
        }
        if ($number >= 1_000_000) {
            return number_format($number / 1_000_000, $number % 1_000_000 === 0 ? 0 : 1) . 'jt';
        }
        if ($number >= 1_000) {
            return number_format($number / 1_000, $number % 1_000 === 0 ? 0 : 1) . 'k';
        }
        return (string) $number;
    }
}
