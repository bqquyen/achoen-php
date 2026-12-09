@props(['active','activeLabel' => 'Đang làm','inactiveLabel' => 'Đã nghỉ'])
<span @class(['badge', 'approved' => $active])>{{ $active ? $activeLabel : $inactiveLabel }}</span>
