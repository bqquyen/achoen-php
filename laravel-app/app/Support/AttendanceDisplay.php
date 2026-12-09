<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class AttendanceDisplay
{
    public const LABELS = [
        'not_checked_in' => 'Chưa vào ca',
        'checked_in' => 'Đang làm',
        'completed' => 'Đã hoàn tất',
        'missing_checkout' => 'Thiếu giờ ra',
        'absent' => 'Vắng mặt',
        'requires_reconciliation' => 'Cần đối soát',
    ];

    public static function timestamp(?string $value, string $format = 'H:i:s d/m/Y'): string
    {
        return $value
            ? CarbonImmutable::parse($value)->setTimezone(config('attendance.timezone'))->format($format)
            : '—';
    }

    public static function duration(?int $seconds): string
    {
        if ($seconds === null) {
            return '—';
        }

        $parts = [];
        foreach ([3600 => 'giờ', 60 => 'phút', 1 => 'giây'] as $unit => $label) {
            if ($seconds >= $unit) {
                $parts[] = intdiv($seconds, $unit).' '.$label;
                $seconds %= $unit;
            }
        }

        return implode(' ', $parts) ?: '0 phút';
    }
}
