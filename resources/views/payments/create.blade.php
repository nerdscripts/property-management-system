@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Record Payment</h5>
    <form method="POST" action="{{ route('payments.store') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Lease</label>
        <select name="lease_id" class="form-select" required>
          <option value="">Choose lease</option>
          @foreach($leases as $lease)
            <option value="{{ $lease->id }}">#{{ $lease->id }} — {{ optional($lease->tenant)->first_name }} {{ optional($lease->tenant)->last_name }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" name="amount" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Method</label>
        <input name="method" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Paid at</label>
        <input type="date" name="paid_at" class="form-control">
      </div>
      <button class="btn btn-primary">Record</button>
    </form>
  </div>
</div>
@endsection
