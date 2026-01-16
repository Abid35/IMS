<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customer = Customer::all();
        return view('dashbord.dashbord', compact('customer'));
    }

    public function customersData()
    {
        $customers = Customer::all();
        return view('Admin.all_customers', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->company = $request->company;
        $customer->address = $request->address;
        $customer->phone = $request->phone;

        $customer->save();
        return redirect()->route('add.customer')->with('success', 'Customer added successfully!');
    }

    public function edit($id)
    {
        $customers = Customer::findOrFail($id);
        return view('Admin.edit_customer', compact('customers'));
    }

    public function update($id, Request $request)
    {
        $customer = Customer::findOrFail($id);
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->company = $request->company;
        $customer->address = $request->address;
        $customer->phone = $request->phone;

        if($customer->save())
        {
            return redirect()->route('all.customers')->with('success', 'Customer updated successfully!');
        }
        else
        {
            return redirect()->back()->with('error', 'Failed to update customer');
        }
    }

    public function delete($id)
    {
        $customer = Customer::findOrFail($id);
        if($customer->delete())
        {
            return redirect()->back()->with('success', 'Customer deleted successfully!');
        }
        else
        {
            return redirect()->back()->with('error', 'Failed to delete customer');
        }
    }
}