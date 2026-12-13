<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeStructure;
use App\Models\ClassRoom;
use App\Http\Requests\StoreFeeStructureRequest;

class FeeStructureController extends Controller
{
    public function index()
    {
        $structures = FeeStructure::with('classRoom')->latest()->paginate(20);
        return view('admin.fees.structure.index', compact('structures'));
    }

    public function create()
    {
        $classes = ClassRoom::orderByRaw('LENGTH(class_name) ASC')->orderBy('class_name')->orderBy('section')->get();
        return view('admin.fees.structure.create', compact('classes'));
    }

    public function store(StoreFeeStructureRequest $request)
    {
        FeeStructure::create($request->validated());
        return redirect()->route('admin.fee-structures.index')
                         ->with('success', 'Fee structure added successfully!');
    }

    public function edit(FeeStructure $feeStructure)
    {
        $classes = ClassRoom::orderBy('class_name')->get();
        return view('admin.fees.structure.edit', compact('feeStructure', 'classes'));
    }

    public function update(StoreFeeStructureRequest $request, FeeStructure $feeStructure)
    {
        $feeStructure->update($request->validated());
        return redirect()->route('admin.fee-structures.index')
                         ->with('success', 'Fee structure updated successfully!');
    }

    public function destroy(FeeStructure $feeStructure)
    {
        $feeStructure->delete();
        return redirect()->route('admin.fee-structures.index')
                         ->with('success', 'Fee structure deleted successfully.');
    }
}
