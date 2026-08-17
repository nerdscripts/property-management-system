@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Tenants</h3>
  <a href="{{ route('tenants.create') }}" class="btn btn-primary">New Tenant</a>
</div>
<table class="table table-striped">
  <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($tenants as $t)
      <tr>
        <td>{{ $t->first_name }} {{ $t->last_name }}</td>
        <td>{{ $t->email }}</td>
        <td>{{ $t->phone }}</td>
        <td>
          <a href="{{ route('tenants.show',$t) }}" class="btn btn-sm btn-outline-secondary">View</a>
          <a href="{{ route('tenants.edit',$t) }}" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="{{ route('tenants.destroy',$t) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
{{ $tenants->links() }}
@endsection
