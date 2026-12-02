@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Tenant</h5>
    <form method="POST" action="{{ route('tenants.update',$tenant) }}">
      @csrf @method('PUT')
      <div class="mb-3">
        <label class="form-label">First name</label>
        <input name="first_name" value="{{ old('first_name',$tenant->first_name) }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Last name</label>
        <input name="last_name" value="{{ old('last_name',$tenant->last_name) }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" value="{{ old('email',$tenant->email) }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" value="{{ old('phone',$tenant->phone) }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">SSN (sensitive)</label>
        <input name="ssn" value="" class="form-control">
        <small class="form-text text-muted">Leave blank to keep existing. Enter to update.</small>
      </div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
@endsection
