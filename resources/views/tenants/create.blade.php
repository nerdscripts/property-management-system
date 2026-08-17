@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">New Tenant</h5>
    <form method="POST" action="{{ route('tenants.store') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">First name</label>
        <input name="first_name" value="{{ old('first_name') }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Last name</label>
        <input name="last_name" value="{{ old('last_name') }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" value="{{ old('phone') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">SSN (sensitive)</label>
        <input name="ssn" value="{{ old('ssn') }}" class="form-control">
        <small class="form-text text-muted">SSN will be encrypted at rest.</small>
      </div>
      <button class="btn btn-primary">Create Tenant</button>
    </form>
  </div>
</div>
@endsection
