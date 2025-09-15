<?php

namespace App\Http\Controllers\Admin\User;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\IdentityType;
use Illuminate\Http\Request;

class IdentityTypeController extends Controller
{
    public $search = 'identity_type';
    public $resource = ('identity-type.identity_type');
    public $route = 'identity_types';
    public $permission = 'add_identity_type';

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
        $identity_types = IdentityType::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.identity-type._table',compact('identity_types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.identity-type._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        IdentityType::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.identity_types.index')->with('success', __('identity-type.add_message'));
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
        $identity_type = IdentityType::query()->find($id);
        return view('admin.crud.identity-type._edit',compact('identity_type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required'] , ['name.required'=>'هذا الحقل مطلوب']);
        $identity_type = IdentityType::query()->find($id);
        $identity_type->update($request->all());
        return redirect()->route('dashboard.identity_types.index')->with('success', __('identity-type.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        IdentityType::query()->find($id)->delete();
        return redirect()->route('dashboard.identity_types.index')->with('success', __('identity-type.delete_message'));
    }

    public function search(Request $request)
    {
        $query = IdentityType::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $identity_types = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.identity-type._table', compact('identity_types'));
    }
}
