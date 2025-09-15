<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\ExternalMaintenance;
use App\Models\ExternalMaintenanceDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExternalMaintenanceController extends Controller
{
    public $search = 'externalMaintenanceDocument';
    public $resource = ('external-maintenance-document.add_external_maintenance_document');
    public $route = 'externalMaintenanceDocuments';
    public $permission = 'add_external_document';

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
        $externalMaintenanceDocuments = ExternalMaintenance::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.external-maintenance-document._table', compact('externalMaintenanceDocuments'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cars = Car::all();
        return view('admin.crud.external-maintenance-document._create',compact('cars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([ 'car_id' => 'required|exists:cars,id',
                             'documents.*' => 'nullable|mimes:pdf,doc,docx,jpeg,png,jpg',]
                            ,
                                [
                                    'car_id.required' => 'يرجى اختيار السيارة.',
                                    'car_id.exists' => 'السيارة المختارة غير موجودة.',
                                    'documents.*.mimes' => 'المستندات يجب أن تكون من نوع: pdf, jpeg, png, jpg.',
                                    ]);
        $input = $request->except(['documents']);

        $externalMaintenance = ExternalMaintenance::query()->create($input);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $filePath = $document->store('external_maintenance_documents', 'public');
                ExternalMaintenanceDocument::query()->create([
                    'external_maintenance_id' => $externalMaintenance->id,
                    'file_path' => $filePath,
                    'file_type' => $document->getClientOriginalExtension(),
                ]);
            }
        }
        return redirect()->route('dashboard.externalMaintenanceDocuments.index')->with('success', __('external-maintenance-document.add_message'));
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
        $cars = Car::all();
        $externalMaintenance = ExternalMaintenance::query()->find($id);
        $selectedCar = $externalMaintenance->car_id;
        $externalMaintenanceDocument = ExternalMaintenanceDocument::query()->where('external_maintenance_id',$id)->get();
        return view('admin.crud.external-maintenance-document._edit',
                    compact('externalMaintenance','cars','selectedCar','externalMaintenanceDocument'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([ 'car_id' => 'required|exists:cars,id',
                'documents.*' => 'nullable|mimes:pdf,doc,docx,jpeg,png,jpg',]
            ,
            [
                'car_id.required' => 'يرجى اختيار السيارة.',
                'car_id.exists' => 'السيارة المختارة غير موجودة.',
                'documents.*.mimes' => 'المستندات يجب أن تكون من نوع: pdf, jpeg, png, jpg.',
            ]);
        if ($request->has('delete_documents')) {
            $documentIds = $request->input('delete_documents');

            // Fetch the documents to delete
            $documents = ExternalMaintenanceDocument::query()->whereIn('id', $documentIds)->get();

            foreach ($documents as $document) {
                // Delete the physical file if it exists
                if (Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }

                // Delete the document record
                $document->delete();
            }
        }
        // Find the existing maintenance order
        $externalMaintenance = ExternalMaintenance::query()->findOrFail($id);

        // Get validated data
        $input = $request->except(['documents']);

        // Update the maintenance order
        $externalMaintenance->update($input);

        // Handle document uploads if any
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $filePath = $document->store('external_maintenance_documents', 'public');
                ExternalMaintenanceDocument::query()->create([
                    'external_maintenance_id' => $externalMaintenance->id,
                    'file_path' => $filePath,
                    'file_type' => $document->getClientOriginalExtension(),
                ]);
            }
        }

        return redirect()->route('dashboard.externalMaintenanceDocuments.index')->with('success', __('external-maintenance-document.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Find the maintenance order
        $externalMaintenance = ExternalMaintenance::query()->findOrFail($id);

        // Optionally delete related documents
        $externalMaintenanceDocument = ExternalMaintenanceDocument::query()->where('external_maintenance_id', $externalMaintenance->id)->get();
        foreach ($externalMaintenanceDocument as $document) {
            // Delete the file from storage
            Storage::disk('public')->delete($document->file_path);
            // Delete the document record
            $document->delete();
        }

        // Delete the maintenance order
        $externalMaintenance->delete();

        return redirect()->route('dashboard.externalMaintenanceDocuments.index')->with('success', __('external-maintenance-document.delete_message'));
    }

    public function search(Request $request)
    {
        $query = ExternalMaintenance::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $externalMaintenanceDocuments = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.external-maintenance-document._table', compact('externalMaintenanceDocuments'));
    }

    public function deleteDocument(Request $request)
    {
        $document = ExternalMaintenanceDocument::find($request->document_id);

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
