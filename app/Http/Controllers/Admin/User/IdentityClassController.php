<?php

namespace App\Http\Controllers\Admin\User;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\IdentityClass;
use Illuminate\Http\Request;

class IdentityClassController extends Controller
{
    public $search = 'identity_class';
    public $resource = ('class-identity.class_identity');
    public $route = 'identity_classes';
    public $permission = 'add_identity_class';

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
        $identity_classes = IdentityClass::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.identity-class._table',compact('identity_classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.identity-class._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        IdentityClass::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.identity_classes.index')->with('success', __('class-identity.add_message'));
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
        $identity_class = IdentityClass::query()->find($id);
        return view('admin.crud.identity-class._edit',compact('identity_class'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required'] , ['name.required'=>'هذا الحقل مطلوب']);
        $identity_class = IdentityClass::query()->find($id);
        $identity_class->update($request->all());
        return redirect()->route('dashboard.identity_classes.index')->with('success', __('class-identity.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        IdentityClass::query()->find($id)->delete();
        return redirect()->route('dashboard.identity_classes.index')->with('success', __('class-identity.delete_message'));
    }

    public function search(Request $request)
    {
        $query = IdentityClass::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $identity_classes = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.identity-class._table', compact('identity_classes'));
    }
}
