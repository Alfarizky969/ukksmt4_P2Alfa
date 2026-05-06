<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Owner;

class OwnerController extends Controller
{
    public function index()
    {
        $data = Owner::all();
        return view('owner', compact('data'));
    }

    public function store(Request $request)
    {
        Owner::create($request->all());
        return redirect()->route('owner.index');
    }

    public function destroy($id)
    {
        Owner::destroy($id);
        return redirect()->route('owner.index');
    }
}