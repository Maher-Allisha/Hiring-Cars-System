<?php

namespace App\Http\Controllers\Admin\User;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\DiscountList;
use App\Models\MemberShip;
use Illuminate\Http\Request;

class MemberShipController extends Controller
{
    public $search = 'membership';
    public $permission = 'add_membership';
    public $resource = ('membership.membership');
    public $route = 'memberships';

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
        $memberships = MemberShip::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.membership._table',compact('memberships'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $discount_lists= DiscountList::all();
        return view('admin.crud.membership._create',compact('discount_lists'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'discount_list_id'=>'required',
            'membership_name'=>'required',
            'income_from_rent'=>'required',
            'additional_km'=>'required',
            'extra_hours'=>'required',
        ], [
            'discount_list_id.required'=>'هذا الحقل مطلوب ادخاله',
            'membership_name.required'=>'هذا الحقل مطلوب ادخاله',
            'income_from_rent.required'=>'هذا الحقل مطلوب ادخاله',
            'additional_km.required'=>'هذا الحقل مطلوب ادخاله',
            'extra_hours.required'=>'هذا الحقل مطلوب ادخاله',
        ]);
        MemberShip::query()->create([
            'discount_list_id'=>$request->discount_list_id,
            'membership_name'=>$request->membership_name,
            'income_from_rent'=>$request->income_from_rent,
            'additional_km'=>$request->additional_km,
            'extra_hours'=>$request->extra_hours,
        ]);
        return redirect()->route('dashboard.memberships.index')->with('success', __('membership.add_message'));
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
        $membership = MemberShip::query()->find($id);
        $discount_lists= DiscountList::all();
        $selected_membership = $membership->discount_list_id ;
        return view('admin.crud.membership._edit',compact('membership','discount_lists'
                           ,'selected_membership' ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'discount_list_id'=>'required',
            'membership_name'=>'required',
            'income_from_rent'=>'required',
            'additional_km'=>'required',
            'extra_hours'=>'required',
        ], [
            'discount_list_id.required'=>'هذا الحقل مطلوب ادخاله',
            'membership_name.required'=>'هذا الحقل مطلوب ادخاله',
            'income_from_rent.required'=>'هذا الحقل مطلوب ادخاله',
            'additional_km.required'=>'هذا الحقل مطلوب ادخاله',
            'extra_hours.required'=>'هذا الحقل مطلوب ادخاله',
        ]);

        $membership = MemberShip::query()->find($id);
        $membership->update($request->all());
        return redirect()->route('dashboard.memberships.index')->with('success', __('membership.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        MemberShip::query()->find($id)->delete();
        return redirect()->route('dashboard.memberships.index')->with('success', __('membership.delete_message'));
    }

    public function search(Request $request)
    {
        $query = MemberShip::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $memberships = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.membership._table', compact('memberships'));
    }
}
