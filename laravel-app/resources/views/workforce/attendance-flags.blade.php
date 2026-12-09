@if($row['late_minutes'] || $row['early_leave_minutes'])
    <div class="wf-flags">
        @if($row['late_minutes'])<span class="badge pending">Muộn {{ $row['late_minutes'] }} phút</span>@endif
        @if($row['early_leave_minutes'])<span class="badge pending">Về sớm {{ $row['early_leave_minutes'] }} phút</span>@endif
    </div>
@endif
