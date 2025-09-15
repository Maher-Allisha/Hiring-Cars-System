<?php

use App\Http\Controllers\Admin\AccessoriesController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\Car\CarController;
use App\Http\Controllers\Admin\Car\CarModelController;
use App\Http\Controllers\Admin\Car\CarReportsFilterController;
use App\Http\Controllers\Admin\Car\CarTypeController;
use App\Http\Controllers\Admin\CompanyRentController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\CustomerFollowUpController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\InvestorManagementController;
use App\Http\Controllers\Admin\Maintenance\BillingManagementController;
use App\Http\Controllers\Admin\Maintenance\ExternalMaintenanceController;
use App\Http\Controllers\Admin\Maintenance\MaintenanceItemsController;
use App\Http\Controllers\Admin\Maintenance\MaintenanceOrderController;
use App\Http\Controllers\Admin\Maintenance\MaintenancePurchaseController;
use App\Http\Controllers\Admin\Maintenance\SupplierController;
use App\Http\Controllers\Admin\Maintenance\WorkshopBranchController;
use App\Http\Controllers\Admin\Maintenance\WorkshopTypeController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\Payment\DebtCollectionController;
use App\Http\Controllers\Admin\Payment\DeptExchangeController;
use App\Http\Controllers\Admin\Payment\ExchangeController;
use App\Http\Controllers\Admin\Payment\ReceiptController;
use App\Http\Controllers\Admin\ReceiveController;
use App\Http\Controllers\Admin\Reports\AccountReport\AccountReportController;
use App\Http\Controllers\Admin\Reports\VehicleReport\VehicleReportController;
use App\Http\Controllers\Admin\ReturnedCars;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TechnicalStatusController;
use App\Http\Controllers\Admin\TransponderController;
use App\Http\Controllers\Admin\User\DiscountListController;
use App\Http\Controllers\Admin\User\IdentityClassController;
use App\Http\Controllers\Admin\User\IdentityController;
use App\Http\Controllers\Admin\User\IdentityTypeController;
use App\Http\Controllers\Admin\Car\InsuranceTypeController;
use App\Http\Controllers\Admin\Car\ManufacturerController;
use App\Http\Controllers\Admin\MetaController;
use App\Http\Controllers\Admin\Car\TransmissionController;
use App\Http\Controllers\Admin\User\MemberShipController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\Admin\VehicleRentController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


## Admin routs
Route::get('/admin_login', [AuthController::class, 'loginView'])->name('admin_login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::group(['middleware'=>['localizationRedirect', 'localeViewPath' ,'localeCookieRedirect','localeSessionRedirect'],'prefix' => LaravelLocalization::setLocale()],function ()
{
    Route::group(['middleware'=>'language'],function ()
    {
        Route::group(['prefix' => 'dashboard','as' => 'dashboard.'], function () {
            Route::group(['middleware' => 'auth:admin'], function () {

                Route::get('/analyses', [AuthController::class,'analyses'])->name('analyses');
                // new CRUDs
//                Route::group(['middleware' => ['permission:manage_admins']], function () {
                    Route::resource('admins', AdminController::class)->middleware('permission:manage_admins');
                    Route::get('dashboard/admins/search', [AdminController::class, 'search'])->name('admin.search');
//                });

                Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
                Route::post('/not_delete/{id}', [NotificationController::class, 'del'])->name('notifications.del');
                Route::get('/notifications/latest', [NotificationController::class, 'getLatestNotifications'])->name('notifications.latest');


                // for agents dropdown
                Route::resource('identities',IdentityController::class)->middleware('permission:category');
                Route::get('dashboard/identities/search',[IdentityController::class, 'search'])->name('identity.search');

                Route::resource('identity_classes',IdentityClassController::class)->middleware('permission:identity_class');
                Route::get('dashboard/identity_classes/search',[IdentityClassController::class, 'search'])->name('identity_class.search');

                Route::resource('identity_types',IdentityTypeController::class)->middleware('permission:identity_type');
                Route::get('dashboard/identity_types/search',[IdentityTypeController::class, 'search'])->name('identity_type.search');

                Route::resource('discount_lists',DiscountListController::class)->middleware('permission:discount_list');
                Route::get('dashboard/discount_lists/search',[DiscountListController::class, 'search'])->name('discount_list.search');

                // for car dropdown
                Route::resource('types',CarTypeController::class)->middleware('permission:vehicle_type');
                Route::get('dashboard/types/search',[CarTypeController::class, 'search'])->name('type.search');

                Route::resource('models',CarModelController::class)->middleware('permission:model_management');
                Route::get('dashboard/models/search',[CarModelController::class, 'search'])->name('model.search');

                Route::resource('technicals',TechnicalStatusController::class)->middleware('permission:technical_status_management');
                Route::get('dashboard/technicals/search',[TechnicalStatusController::class, 'search'])->name('technical.search');

                Route::resource('manufacturers',ManufacturerController::class)->middleware('permission:manufacturer_management');
                Route::get('dashboard/manufacturers/search',[ManufacturerController::class, 'search'])->name('manufacturer.search');

                Route::resource('transmissions',TransmissionController::class)->middleware('permission:transmission_management');
                Route::get('dashboard/transmissions/search',[TransmissionController::class, 'search'])->name('transmission.search');

                Route::resource('insuranceTypes',InsuranceTypeController::class)->middleware('permission:insurance_type_management');
                Route::get('dashboard/insuranceTypes/search',[InsuranceTypeController::class, 'search'])->name('insuranceType.search');

                Route::resource('transponders',TransponderController::class)->middleware('permission:transponder_management');
                Route::get('dashboard/transponders/search',[TransponderController::class, 'search'])->name('transponder.search');

                Route::resource('receives',ReceiveController::class)->middleware('permission:receive_management');
                Route::get('dashboard/receives/search',[ReceiveController::class, 'search'])->name('receive.search');
//        Route::patch('/receives/{id}/status', [ReceiveController::class, 'updateStatus']);



                Route::resource('memberships',MemberShipController::class)->middleware('permission:memberships');
                Route::get('dashboard/memberships/search',[MemberShipController::class, 'search'])->name('membership.search');

                Route::resource('branches',BranchController::class)->middleware('permission:manage_branches');
                Route::get('dashboard/branches/search',[BranchController::class, 'search'])->name('branch.search');

                Route::resource('accessories',AccessoriesController::class)->middleware('permission:manage_accessories');
                Route::get('dashboard/accessories/search',[AccessoriesController::class, 'search'])->name('accessory.search');

                Route::resource('offers',OfferController::class)->middleware('permission:manage_offers');
                Route::get('dashboard/offers/search',[OfferController::class, 'search'])->name('offer.search');

                Route::resource('rents',VehicleRentController::class)->middleware('permission:rent_vehicle');
                Route::get('dashboard/rents/search',[VehicleRentController::class, 'search'])->name('rent.search');
//                Route::get('dashboard/rents/confirm/{vehicleRent_id}',[VehicleRentController::class, 'rentConfirm'])->name('rent.confirm');
                Route::get('dashboard/rents/confirm',[VehicleRentController::class, 'rentConfirm'])->name('rent.confirm');
//                Route::post('dashboard/rents/confirm/{vehicleRent_id}',[VehicleRentController::class, 'rentConfirmStore'])->name('rent.confirm.store');
                Route::post('dashboard/rents/confirm',[VehicleRentController::class, 'rentConfirmStore'])->name('rent.confirm.store');
                Route::post('rents/deleteDoc',  [VehicleRentController::class, 'deletePhotos'])->name('rents.deleteDoc');

                Route::resource('companyRents',CompanyRentController::class)->middleware('permission:rent_company');
                Route::get('dashboard/companyRents/search',[CompanyRentController::class, 'search'])->name('companyRent.search');
//                Route::get('dashboard/companyRents/confirm/{companyRent_id}',[CompanyRentController::class, 'company_rentConfirm'])->name('company.rent.confirm');
                Route::get('dashboard/companyRents/confirm',[CompanyRentController::class, 'company_rentConfirm'])->name('company.rent.confirm');
//                Route::post('dashboard/companyRents/confirm/{companyRent_id}',[CompanyRentController::class, 'company_rentConfirmStore'])->name('company_rent.confirm.store');
                Route::post('dashboard/companyRents/confirm',[CompanyRentController::class, 'company_rentConfirmStore'])->name('company_rent.confirm.store');
                Route::post('companyRents/deleteDoc',  [CompanyRentController::class, 'deletePhotos'])->name('companyRents.deleteDoc');

                Route::resource('contracts',ContractController::class)->middleware('permission:manage_contracts');
                Route::get('dashboard/contracts/search',[ContractController::class, 'search'])->name('contract.search');
                Route::get('contracts/get-contract-data/{id}', [ContractController::class, 'getContractData']);
                Route::get('contracts/list/suspension', [ContractController::class, 'suspensionContracts'])->name('contracts.suspensionContracts')->middleware('permission:suspension_contract');
                Route::get('contracts/list/extension', [ContractController::class, 'extensionContracts'])->name('contracts.extensionContracts')->middleware('permission:extension_contract');
                Route::get('contracts/list/closure', [ContractController::class, 'closureContracts'])->name('contracts.closureContracts')->middleware('permission:closure_contract');
                // change the status by click on the button in the table
                Route::post('contracts/update-status', [ContractController::class, 'updateStatus'])
                    ->name('contracts.updateStatus');
                Route::get('contract/update-status/edit-extend/{id}', [ContractController::class, 'editExtendContract'])
                    ->name('edit.extend.contract');
                Route::put('update-extend-contract/{id}', [ContractController::class, 'updateExtendContract'])
                    ->name('extend.update');


                // for Customer Follow UP
                Route::get('customer/follow-up/contract/{id}', [CustomerFollowUpController::class, 'createCustomerFollow'])->name('showCustomerFollow')->middleware('permission:show_customer_follow');
                Route::post('customer/follow-up/store', [CustomerFollowUpController::class, 'storeCustomerFollow'])->name('storeCustomerFollow');
                Route::get('customer/follow-up/index', [CustomerFollowUpController::class, 'indexCustomerFollow'])->name('indexCustomerFollow');
                // create a receipt
//                Route::post('new-receipt/from-contract', [ReceiptController::class, 'newReceiptContract'])->name('contracts.new-receipt');
//                Route::get('contracts/confirm_contract/{contract_id}', [ContractController::class, 'confirmForm'])->name('confirm_contract');
//                Route::post('contracts/save_contract/{contract_id}', [ContractController::class, 'saveContact'])->name('save_contract');
                // new on 03/09/2014
                Route::resource('returns',ReturnedCars::class)->middleware('permission:returned_vehicles');
                Route::get('closure_contracts',[ContractController::class, 'indexClosureContracts'])->name('closure_contracts')->middleware('permission:closure_contracts');
                Route::get('show/closure_contracts/{id}',[ContractController::class, 'showClosureContracts'])->name('show_closure_contracts');
                Route::get('edit/closure_contracts/{id}',[ContractController::class, 'editClosureContracts'])->name('edit_closure_contracts');
                Route::match(['put', 'post'],'closure_contracts/update/{id}',[ContractController::class, 'updateClosureContracts'])->name('update_closure_contracts');

                Route::resource('users',UserController::class)->middleware('permission:manage_customers');
                Route::controller(UserController::class)->group(function (){
                    Route::get('dashboard/users/search','search')->name('user.search');
                    Route::post('/import-user','import')->name('import.users');
                    Route::get('/export-users','export')->name('export.users');
                    Route::post('users/deleteImage',  'deleteImage')->name('users.deleteImage');
                    Route::post('users/deleteDoc',  'deleteDoc')->name('users.deleteDoc');
                });

                Route::resource('drivers',DriverController::class)->middleware('permission:manage_drivers');
                Route::controller(DriverController::class)->group(function (){
                    Route::get('dashboard/drivers/search','search')->name('driver.search');
                    Route::post('/import-driver','import')->name('import.drivers');
                    Route::get('/export-drivers','export')->name('export.drivers');
                    Route::post('drivers/deleteImage',  'deleteImage')->name('drivers.deleteImage');
                    Route::post('drivers/deleteImage/IdentityCopy',  'deleteImageIdentityCopy')->name('drivers.deleteImageIdentityCopy');
                });

                Route::resource('cars',CarController::class)->middleware('permission:manage_vehicles');
                Route::controller(CarController::class)->group(function () {
                    Route::post('/import-car', 'import')->name('import.cars');
                    Route::post('cars/deleteImage', 'deleteImage')->name('items.deleteImage');
                    Route::post('cars/insurance_photo', 'deleteInsurancePhoto')->name('cars.insurance_photo');
                    Route::post('cars/form_photo', 'deleteFormPhoto')->name('cars.form_photo');
                    Route::post('cars/operating_image', 'deleteOperatingImage')->name('cars.operating_image');
                    Route::get('/export-cars', 'export')->name('export.cars');
                    Route::get('dashboard/cars/search', 'search')->name('car.search');
                    Route::get('/cars/get/details', 'details')->name('cars.details');
                    Route::post('car/check-technical-photo', 'deleteTechnicalPhoto')->name('cars.technical_photo'); // to delete the photo of the technical cars
                    Route::post('cars/deleteDoc','deletePhotos')->name('cars.deleteDoc');
                    // car table filter
                    Route::get('/cars/filter/table', 'CarTableFilter')->name('rent_cars');

                    // analysis filters (مركبات متوفرة و غير مؤجرة )
                    Route::get('/filter/analyse/availableCars/{status}', 'filter')->name('filter');
                    // analysis filters المركبات المتأخرة ماليا للعقود المعلقه
                    Route::get('/filter/analyse/getSuspendedCars/{status}', 'filter')->name('filter.getSuspendedCars');
                    // analysis filters المركبات المتأخرة ماليا للعقود المعلقه
                    Route::get('/filter/analyse/financially_delinquent_vehicles_existing_contracts/{status}', 'getFinanciallyDelinquent')->name('filter.financially_delinquent');
                });
                    // Maintenance management إدارة الصيانة
                    Route::resource('workshopBranches',WorkshopBranchController::class)->middleware('permission:workshop_branches');
                    Route::get('dashboard/workshopBranches/search',[WorkshopBranchController::class, 'search'])->name('workshopBranch.search');

                    Route::resource('workshopTypes',WorkshopTypeController::class)->middleware('permission:workshop_types');
                    Route::get('dashboard/workshopTypes/search',[WorkshopTypeController::class, 'search'])->name('workshopType.search');

                    Route::resource('maintenanceOrders',MaintenanceOrderController::class)->middleware('permission:maintenance_orders');
                    Route::get('dashboard/maintenanceOrders/search',[MaintenanceOrderController::class, 'search'])->name('maintenanceOrder.search');
                    Route::get('/get-exit-counter', [MaintenanceOrderController::class, 'getExitCounter'])->name('getExitCounter');
                    Route::post('/order-maintenance/delete-document', [MaintenanceOrderController::class, 'deleteDocument'])->name('maintenanceOrders.deleteDocument');


                    Route::resource('maintenanceItems',MaintenanceItemsController::class)->middleware('permission:maintenance_items');
                    Route::get('dashboard/maintenanceItems/search',[MaintenanceItemsController::class, 'search'])->name('maintenanceItem.search');

                    Route::resource('externalMaintenanceDocuments',ExternalMaintenanceController::class)->middleware('permission:external_documents');
                    Route::get('dashboard/externalMaintenanceDocuments/search',[ExternalMaintenanceController::class, 'search'])->name('externalMaintenanceDocument.search');
                    Route::post('/external-maintenance/delete-document', [ExternalMaintenanceController::class, 'deleteDocument'])->name('external-maintenance.deleteDocument');

                    Route::resource('suppliers',SupplierController::class)->middleware('permission:supplier_management');
                    Route::get('dashboard/suppliers/search',[SupplierController::class, 'search'])->name('supplier.search');

                    Route::resource('maintenancePurchases',MaintenancePurchaseController::class)->middleware('permission:maintenance_purchases');
                    Route::get('dashboard/maintenancePurchases/search',[MaintenancePurchaseController::class, 'search'])->name('maintenancePurchase.search');

                    Route::resource('billingManagements',BillingManagementController::class)->middleware('permission:billing_management');
                    Route::get('dashboard/billingManagements/search',[BillingManagementController::class, 'search'])->name('billingManagement.search');
                    Route::get('/get-exit-tax-number', [BillingManagementController::class, 'getExitTaxNumber'])->name('getExitTaxNumber');

                    // Payment Management

                    Route::resource('receipts',ReceiptController::class)->middleware('permission:receipt_management');
                    Route::get('dashboard/receipts/search',[ReceiptController::class, 'search'])->name('receipt.search');

                    Route::resource('debtCollections',DebtCollectionController::class)->middleware('permission:debt_collection');
                    Route::get('dashboard/debtCollections/search',[DebtCollectionController::class, 'search'])->name('debtCollection.search');

                    Route::resource('exchanges',ExchangeController::class)->middleware('permission:exchange_bonds');
                    Route::get('dashboard/exchanges/search',[ExchangeController::class, 'search'])->name('exchange.search');


                    Route::resource('debtExchanges',DeptExchangeController::class)->middleware('permission:debt_exchange');
                    Route::get('dashboard/debtExchanges/search',[DeptExchangeController::class, 'search'])->name('debtExchange.search');

                    // Investor Management

                    Route::resource('investorManagements',InvestorManagementController::class)->middleware('permission:investor_management');
                    Route::get('dashboard/investorManagements/search',[InvestorManagementController::class, 'search'])->name('investorManagement.search');

                    //__// reports Management
                    // vehicle reports
                    Route::controller(VehicleReportController::class)->group(function (){
                        Route::get('reports/vehicleStatusReport','vehicleStatusForm')->name('vehicleStatusReport')->middleware('permission:vehicle_status_report');
                        Route::get('reports/vehicleRentNumberReport','vehicleRentNumberForm')->name('vehicleRentNumberReport')->middleware('permission:vehicle_rent_number_report');
                        Route::get('reports/vehicleRentNumberReport/results','vehicleRentNumberResult')->name('vehicleRentNumberResult');

                        Route::get('reports/vehicleTypeBranchReport','vehicleTypeBranchForm')->name('vehicleTypeBranchReport')->middleware('permission:vehicle_type_branch_report');
                        Route::get('reports/vehicleTypeBranchReport/results','vehicleTypeBranchResult')->name('vehicleTypeBranchResult');

                        Route::get('reports/companyVehiclesSummaryReport','companyVehiclesSummaryForm')->name('companyVehiclesSummaryReport')->middleware('permission:company_vehicles_summary_report');
                        Route::get('reports/companyVehiclesSummaryReport/results','companyVehiclesSummaryResult')->name('companyVehiclesSummaryResult');

                        Route::get('reports/vehiclesRentDetailsReport','vehiclesRentDetailsForm')->name('vehiclesRentDetailsReport')->middleware('permission:vehicles_rent_details_report');
                        Route::get('reports/vehiclesRentDetailsReport/results','vehiclesRentDetailsResult')->name('vehiclesRentDetailsResult');

                        Route::get('reports/dailyVehicleMovementReport','dailyVehicleMovementForm')->name('dailyVehicleMovementReport')->middleware('permission:daily_vehicle_movement_report');
                        Route::get('reports/dailyVehicleMovementReport/results','dailyVehicleMovementResult')->name('dailyVehicleMovementResult');
                });

                    // account reports
                    Route::controller(AccountReportController::class)->group(function (){

                        Route::get('reports/vehicleRevenueExpensesReport','vehicleRevenueExpensesForm')->name('vehicleRevenueExpensesReport')->middleware('permission:vehicle_revenue_expenses_report');
                        Route::get('reports/vehicleRevenueExpensesReport/results','vehicleRevenueExpensesResult')->name('vehicleRevenueExpensesResult');

                        Route::get('reports/contractReport','contractForm')->name('contractReport')->middleware('permission:contract_report');
                        Route::get('reports/contractReport/results','contractResult')->name('contractResult');

                        Route::get('reports/dailyMovementReport','dailyMovementForm')->name('dailyMovementReport')->middleware('permission:daily_movement_report');
                        Route::get('reports/dailyMovementReport/results','dailyMovementResult')->name('dailyMovementResult');
                    });

//                    Route::get('reports/vehicleStatusReport',[VehicleReportController::class,'vehicleStatusForm'])->name('vehicleStatusReport')->middleware('permission:vehicle_status_report');
//                    Route::get('reports/vehicleRentNumberReport',[VehicleReportController::class,'vehicleRentNumberForm'])->name('vehicleRentNumberReport')->middleware('permission:vehicle_rent_number_report');
//                    Route::get('reports/vehicleRentNumberReport/results',[VehicleReportController::class,'vehicleRentNumberResult'])->name('vehicleRentNumberResult');
//
//                    Route::get('reports/vehicleTypeBranchReport',[VehicleReportController::class,'vehicleTypeBranchForm'])->name('vehicleTypeBranchReport')->middleware('permission:vehicle_type_branch_report');
//                    Route::get('reports/vehicleTypeBranchReport/results',[VehicleReportController::class,'vehicleTypeBranchResult'])->name('vehicleTypeBranchResult');
//
//                    Route::get('reports/companyVehiclesSummaryReport',[VehicleReportController::class,'companyVehiclesSummaryForm'])->name('companyVehiclesSummaryReport')->middleware('permission:company_vehicles_summary_report');
//                    Route::get('reports/companyVehiclesSummaryReport/results',[VehicleReportController::class,'companyVehiclesSummaryResult'])->name('companyVehiclesSummaryResult');
//
//                    Route::get('reports/vehiclesRentDetailsReport',[VehicleReportController::class,'vehiclesRentDetailsForm'])->name('vehiclesRentDetailsReport')->middleware('permission:vehicles_rent_details_report');
//                    Route::get('reports/vehiclesRentDetailsReport/results',[VehicleReportController::class,'vehiclesRentDetailsResult'])->name('vehiclesRentDetailsResult');
//
//                    Route::get('reports/dailyVehicleMovementReport',[VehicleReportController::class,'dailyVehicleMovementForm'])->name('dailyVehicleMovementReport')->middleware('permission:daily_vehicle_movement_report');
//                    Route::get('reports/dailyVehicleMovementReport/results',[VehicleReportController::class,'dailyVehicleMovementResult'])->name('dailyVehicleMovementResult');

//                    Route::get('reports/filter',[CarReportsFilterController::class,'reportFilterForm'])->name('reportFilterForm')->middleware('permission:report_management');
//                    Route::get('report-filter/results',[CarReportsFilterController::class,'reportFilter'])->name('reportFilter');
//                    Route::get('/report-cars',  [CarReportsFilterController::class, 'export'])->name('export.reports');


                    Route::get('settings/edit',[SettingController::class , 'edit'])->name('settings.edit')->middleware('permission:system_settings');
                    Route::put('settings/update/{id}',[SettingController::class , 'update'])->name('settings.update');


                ## Setting
                Route::resource('metas', MetaController::class);

                ## general seo Routes
                Route::get('get_general_seo', [MetaController::class, 'getSeo'])->name('general_seo.index');
                Route::post('update_general_seo', [MetaController::class, 'updateSeo'])->name('general_seo.update');


                Route::get('/logout', [AuthController::class, 'logout']);
            });
        });
        Route::post('/language-toggle', [AdminController::class, 'toggleLanguage'])->name('dashboard.language.toggle');

    });
});


Route::get('/xclear', function() {
    Artisan::call('config:cache');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('view:cache');
    Artisan::call('optimize:clear');
    return 'cleared';
});
