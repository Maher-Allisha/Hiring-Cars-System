<?php

namespace App\Http\Controllers\Admin;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\TechnicalStatus;
use Illuminate\Http\Request;

class TechnicalStatusController extends Controller
{
    public $search = 'technical';
    public $resource = ('technical.technical');
    public $route = 'technicals';
    public $permission = 'add_technical_status';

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
        $technicals = TechnicalStatus::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.technical-status._table',compact('technicals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.technical-status._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required'],['name.required'=>__('technical.name_required')]);
        TechnicalStatus::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.technicals.index')->with('success', __('technical.update_message'));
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
        $technical = TechnicalStatus::query()->find($id);
        return view('admin.crud.technical-status._edit',compact('technical'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $technical = TechnicalStatus::query()->find($id);
        $technical->update($request->all());
        return redirect()->route('dashboard.technicals.index')->with('success', __('technical.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TechnicalStatus::query()->find($id)->delete();
        return redirect()->route('dashboard.technicals.index')->with('success', __('technical.delete_message'));
    }
    public function search(Request $request)
    {
        $query = TechnicalStatus::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $technicals = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.technical-status._table', compact('technicals'));
    }
}
