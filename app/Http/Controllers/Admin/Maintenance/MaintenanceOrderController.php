<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\MaintenanceOrderRequest;
use App\Models\Car;
use App\Models\Driver;
use App\Models\MaintenanceItem;
use App\Models\MaintenanceOrder;
use App\Models\MaintenanceOrderDocument;
use App\Models\VehicleRent;
use App\Models\WorkshopBranch;
use App\Models\WorkshopType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class MaintenanceOrderController extends Controller
{
    public $search = 'maintenanceOrder';
    public $resource = ('maintenance-order.maintenance_order');
    public $route = 'maintenanceOrders';
    public $permission = 'add_maintenance_order';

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
        $maintenanceOrders = MaintenanceOrder::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.maintenance-order._table', compact('maintenanceOrders'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $code = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
        $currentDate = Carbon::now()->format('Y-m-d');

        $cars = Car::all();
        $drivers = Driver::all();
        $workshopBranches = WorkshopBranch::all();
        $workshopTypes = WorkshopType::all();
        $maintenanceItems = MaintenanceItem::all();
        return view('admin.crud.maintenance-order._create',
                          compact('cars','drivers', 'workshopBranches','workshopTypes',
                                           'maintenanceItems', 'code','currentDate'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MaintenanceOrderRequest $request)
    {
        $input = $request->except(['documents']);
        // Validate the request data
        $validatedData = $request->validated();
        $maintenanceOrder = MaintenanceOrder::query()->create($input);

        // Attach maintenance items (many-to-many)
        if ($request->has('maintenanceItems')) {
            $maintenanceOrder->maintenanceItems()->attach($validatedData['maintenanceItems']);
        }

        // Handle document uploads if any
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $filePath = $document->store('maintenance_documents', 'public');
                MaintenanceOrderDocument::query()->create([
                    'maintenance_order_id' => $maintenanceOrder->id,
                    'file_path' => $filePath,
                    'file_type' => $document->getClientOriginalExtension(),
                ]);
            }
        }

        return redirect()->route('dashboard.maintenanceOrders.index')->with('success', __('maintenance-order.add_message'));
    }



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Retrieve the maintenance order with related models
        $maintenanceOrder = MaintenanceOrder::with(['car', 'driver', 'workshopBranch', 'workshopType', 'maintenanceItems'])->findOrFail($id);

        return view('admin.crud.maintenance-order._show', compact('maintenanceOrder'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $maintenanceOrder = MaintenanceOrder::query()->findOrFail($id);
        $cars = Car::all();
        $drivers = Driver::all();
        $workshopBranches = WorkshopBranch::all();
        $workshopTypes = WorkshopType::all();
        $maintenanceItems = MaintenanceItem::all();
        return view('admin.crud.maintenance-order._edit',
                          compact('maintenanceOrder', 'cars', 'drivers', 'workshopBranches', 'workshopTypes', 'maintenanceItems'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MaintenanceOrderRequest $request, string $id)
    {
        // Find the existing maintenance order
        $maintenanceOrder = MaintenanceOrder::query()->findOrFail($id);

        // Get validated data
        $input = $request->except(['documents' ,'code']);
        $validatedData = $request->validated();

        // Update the maintenance order
        $maintenanceOrder->update($input);

        // Sync maintenance items (many-to-many relationship)
        if ($request->has('maintenanceItems')) {
            $maintenanceOrder->maintenanceItems()->sync($validatedData['maintenanceItems']);
        }

        if ($request->has('delete_documents')) {
            $documentIds = $request->input('delete_documents');

            // Fetch the documents to delete
            $documents = MaintenanceOrderDocument::query()->whereIn('id', $documentIds)->get();

            foreach ($documents as $document) {
                // Delete the physical file if it exists
                if (Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }

                // Delete the document record
                $document->delete();
            }
        }

        // Handle document uploads if any
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $filePath = $document->store('maintenance_documents', 'public');
                MaintenanceOrderDocument::query()->create([
                    'maintenance_order_id' => $maintenanceOrder->id,
                    'file_path' => $filePath,
                    'file_type' => $document->getClientOriginalExtension(),
                ]);
            }
        }

        return redirect()->route('dashboard.maintenanceOrders.index')->with('success', __('maintenance-order.update_message'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Find the maintenance order
        $maintenanceOrder = MaintenanceOrder::query()->findOrFail($id);

        // Optionally delete related documents
        $maintenanceOrderDocuments = MaintenanceOrderDocument::query()->where('maintenance_order_id', $maintenanceOrder->id)->get();
        foreach ($maintenanceOrderDocuments as $document) {
            // Delete the file from storage
            Storage::disk('public')->delete($document->file_path);
            // Delete the document record
            $document->delete();
        }

        // Delete the maintenance order
        $maintenanceOrder->delete();

        return redirect()->route('dashboard.maintenanceOrders.index')->with('success', __('maintenance-order.delete_message'));
    }


    public function search(Request $request)
    {
        $query = MaintenanceOrder::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $maintenanceOrders = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.maintenance-order._table', compact('maintenanceOrders'));
    }
    public function getExitCounter(Request $request)
    {
        $carId = $request->car_id;

        // Find the latest rent record for the selected car
        $vehicleRent = VehicleRent::query()->where('car_id', $carId)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($vehicleRent) {
            return response()->json(['exit_counter' => $vehicleRent->exit_counter]);
        } else {
            return response()->json(['exit_counter' => ''], 404);
        }
    }

    public function deleteDocument(Request $request)
    {
        $document = MaintenanceOrderDocument::query()->find($request->document_id);

        if ($document) {
            // Delete the file from the storage
            Storage::delete($document->file_path);

            // Delete the document from the database
            $document->delete();

            return response()->json(['message' => 'تم حذف الوثيقة بنجاح']);
        }

        return response()->json(['message' => 'لم يتم العثور على الوثيقة'], 404);
    }

}
