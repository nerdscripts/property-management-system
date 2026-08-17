<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Http\Request;
use App\Http\Requests\LeaseRequest;

class LeaseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','verified','2fa']);
    }

    public function index()
    {
        $leases = Lease::with(['tenant','unit.property'])->latest()->paginate(15);
        return view('leases.index', compact('leases'));
    }

    public function create()
    {
        $tenants = Tenant::orderBy('last_name')->get();
        $units = Unit::orderBy('unit_number')->get();
        return view('leases.create', compact('tenants','units'));
    }

    public function store(LeaseRequest $request)
    {
        $lease = Lease::create($request->validated());
        activity()->causedBy($request->user())->performedOn($lease)->log('created lease');
        return redirect()->route('leases.index')->with('success','Lease created');
    }

    public function show(Lease $lease)
    {
        $lease->load(['tenant','unit.property','payments']);
        return view('leases.show', compact('lease'));
    }

    public function edit(Lease $lease)
    {
        $tenants = Tenant::orderBy('last_name')->get();
        $units = Unit::orderBy('unit_number')->get();
        return view('leases.edit', compact('lease','tenants','units'));
    }

    public function update(LeaseRequest $request, Lease $lease)
    {
        $lease->update($request->validated());
        activity()->causedBy($request->user())->performedOn($lease)->log('updated lease');
        return redirect()->route('leases.show', $lease)->with('success','Lease updated');
    }

    public function destroy(Request $request, Lease $lease)
    {
        activity()->causedBy($request->user())->performedOn($lease)->log('deleted lease');
        $lease->delete();
        return redirect()->route('leases.index')->with('success','Lease deleted');
    }
}
