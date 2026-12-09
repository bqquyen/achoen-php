@props(['status', 'labels'])
<span @class(['badge', 'approved' => in_array($status, ['approved','paid'], true), 'pending' => in_array($status, ['pending','accepted'], true)])>{{ $labels[$status] ?? '—' }}</span>
