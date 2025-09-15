<?php

namespace App\Http\Controllers\Admin\User;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Identity;
use Illuminate\Http\Request;

class IdentityController extends Controller
{
    public $search = 'identity';
    public $resource = ('car-identity.identity');
    public $route = 'identities';
    public $permission = 'add_category';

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
        $identities = Identity::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.identity._table',compact('identities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.identity._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        Identity::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.identities.index')->with('success', 'تم إضافة الفئة بنجاح');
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
        $identity = Identity::query()->find($id);
        return view('admin.crud.identity._edit',compact('identity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required'] , ['name.required'=>'هذا الحقل مطلوب']);
        $identity = Identity::query()->find($id);
        $identity->update($request->all());
        return redirect()->route('dashboard.identities.index')->with('success', 'تم تعديل الفئة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Identity::query()->find($id)->delete();
        return redirect()->route('dashboard.identities.index')->with('success', 'تم حذف الفئة بنجاح');
    }

    public function search(Request $request)
    {
        $query = Identity::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $identities = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.identity._table', compact('identities'));
    }
}
