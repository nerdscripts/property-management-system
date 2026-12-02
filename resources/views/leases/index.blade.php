@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Leases</h3>
  <a href="{{ route('leases.create') }}" class="btn btn-primary">New Lease</a>
</div>
<table class="table table-striped">
  <thead><tr><th>Tenant</th><th>Unit</th><th>Start</th><th>End</th><th>Rent</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($leases as $l)
      <tr>
        <td>{{ optional($l->tenant)->first_name }} {{ optional($l->tenant)->last_name }}</td>
        <td>{{ optional($l->unit)->unit_number }}</td>
        <td>{{ $l->start_date->toDateString() }}</td>
        <td>{{ optional($l->end_date)->toDateString() }}</td>
        <td>{{ $l->rent }}</td>
        <td>
          <a href="{{ route('leases.show',$l) }}" class="btn btn-sm btn-outline-secondary">View</a>
          <a href="{{ route('leases.edit',$l) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $leases->links() }}
@endsection
