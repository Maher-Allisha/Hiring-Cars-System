<?php

namespace App\Http\Controllers\Admin\Car;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Transmission;
use Illuminate\Http\Request;

class TransmissionController extends Controller
{
    public $search = 'transmission';
    public $resource = ('transmission.transmission');
    public $route = 'transmissions';
    public $permission = 'add_transmission';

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
        $transmissions = Transmission::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.transmission._table',compact('transmissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.transmission._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required'] ,['name.required'=>__('transmission.name_required')]);
        Transmission::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.transmissions.index')->with('success', __('transmission.add_message'));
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
        $transmission = Transmission::query()->find($id);
        return view('admin.crud.transmission._edit',compact('transmission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $transmission = Transmission::query()->find($id);
        $transmission->update($request->all());
        return redirect()->route('dashboard.transmissions.index')->with('success', __('transmission.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Transmission::query()->find($id)->delete();
        return redirect()->route('dashboard.transmissions.index')->with('success', __('transmission.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Transmission::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $transmissions = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.transmission._table', compact('transmissions'));
    }
}
