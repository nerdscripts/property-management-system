@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Tenant: {{ $tenant->first_name }} {{ $tenant->last_name }}</h5>
    <p><strong>Email:</strong> {{ $tenant->email }}</p>
    <p><strong>Phone:</strong> {{ $tenant->phone }}</p>
    <p><strong>Leases:</strong></p>
    <ul>
      @foreach($tenant->leases as $lease)
        <li><a href="{{ route('leases.show',$lease) }}">Unit {{ optional($lease->unit)->unit_number ?? 'N/A' }} — {{ $lease->start_date->toDateString() }} to {{ optional($lease->end_date)->toDateString() ?? 'ongoing' }}</a></li>
      @endforeach
    </ul>
  </div>
</div>
@endsection
