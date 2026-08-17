@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Setup Two-Factor Authentication</h5>
    <p>Scan this QR into your authenticator app (or use secret below), then enter a code to confirm.</p>
    <div>{!! $qr !!}</div>
    <p><strong>Secret:</strong> {{ $secret }}</p>
    <form method="POST" action="{{ route('2fa.confirm') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Authenticator code</label>
        <input name="code" class="form-control" required>
      </div>
      <button class="btn btn-primary">Confirm</button>
    </form>
  </div>
</div>
@endsection
