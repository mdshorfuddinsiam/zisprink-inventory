<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{

    public function index()
    {
        $show_data = Branch::all();
        return view('backend.branch.index', compact('show_data'));
    }

    public function create()
    {
        return view('backend.branch.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Branch::create($request->only('name', 'location', 'status'));

        return redirect()->route('admin.branches.index')->with('success', 'Branch added successfully.');
    }

    public function edit(Branch $branch)
    {
        $edit_data = $branch;
        return view('backend.branch.edit', compact('edit_data'));
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        // dd($request->all());

        // $branch->update($request->only('name', 'location'));

        $data = $request->all();
        $data['status'] = $request->status ?? 0;
        $branch->update($data);

        return redirect()->route('admin.branches.index')->with('success', 'Branch updated.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return back()->with('success', 'Branch deleted.');
    }

}
