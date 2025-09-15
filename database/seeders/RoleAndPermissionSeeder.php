<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions =
            [
            'dashboard',
// admin permissions
            'manage_admins',
            'add_admin',
            'edit_admin',
            'show_admin',
            'delete_admin',

// membership permissions
            'memberships',
            'add_membership',
            'edit_membership',
            'delete_membership',

// manage_customers customers
            'manage_customers',
            'customer_table',
            'add_customer',
            'edit_customer',
            'show_customer',
            'delete_customer',
            'print_customer',

// identities permissions
            'category',
            'add_category',
            'edit_category',
            'delete_category',

// identity_class permissions
            'identity_class',
            'add_identity_class',
            'edit_identity_class',
            'delete_identity_class',

// identity_type permissions
            'identity_type',
            'add_identity_type',
            'edit_identity_type',
            'delete_identity_type',

// discount_list permissions
            'discount_list',
            'add_discount_list',
            'edit_discount_list',
            'delete_discount_list',

// manage_drivers permissions
            'manage_drivers',
            'add_driver',
            'edit_driver',
            'show_driver',
            'delete_driver',
            'print_driver',

// manage_branches permissions
            'manage_branches',
            'add_branch',
            'edit_branch',
            'delete_branch',

// manage_vehicles permissions
            'manage_vehicles',
            'vehicle_table',
            'add_vehicle',
            'edit_vehicle',
            'show_vehicle',
            'delete_vehicle',

// vehicle_type permissions
            'vehicle_type',
            'add_vehicle_type',
            'edit_vehicle_type',
            'delete_vehicle_type',

// model_management permissions
            'model_management',
            'add_model',
            'edit_model',
            'delete_model',

// technical_status_management permissions
            'technical_status_management',
            'add_technical_status',
            'edit_technical_status',
            'delete_technical_status',

// manufacturer_management permissions
            'manufacturer_management',
            'add_manufacturer',
            'edit_manufacturer',
            'delete_manufacturer',

// transmission_management permissions
            'transmission_management',
            'add_transmission',
            'edit_transmission',
            'delete_transmission',

// insurance_type_management permissions
            'insurance_type_management',
            'add_insurance_type',
            'edit_insurance_type',
            'delete_insurance_type',

// transponder_management permissions
            'transponder_management',
            'add_transponder',
            'edit_transponder',
            'show_transponder',
            'delete_transponder',

// receive_management permissions
            'receive_management',
            'edit_receive',
            'show_receive',

// manage_alerts permissions
            'manage_alerts',
            'insurance_notifications',

// manage_accessories permissions
            'manage_accessories',
            'add_accessory',
            'edit_accessory',
            'delete_accessory',

// manage_offers permissions
            'manage_offers',
            'add_offer',
            'edit_offer',
            'show_offer',
            'delete_offer',

// rent_vehicle permissions
            'rent_vehicle',
            'add_rent_vehicle',
            'edit_rent_vehicle',
            'show_rent_vehicle',
            'delete_rent_vehicle',

// rent_company permissions
            'rent_company',
            'add_rent_company',
            'edit_rent_company',
            'show_rent_company',
            'delete_rent_company',

// manage_contracts permissions
            'manage_contracts',
            'add_contract',
            'edit_contract',
            'show_contract',
            'delete_contract',
            'print_contract',

            'open_contract',
            'suspension_contract',
            'extension_contract',
            'closure_contract',
            'show_customer_follow',

            // new for contract table button
            'close',
            'extend',
            'suspend',


// returned_vehicles permissions
            'returned_vehicles',
            'show_returned_vehicles',
            'delete_returned_vehicles',

// closure_contracts permissions
            'closure_contracts',
            'edit_closure_contracts',
            'show_closure_contracts',

// manage_maintenance permissions
            'manage_maintenance',

// workshop_branches permissions
            'workshop_branches',
            'add_workshop_branch',
            'edit_workshop_branch',
            'delete_workshop_branch',

// workshop_types permissions
            'workshop_types',
            'add_workshop_type',
            'edit_workshop_type',
            'delete_workshop_type',

// maintenance_orders permissions
            'maintenance_orders',
            'add_maintenance_order',
            'edit_maintenance_order',
            'show_maintenance_order',
            'delete_maintenance_order',

// maintenance_items permissions
            'maintenance_items',
            'add_maintenance_item',
            'edit_maintenance_item',
            'delete_maintenance_item',

// external_documents permissions
            'external_documents',
            'add_external_document',
            'edit_external_document',
            'delete_external_document',

// supplier_management permissions
            'supplier_management',
            'add_supplier',
            'edit_supplier',
            'delete_supplier',

// maintenance_purchases permissions
            'maintenance_purchases',
            'add_maintenance_purchase',
            'edit_maintenance_purchase',
            'delete_maintenance_purchase',

// billing_management permissions
            'billing_management',
            'add_billing',
            'edit_billing',
            'show_billing',
            'delete_billing',

// manage_payments permissions
            'manage_payments',

// receipt_management permissions
            'receipt_management',
            'add_receipt',
            'edit_receipt',
            'show_receipt',
            'delete_receipt',

// debt_collection permissions
            'debt_collection',
            'add_debt_collection',
            'edit_debt_collection',
            'show_debt_collection',
            'delete_debt_collection',

// exchange_bonds permissions
            'exchange_bonds',
            'add_exchange_bonds',
            'edit_exchange_bonds',
            'show_exchange_bonds',
            'delete_exchange_bonds',

// debt_exchange permissions
            'debt_exchange',
            'add_debt_exchange',
            'edit_debt_exchange',
            'show_debt_exchange',
            'delete_debt_exchange',

// investor_management permissions
            'investor_management',
            'add_investor',
            'edit_investor',
            'show_investor',
            'delete_investor',

// report_management permissions
            'report_management',
            //  vehicles reports
            'vehicles_reports',
            'vehicle_status_report',
            'vehicle_rent_number_report',
            'vehicle_type_branch_report',
            'company_vehicles_summary_report',
            'vehicles_rent_details_report',
            'daily_vehicle_movement_report',

            //  account reports
            'accounts_reports',
            'vehicle_revenue_expenses_report',
            'contract_report',
            'daily_movement_report',

            //  maintenance reports
            'maintenance_reports',


// system_settings permissions
            'system_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'admin']);
        }
        $admin = Admin::query()->where('id','=',1)->first();
        $superAdminRole = Role::query()->firstOrCreate(['name' => 'super_admin', 'guard_name' => 'admin']);
        $admin->assignRole('super_admin');
        $admin->syncPermissions(Permission::all());
//        $superAdminRole->givePermissionTo(Permission::all());
    }
}
