<?php

namespace App\Http\Controllers\Admin;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\OfferRequest;
use App\Models\Branch;
use App\Models\CarModel;
use App\Models\ManufacturerCompany;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public $search = 'offer';
    public $resource = ('offer.offer');
    public $route = 'offers';
    public $permission = 'add_offer';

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
        $offers = Offer::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.offer._table',compact('offers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches = Branch::all();
        $ManufacturerCompanies = ManufacturerCompany::all();
        $CarModels = CarModel::all();
        return view('admin.crud.offer._create',compact('branches','ManufacturerCompanies' ,'CarModels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OfferRequest $request)
    {
        $offer = Offer::query()->create($request->except('ManufacturerCompanies','CarModels'));
        if($request->has('ManufacturerCompanies'))
        {
            $ManufacturerCompanies = $request->input('ManufacturerCompanies', []);
            $offer->ManufacturerCompanies()->attach($ManufacturerCompanies);
        }
        if($request->has('CarModels'))
        {
            $CarModels = $request->input('CarModels', []);
            $offer->CarModels()->attach($CarModels);
        }
        return redirect()->route('dashboard.offers.index')->with('success', __('offer.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $offer = Offer::with(['ManufacturerCompanies', 'carModels'])->findOrFail($id);
        if(!$offer)
        {
            return redirect()->back()->with('success', __('offer.show_message'));
        }
        return view('admin.crud.offer._show' ,compact('offer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $branches = Branch::all();
        $ManufacturerCompanies = ManufacturerCompany::all();
        $CarModels = CarModel::all();
        $offer = Offer::query()->find($id);
        $selectedOffer = $offer->branch_id;
        $selectedManufacturerCompanies = $offer->ManufacturerCompanies->pluck('id')->toArray();
        $selectedCarModels = $offer->CarModels->pluck('id')->toArray();
        return view('admin.crud.offer._edit',compact('offer','branches', 'selectedOffer',
                                                                  'ManufacturerCompanies','CarModels',
                                                                  'selectedCarModels','selectedManufacturerCompanies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
                            'name'=>'required',
                            'discount'=>'required',
                            'start_offer_date'=>'required',
                            'expire_offer_date'=>'required',
                            ] ,
                               [
                                   'name.required'=>'حقل الاسم مطلوب ادخاله',
                                   'discount.required'=>'حقل الخصم مطلوب ادخاله',
                                   'start_offer_date.required'=>'حقل تاريخ بدء العرض مطلوب ادخاله',
                                   'expire_offer_date.required'=>'حقل تاريخ نهاية مطلوب ادخاله',
                               ]);
        $offer = Offer::query()->find($id);
        $offer->update($request->except('ManufacturerCompanies','CarModels'));

        if($request->has('ManufacturerCompanies'))
        {
            $ManufacturerCompanies = $request->input('ManufacturerCompanies', []);
            $offer->ManufacturerCompanies()->attach($ManufacturerCompanies);
        }
        if($request->has('CarModels'))
        {
            $CarModels = $request->input('CarModels', []);
            $offer->CarModels()->attach($CarModels);
        }
        return redirect()->route('dashboard.offers.index')->with('success', __('offer.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offer $offer)
    {
        $offer->ManufacturerCompanies()->detach();
        $offer->carModels()->detach();
        $offer->delete();
        return redirect()->route('dashboard.offers.index')->with('success', __('offer.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Offer::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $offers = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.offer._table', compact('offers'));
    }
}
