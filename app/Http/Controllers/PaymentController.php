<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Lease;
use Illuminate\Http\Request;
use App\Http\Requests\PaymentRequest;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','verified','2fa']);
    }

    public function index()
    {
        $payments = Payment::with('lease.tenant')->latest()->paginate(20);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $leases = Lease::with('tenant')->orderBy('start_date','desc')->get();
        return view('payments.create', compact('leases'));
    }

    public function store(PaymentRequest $request)
    {
        $payment = Payment::create($request->validated());
        activity()->causedBy($request->user())->performedOn($payment)->log('recorded payment');
        return redirect()->route('payments.index')->with('success','Payment recorded');
    }

    public function show(Payment $payment)
    {
        $payment->load('lease.tenant');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $leases = Lease::with('tenant')->orderBy('start_date','desc')->get();
        return view('payments.edit', compact('payment','leases'));
    }

    public function update(PaymentRequest $request, Payment $payment)
    {
        $payment->update($request->validated());
        activity()->causedBy($request->user())->performedOn($payment)->log('updated payment');
        return redirect()->route('payments.show', $payment)->with('success','Payment updated');
    }

    public function destroy(Request $request, Payment $payment)
    {
        activity()->causedBy($request->user())->performedOn($payment)->log('deleted payment');
        $payment->delete();
        return redirect()->route('payments.index')->with('success','Payment deleted');
    }
}
