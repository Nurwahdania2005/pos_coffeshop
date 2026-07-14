<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('orders')->orderBy('nama')->paginate(20);

        return view('menu.pelanggan', compact('customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
        ]);

        Customer::firstOrCreate(['nama' => $data['nama']], $data);

        return back()->with('status', 'Data pelanggan disimpan.');
    }
}
