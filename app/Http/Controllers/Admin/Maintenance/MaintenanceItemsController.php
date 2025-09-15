<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\MaintenanceItem;
use Illuminate\Http\Request;

class MaintenanceItemsController extends Controller
{
    public $search = 'maintenanceItem';
    public $resource = ('maintenance-item.maintenance_item');
    public $route = 'maintenanceItems';
    public $permission = 'add_maintenance_item';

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
        $maintenanceItems = MaintenanceItem::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.maintenance-item._table', compact('maintenanceItems'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.maintenance-item._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        MaintenanceItem::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.maintenanceItems.index')->with('success', __('maintenance-item.add_message'));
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
        $maintenanceItem = MaintenanceItem::query()->find($id);
        return view('admin.crud.maintenance-item._edit',compact('maintenanceItem'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required']);
        $maintenanceItem = MaintenanceItem::query()->find($id);
        $maintenanceItem->update($request->all());
        return redirect()->route('dashboard.maintenanceItems.index')->with('success', __('maintenance-item.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        MaintenanceItem::query()->find($id)->delete();
        return redirect()->route('dashboard.maintenanceItems.index')->with('success', __('maintenance-item.delete_message'));
    }

    public function search(Request $request)
    {
        $query = MaintenanceItem::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $maintenanceItems = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.maintenance-item._table', compact('maintenanceItems'));
    }
}
