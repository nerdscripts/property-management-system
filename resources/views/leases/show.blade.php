@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Lease: Unit {{ optional($lease->unit)->unit_number }}</h5>
    <p><strong>Tenant:</strong> {{ optional($lease->tenant)->first_name }} {{ optional($lease->tenant)->last_name }}</p>
    <p><strong>Period:</strong> {{ $lease->start_date->toDateString() }} to {{ optional($lease->end_date)->toDateString() ?? 'ongoing' }}</p>
    <p><strong>Rent:</strong> {{ $lease->rent }}</p>
    <h6>Payments</h6>
    <ul>
      @foreach($lease->payments as $p)
        <li>{{ $p->amount }} on {{ $p->paid_at? $p->paid_at->toDateString() : $p->created_at->toDateString() }}</li>
      @endforeach
    </ul>
  </div>
</div>
@endsection
