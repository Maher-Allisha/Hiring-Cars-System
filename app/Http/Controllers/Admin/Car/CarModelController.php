<?php

namespace App\Http\Controllers\Admin\Car;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\CarModel;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    public $search = 'model';
    public $resource = ('model.model');
    public $route = 'models';
    public $permission = 'add_model';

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
        $models = CarModel::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.car-model._table',compact('models'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.car-model._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required'],['name.required'=>__('model.name_required')]);
        CarModel::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.models.index')->with('success', __('model.update_message'));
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
        $model = CarModel::query()->find($id);
        return view('admin.crud.car-model._edit',compact('model'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model = CarModel::query()->find($id);
        $model->update($request->all());
        return redirect()->route('dashboard.models.index')->with('success', __('model.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CarModel::query()->find($id)->delete();
        return redirect()->route('dashboard.models.index')->with('success', __('model.update_message'));
    }
    public function search(Request $request)
    {
        $query = CarModel::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $models = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.car-model._table', compact('models'));
    }
}
