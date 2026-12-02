@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Payments</h3>
  <a href="{{ route('payments.create') }}" class="btn btn-primary">Record Payment</a>
</div>
<table class="table table-striped">
  <thead><tr><th>Lease</th><th>Tenant</th><th>Amount</th><th>Paid at</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($payments as $p)
      <tr>
        <td><a href="{{ route('leases.show',$p->lease) }}">Lease #{{ $p->lease_id }}</a></td>
        <td>{{ optional($p->lease->tenant)->first_name }} {{ optional($p->lease->tenant)->last_name }}</td>
        <td>{{ $p->amount }}</td>
        <td>{{ $p->paid_at? $p->paid_at->toDateString() : '—' }}</td>
        <td>
          <a href="{{ route('payments.show',$p) }}" class="btn btn-sm btn-outline-secondary">View</a>
          <a href="{{ route('payments.edit',$p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $payments->links() }}
@endsection
