<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\WorkshopType;
use Illuminate\Http\Request;

class WorkshopTypeController extends Controller
{
    public $search = 'workshopType';
    public $resource = ('workshop-type.workshop_type');
    public $route = 'workshopTypes';
    public $permission = 'add_workshop_type';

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
        $workshopTypes = WorkshopType::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.workshop-type._table', compact('workshopTypes'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.workshop-type._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        WorkshopType::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.workshopTypes.index')->with('success', __('workshop-type.add_message'));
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
        $workshopType = WorkshopType::query()->find($id);
        return view('admin.crud.workshop-type._edit',compact('workshopType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required']);
        $workshopType = WorkshopType::query()->find($id);
        $workshopType->update($request->all());
        return redirect()->route('dashboard.workshopTypes.index')->with('success', __('workshop-type.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        WorkshopType::query()->find($id)->delete();
        return redirect()->route('dashboard.workshopTypes.index')->with('success', __('workshop-type.delete_message'));
    }

    public function search(Request $request)
    {
        $query = WorkshopType::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $workshopTypes = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.workshop-type._table', compact('workshopTypes'));
    }
}
