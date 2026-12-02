@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Two-Factor Verification</h5>
    <form method="POST" action="{{ route('2fa.verify') }}">
      @csrf
      <div class="mb-3"><label class="form-label">Code</label><input name="code" class="form-control" required></div>
      <button class="btn btn-primary">Verify</button>
    </form>
  </div>
</div>
@endsection
