<?php

namespace App\Http\Controllers\Admin;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public $search = 'admin';
    public $resource = ('admin.admin');
    public $route = 'admins';
    public $permission = 'add_admin';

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
        $admins = Admin::query()->where('id','!=', 1)->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.admin._table',compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches= Branch::all();
        $permissions = Permission::all();
        $isAdmin = Auth::user()->hasRole('super_admin');
        return view('admin.crud.admin._create',compact('branches','permissions','isAdmin'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
        $admin = Admin::query()->create($request->except('permissions'));
        $admin->password=bcrypt($request->password);
        $admin->save();
        $permissions = $request->input('permissions', []);
//dd($permissions);
        foreach ($permissions as $permission) {
            Permission::query()->create(['name' => $permission, 'guard_name' => 'admin']);
        }
        $subAdminRole = Role::query()->firstOrCreate(['name' => $admin->email, 'guard_name' => 'admin']);
        $admin->assignRole($admin->email);
        $admin->syncPermissions($permissions);
        return redirect()->route('dashboard.admins.index')->with('success', __('admin.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $admin = Admin::query()->find($id);
        return view('admin.crud.admin._show',compact('admin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = Admin::query()->find($id);
        $branches = Branch::all();
        $selectedBranch = $admin->branch_id;
        $permissions = Permission::all();
        $assignedPermissions = $admin->permissions->pluck('name')->toArray(); // Get assigned permissions' names
        return view('admin.crud.admin._edit',compact('admin','branches','selectedBranch','permissions','assignedPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminRequest $request, string $id)
    {
        $admin = Admin::query()->find($id);
        $admin->update($request->except('permissions'));
        $admin->password=bcrypt($request->password);
        $admin->save();
        $permissions = $request->input('permissions', []);

        foreach ($permissions as $permission) {
            Permission::query()->create(['name' => $permission, 'guard_name' => 'admin']);
        }
        $subAdminRole = Role::query()->firstOrCreate(['name' => $admin->email, 'guard_name' => 'admin']);
        $admin->assignRole($admin->email);
        $admin->syncPermissions($permissions);
        return redirect()->route('dashboard.admins.index')->with('success', __('admin.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Admin::query()->find($id)->delete();
        return redirect()->route('dashboard.admins.index')->with('success', __('admin.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Admin::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $admins = $query->where('id','!=', 1)->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.admin._table', compact('admins'));
    }

    public function toggleLanguage(Request $request)
    {
        $lang = $request->input('lang');
        session(['lang' => $lang]);
        return response()->json(['message' => 'Language updated successfully']);
    }

}
