<?php

namespace App\Http\Controllers\Admin\Car;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\CarType;
use Illuminate\Http\Request;

class CarTypeController extends Controller
{
    public $search = 'type';
    public $resource = ('car-type.type');
    public $route = 'types';
    public $permission = 'add_vehicle_type';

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
        $types = CarType::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.car-type._table',compact('types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.car-type._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required'] ,['name.required'=>__('car-type.name_required')]);
        CarType::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.types.index')->with('success', __('car-type.update_message'));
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
        $type = CarType::query()->find($id);
        return view('admin.crud.car-type._edit',compact('type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $type = CarType::query()->find($id);
        $type->update($request->all());
        return redirect()->route('dashboard.types.index')->with('success', __('car-type.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CarType::query()->find($id)->delete();
        return redirect()->route('dashboard.types.index')->with('success', __('car-type.update_message'));
    }

    public function search(Request $request)
    {
        $query = CarType::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $types = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.car-type._table', compact('types'));
    }
}
