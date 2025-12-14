<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;


class DataCustomerController extends Controller
{
    public function index()
    {
        Paginator::useBootstrapFive();
        $items = Customer::orderBy('id')->paginate(2);
        return view('beranda.customer', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'applicant' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'payment_term' => 'nullable|string|max:255',
            'proforma_no' => 'nullable|string|max:255',
            'purchase_order_no' => 'nullable|string|max:255',
            'date_of_order' => 'nullable|string|max:255',
            'cargo_ready' => 'nullable|string|max:255',
            'latest_shipment' => 'nullable|string|max:255',
            'port_of_loading' => 'nullable|string|max:255',
            'port_of_delivery' => 'nullable|string|max:255',
            'incoterm' => 'nullable|string|max:255',
        ]);

        Customer::create($data);
        return back()->with('success','Data customer berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'applicant' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'payment_term' => 'nullable|string|max:255',
            'proforma_no' => 'nullable|string|max:255',
            'purchase_order_no' => 'nullable|string|max:255',
            'date_of_order' => 'nullable|string|max:255',
            'cargo_ready' => 'nullable|string|max:255',
            'latest_shipment' => 'nullable|string|max:255',
            'port_of_loading' => 'nullable|string|max:255',
            'port_of_delivery' => 'nullable|string|max:255',
            'incoterm' => 'nullable|string|max:255',
        ]);

        $customer->update($data);
        return back()->with('success','Data customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with('success','Data customer berhasil dihapus.');
    }
}
