@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">New Lease</h5>
    <form method="POST" action="{{ route('leases.store') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Tenant</label>
        <select name="tenant_id" class="form-select" required>
          <option value="">Choose tenant</option>
          @foreach($tenants as $t)
            <option value="{{ $t->id }}">{{ $t->first_name }} {{ $t->last_name }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Unit</label>
        <select name="unit_id" class="form-select" required>
          <option value="">Choose unit</option>
          @foreach($units as $u)
            <option value="{{ $u->id }}">{{ $u->unit_number }} ({{ optional($u->property)->name }})</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Start date</label>
        <input type="date" name="start_date" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">End date</label>
        <input type="date" name="end_date" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Rent</label>
        <input type="number" step="0.01" name="rent" class="form-control" required>
      </div>
      <button class="btn btn-primary">Create Lease</button>
    </form>
  </div>
</div>
@endsection
