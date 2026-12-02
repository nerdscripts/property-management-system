@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Payment #{{ $payment->id }}</h5>
    <p><strong>Lease:</strong> <a href="{{ route('leases.show',$payment->lease) }}">#{{ $payment->lease_id }}</a></p>
    <p><strong>Amount:</strong> {{ $payment->amount }}</p>
    <p><strong>Paid at:</strong> {{ $payment->paid_at? $payment->paid_at->toDateString() : '—' }}</p>
  </div>
</div>
@endsection
