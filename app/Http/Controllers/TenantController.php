<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Http\Requests\TenantRequest;

class TenantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','verified','2fa']);
    }

    public function index()
    {
        $tenants = Tenant::latest()->paginate(15);
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('tenants.create');
    }

    public function store(TenantRequest $request)
    {
        $tenant = Tenant::create($request->validated());
        activity()->causedBy($request->user())->performedOn($tenant)->log('created tenant');
        return redirect()->route('tenants.index')->with('success','Tenant created');
    }

    public function show(Tenant $tenant)
    {
        return view('tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        return view('tenants.edit', compact('tenant'));
    }

    public function update(TenantRequest $request, Tenant $tenant)
    {
        $tenant->update($request->validated());
        activity()->causedBy($request->user())->performedOn($tenant)->log('updated tenant');
        return redirect()->route('tenants.show', $tenant)->with('success','Tenant updated');
    }

    public function destroy(Request $request, Tenant $tenant)
    {
        activity()->causedBy($request->user())->performedOn($tenant)->log('deleted tenant');
        $tenant->delete();
        return redirect()->route('tenants.index')->with('success','Tenant deleted');
    }
}
