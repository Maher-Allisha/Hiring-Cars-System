<?php

namespace App\Http\Controllers\Admin;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public $search = 'branch';
    public $resource = ('branch.branch');
    public $route = 'branches';
    public $permission = 'add_branch';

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
        $branches = Branch::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.branch._table',compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.branch._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required'] , ['name.required'=>'هذا الحقل مطلوب']);
        Branch::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.branches.index')->with('success', __('branch.add_message'));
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
        $branch = Branch::query()->find($id);
        return view('admin.crud.branch._edit',compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required'] , ['name.required'=>'هذا الحقل مطلوب']);
        $branch = Branch::query()->find($id);
        $branch->update($request->all());
        return redirect()->route('dashboard.branches.index')->with('success', __('branch.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Branch::query()->find($id)->delete();
        return redirect()->route('dashboard.branches.index')->with('success', __('branch.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Branch::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $branches = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.branch._table', compact('branches'));
    }
}
