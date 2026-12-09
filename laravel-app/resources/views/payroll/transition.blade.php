@if($row->status !== 'paid' && $row->payrollPeriod->status !== 'locked')
    <form method="post" action="{{ route('payroll.update', $row) }}" data-phase-confirm="{{ $row->status === 'draft' ? 'Xác nhận bảng lương' : 'Ghi nhận đã thanh toán' }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="{{ $row->status === 'draft' ? 'confirmed' : 'paid' }}">
        @if($row->status === 'draft')<input type="hidden" name="review_version" value="{{ $row->review_version }}">@endif
        <button class="button button-small button-primary" type="submit" @disabled($blocked)>{{ $row->status === 'draft' ? 'Xác nhận' : 'Ghi đã thanh toán' }}</button>
    </form>
@endif
