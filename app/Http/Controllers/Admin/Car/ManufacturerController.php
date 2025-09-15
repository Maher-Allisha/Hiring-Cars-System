<?php

namespace App\Http\Controllers\Admin\Car;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\ManufacturerCompany;
use Illuminate\Http\Request;

class ManufacturerController extends Controller
{
    public $search = 'manufacturer';
    public $resource = ('manufacturer.manufacturer');
    public $route = 'manufacturers';
    public $permission = 'add_manufacturer';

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
        $manufacturers = ManufacturerCompany::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.manufacturer._table',compact('manufacturers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.manufacturer._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required'] ,['name.required'=>__('manufacturer.name_required')]);
        ManufacturerCompany::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.manufacturers.index')->with('success', __('manufacturer.add_message'));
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
        $manufacturer = ManufacturerCompany::query()->find($id);
        return view('admin.crud.manufacturer._edit',compact('manufacturer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $manufacturer = ManufacturerCompany::query()->find($id);
        $manufacturer->update($request->all());
        return redirect()->route('dashboard.manufacturers.index')->with('success', __('manufacturer.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ManufacturerCompany::query()->find($id)->delete();
        return redirect()->route('dashboard.manufacturers.index')->with('success', __('manufacturer.delete_message'));
    }

    public function search(Request $request)
    {
        $query = ManufacturerCompany::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $manufacturers = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.manufacturer._table', compact('manufacturers'));
    }
}
