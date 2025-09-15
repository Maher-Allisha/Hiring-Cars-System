<?php

namespace App\Http\Controllers\Admin\User;

use App\Exports\UsersExport;
use App\Helper\ImageHelper;
use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Imports\UserImport;
use App\Models\DiscountList;
use App\Models\Document;
use App\Models\Identity;
use App\Models\IdentityClass;
use App\Models\IdentityType;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{
    public $search = 'user';
    public $resource = ('user.user');
    public $route = 'users';
//    public $import = 'import';
    public $permission = 'add_customer';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('route', $this->route);
        view()->share('search', $this->search);
//        view()->share('import', $this->import);
        view()->share('permission', $this->permission);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.user._table', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $identities = Identity::all();
        $identity_classes = IdentityClass::all();
        $identity_types = IdentityType::all();
        $discount_lists = DiscountList::all();
        return view('admin.crud.user._create', compact('identities', 'identity_classes',
            'identity_types', 'discount_lists'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $input = $request->except(['identity_photo', 'accident_reports', 'rent_contract' ,'traffic_estimates' ,'others']);

        if ($request->hasFile('identity_photo')) {
            $identity_photo = ImageHelper::add($request->identity_photo, null, 'user_identity_photo');
            $input['identity_photo'] = $identity_photo;
        } else {
            $input['identity_photo'] = 'null';
        }

        $user = User::query()->create($input);

        // Handle accident_reports files
        if ($request->hasFile('accident_reports')) {
            foreach ($request->file('accident_reports') as $file) {

                $filePath = $file->store('uploads/accident_reports', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'accident_reports',
                ]);
            }
        }

        // Handle rent_contract files
        if ($request->hasFile('rent_contract')) {
            foreach ($request->file('rent_contract') as $file) {
                $filePath = $file->store('uploads/rent_contract', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'rent_contract',
                ]);
            }
        }

        if ($request->hasFile('traffic_estimates')) {
            foreach ($request->file('traffic_estimates') as $file) {
                $filePath = $file->store('uploads/traffic_estimates', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'traffic_estimates',
                ]);
            }
        }

        if ($request->hasFile('others')) {
            foreach ($request->file('others') as $file) {
                $filePath = $file->store('uploads/others', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'others',
                ]);
            }
        }

        return redirect()->route('dashboard.users.index')->with('success', __('user.add_message'));

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::query()->find($id);
        if(!$user)
        {
            return redirect()->back()->with('success', __('user.show_message'));
        }else
        return view('admin.crud.user._show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $identities = Identity::all();
        $identity_classes = IdentityClass::all();
        $identity_types = IdentityType::all();
        $discount_lists = DiscountList::all();
        $user = User::query()->where('id', $id)->first();

        $selectedIdentity = $user->identity_id;
        $selectedIdentityClass =  $user->identity_class_id;
        $selectedIdentityType = $user->identity_type_id;
        $selectedDiscountList = $user->discount_list_id;

        return view('admin.crud.user._edit', compact('user', 'identities',
            'identity_classes', 'identity_types', 'discount_lists','selectedIdentity','selectedIdentityClass','selectedIdentityType','selectedDiscountList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $input = $request->except(['identity_photo', 'accident_reports', 'rent_contract', 'traffic_estimates', 'others', 'delete_documents']);

        if ($request->has('delete_documents')) {
            $documentIds = $request->input('delete_documents');

            // Fetch the documents to delete
            $documents = Document::query()->whereIn('id', $documentIds)->get();

            foreach ($documents as $document) {
                // Delete the physical file if it exists
                if (Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }

                // Delete the document record
                $document->delete();
            }
        }

        // Handle updating the identity photo
        if ($request->hasFile('identity_photo')) {
            // Delete the old photo if it exists
            if ($user->identity_photo && $user->identity_photo !== 'null') {
                ImageHelper::delete($user->identity_photo);
            }

            $identity_photo = ImageHelper::add($request->identity_photo, null, 'user_identity_photo');
            $input['identity_photo'] = $identity_photo;
        }

        $user->update($input);

        // Handle accident_reports files
        if ($request->hasFile('accident_reports')) {
            foreach ($request->file('accident_reports') as $file) {
                $filePath = $file->store('uploads/accident_reports', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'accident_reports',
                ]);
            }
        }

        // Handle rent_contract files
        if ($request->hasFile('rent_contract')) {
            foreach ($request->file('rent_contract') as $file) {
                $filePath = $file->store('uploads/rent_contract', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'rent_contract',
                ]);
            }
        }

        // Handle traffic_estimates files
        if ($request->hasFile('traffic_estimates')) {
            foreach ($request->file('traffic_estimates') as $file) {
                $filePath = $file->store('uploads/traffic_estimates', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'traffic_estimates',
                ]);
            }
        }

        // Handle other files
        if ($request->hasFile('others')) {
            foreach ($request->file('others') as $file) {
                $filePath = $file->store('uploads/others', 'public');
                Document::query()->create([
                    'user_id' => $user->id,
                    'file_path' => $filePath,
                    'file_type' => 'others',
                ]);
            }
        }

        return redirect()->route('dashboard.users.index')->with('success', __('user.update_message'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::query()->where('id', $id)->first()->delete();
        $documents = Document::query()->where('user_id',$id)->get();
        foreach ($documents as $document)
        {
            $document->delete();
        }
        return redirect()->route('dashboard.users.index')->with('success', __('user.delete_message'));
    }

    public function search(Request $request)
    {
        $query = User::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $users = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.user._table', compact('users'));
    }

    public function export()
    {
//        return Excel::download(new UsersExport, 'users.xlsx');
        $file = Excel::raw(new UsersExport, \Maatwebsite\Excel\Excel::XLSX);
        return response($file, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="users.xlsx"',
        ])->withCookie(cookie('example', 'value', 60));

    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new UserImport, $request->file('file'));

            return redirect()->route('dashboard.users.index')->with('success', 'تم استيراد ملف الاكسل بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'خطأ في الاستيراد قد حدث' . $e->getMessage());
        }
    }

    public function deleteImage(Request $request)
    {
        $user = User::query()->findOrFail($request->user_id);

        // Delete the existing identity photo
        if ($user->identity_photo) {
            ImageHelper::delete($user->identity_photo);
            $user->identity_photo = 0;
            $user->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    public function deleteDoc(Request $request)
    {
        // Find the document by its ID
        $doc = Document::query()->findOrFail($request->document_id);

        if ($doc) {
            // Delete the file from storage
            if (Storage::exists($doc->file_path)) {
                Storage::delete($doc->file_path);
            }

            // Delete the document record from the database
            $doc->delete();

            // Return a success response
            return response()->json([
                'success' => true,
            ]);
        }

        // Return an error response if the document doesn't exist
        return response()->json([
            'success' => false,
            'message' => __('Document not found'),
        ], 404);
    }

}
