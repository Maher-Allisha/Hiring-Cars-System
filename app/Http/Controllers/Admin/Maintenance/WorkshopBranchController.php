<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\WorkshopBranch;
use Illuminate\Http\Request;

class WorkshopBranchController extends Controller
{
    public $search = 'workshopBranch';
    public $resource = ('workshop-branch.workshop_type');
    public $route = 'workshopBranches';
    public $permission = 'add_workshop_branch';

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
     $workshopBranches = WorkshopBranch::query()->orderBy('created_at', 'desc')->paginate(10);
     return view('admin.crud.workshop-branch._table', compact('workshopBranches'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.workshop-branch._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        WorkshopBranch::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.workshopBranches.index')->with('success', __('workshop-branch.add_message'));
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
        $workshopBranch = WorkshopBranch::query()->find($id);
        return view('admin.crud.workshop-branch._edit',compact('workshopBranch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required']);
        $workshopBranch = WorkshopBranch::query()->find($id);
        $workshopBranch->update($request->all());
        return redirect()->route('dashboard.workshopBranches.index')->with('success', __('workshop-branch.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        WorkshopBranch::query()->find($id)->delete();
        return redirect()->route('dashboard.workshopBranches.index')->with('success', __('workshop-branch.delete_message'));
    }

    public function search(Request $request)
    {
        $query = WorkshopBranch::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $workshopBranches = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.workshop-branch._table', compact('workshopBranches'));
    }
}
