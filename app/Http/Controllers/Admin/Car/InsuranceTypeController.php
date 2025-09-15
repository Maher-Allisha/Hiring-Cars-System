<?php

namespace App\Http\Controllers\Admin\Car;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\InsuranceType;
use Illuminate\Http\Request;

class InsuranceTypeController extends Controller
{
    public $search = 'insuranceType';
    public $resource = ('insurance-type.insurance');
    public $route = 'insuranceTypes';
    public $permission = 'add_insurance_type';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('search', $this->search);
        view()->share('route', $this->route);
        view()->share('permission', $this->permission);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $insuranceTypes = InsuranceType::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.insurance-type._table',compact('insuranceTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.insurance-type._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required'] ,['name.required'=>__('insurance-type.name_required')]);
        InsuranceType::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.insuranceTypes.index')->with('success', __('insurance-type.update_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $insuranceType = InsuranceType::query()->find($id);
        return view('admin.crud.insurance-type._edit',compact('insuranceType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $insuranceType = InsuranceType::query()->find($id);
        $insuranceType->update($request->all());
        return redirect()->route('dashboard.insuranceTypes.index')->with('success', __('insurance-type.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        InsuranceType::query()->find($id)->delete();
        return redirect()->route('dashboard.insuranceTypes.index')->with('success', __('insurance-type.update_message'));
    }

    public function search(Request $request)
    {
        $query = InsuranceType::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $insuranceTypes = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.insurance-type._table', compact('insuranceTypes'));
    }
}
