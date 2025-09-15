<?php

return $items = [

    // analyses
    [
        'icon'=>'fas fa-home',
        'route'=>'dashboard.analyses',
        'title'=>'sidebar.dashboard',
        'permission'=>'dashboard',
    ],

    // users
    [
        'icon'=>'fas fa-users',
        'title'=>'sidebar.manage_customers',
        'permission'=>'manage_customers',

        'subItems' => [
            [
                'route'=>'dashboard.users.index',
                'title'=>'sidebar.customer_table',
                'permission'=>'customer_table',
            ],
            [
                'icon' => 'icon-mail-open',
                'route' => 'dashboard.identities.index',
                'title' => 'sidebar.category',
                'permission' => 'category',
            ],
            [
                'icon' => 'icon-mail-open',
                'route' => 'dashboard.identity_classes.index',
                'title' => 'sidebar.identity_class',
                'permission' => 'identity_class',
            ],
            [
                'icon' => 'icon-mail-open',
                'route' => 'dashboard.identity_types.index',
                'title' => 'sidebar.identity_type',
                'permission' => 'identity_type',
            ],
            [
                'icon' => 'icon-mail-open',
                'route' => 'dashboard.discount_lists.index',
                'title' => 'sidebar.discount_list',
                'permission' => 'discount_list',
            ],
        ],
    ],

    // rents
    [
        'icon'=>'fas fa-money-bill-alt',
        'route'=>'dashboard.rents.index',
        'title'=>'sidebar.rent_vehicle',
        'permission'=>'rent_vehicle',
    ],

    // company rents
    [
        'icon'=>'fas fa-landmark',
        'route'=>'dashboard.companyRents.index',
        'title'=>'sidebar.rent_company',
        'permission'=>'rent_company',
    ],

    // cars
    [
        'icon'=>'fas fa-car',
        'title'=>'sidebar.manage_vehicles',
        'permission'=>'manage_vehicles',
        'subItems'=>
            [
                [
                    'route'=>'dashboard.cars.index',
                    'title'=>'sidebar.vehicle_table',
                    'permission'=>'vehicle_table',
                ],
                // types
                [
                    'route'=>'dashboard.types.index',
                    'title'=>'sidebar.vehicle_type',
                    'permission'=>'vehicle_type',
                ],
                // models
                [
                    'route'=>'dashboard.models.index',
                    'title'=>'sidebar.model_management',
                    'permission'=>'model_management',
                ],

                // technical_status
                [
                    'route'=>'dashboard.technicals.index',
                    'title'=>'sidebar.technical_status_management',
                    'permission'=>'technical_status_management',
                ],

                // manufacturers
                [
                    'route'=>'dashboard.manufacturers.index',
                    'title'=>'sidebar.manufacturer_management',
                    'permission'=>'manufacturer_management',
                ],
                // transmissions
                [
                    'route'=>'dashboard.transmissions.index',
                    'title'=>'sidebar.transmission_management',
                    'permission'=>'transmission_management',
                ],
                // insuranceTypes
                [
                    'route'=>'dashboard.insuranceTypes.index',
                    'title'=>'sidebar.insurance_type_management',
                    'permission'=>'insurance_type_management',
                ],
                // sending
                [
                    'route'=>'dashboard.transponders.index',
                    'title'=>'sidebar.transponder_management',
                    'permission'=>'transponder_management',
                ],
                //  receiving
                [
                    'route'=>'dashboard.receives.index',
                    'title'=>'sidebar.receive_management',
                    'permission'=>'receive_management',
                ],
            ]

    ],

    // Alerts
    [
        'icon'=>'icon-mail-open',
        'title'=>'sidebar.manage_alerts',
        'permission'=>'manage_alerts',

        'subItems' => [
            [
                'route'=>'dashboard.notifications.index',
                'title'=>'sidebar.insurance_notifications',
                'permission'=>'insurance_notifications',
            ],
        ],
    ],

    // Payment Management
    [
        'icon'=>'fas fa-dollar-sign',
        'title'=>'sidebar.manage_payments',
        'permission'=>'manage_payments',
        'subItems'=>
            [
                // workshop Branches
                [
                    'route'=>'dashboard.receipts.index',
                    'title'=>'sidebar.receipt_management',
                    'permission'=>'receipt_management',
                ],

                // Debt collection
                [
                    'route'=>'dashboard.debtCollections.index',
                    'title'=>'sidebar.debt_collection',
                    'permission'=>'debt_collection',
                ],

                // Exchange bonds
                [
                    'route'=>'dashboard.exchanges.index',
                    'title'=>'sidebar.exchange_bonds',
                    'permission'=>'exchange_bonds',
                ],

                //  Debt Exchange
                [
                    'route'=>'dashboard.debtExchanges.index',
                    'title'=>'sidebar.debt_exchange',
                    'permission'=>'debt_exchange',
                ],

            ]

    ],

    // Maintenance management
    [
        'icon'=>'fas fa-wrench',
        'title'=>'sidebar.manage_maintenance',
        'permission'=>'manage_maintenance',
        'subItems'=>
            [
                // workshop Branches
                [
                    'route'=>'dashboard.workshopBranches.index',
                    'title'=>'sidebar.workshop_branches',
                    'permission'=>'workshop_branches',
                ],

                // workshop Types
                [
                    'route'=>'dashboard.workshopTypes.index',
                    'title'=>'sidebar.workshop_types',
                    'permission'=>'workshop_types',
                ],

                // maintenance orders
                [
                    'route'=>'dashboard.maintenanceOrders.index',
                    'title'=>'sidebar.maintenance_orders',
                    'permission'=>'maintenance_orders',
                ],

                //  maintenance Items
                [
                    'route'=>'dashboard.maintenanceItems.index',
                    'title'=>'sidebar.maintenance_items',
                    'permission'=>'maintenance_items',
                ],

                //  External Maintenance Documents
                [
                    'route'=>'dashboard.externalMaintenanceDocuments.index',
                    'title'=>'sidebar.external_documents',
                    'permission'=>'external_documents',
                ],

                // Supplier Name Management
                [
                    'route'=>'dashboard.suppliers.index',
                    'title'=>'sidebar.supplier_management',
                    'permission'=>'supplier_management',
                ],

                // Maintenance purchases
                [
                    'route'=>'dashboard.maintenancePurchases.index',
                    'title'=>'sidebar.maintenance_purchases',
                    'permission'=>'maintenance_purchases',
                ],

                // Billing management
                [
                    'route'=>'dashboard.billingManagements.index',
                    'title'=>'sidebar.billing_management',
                    'permission'=>'billing_management',
                ],
            ]

    ],

    // Investor Management
    [
        'icon'=>'fas fa-cash-register',
        'route'=>'dashboard.investorManagements.index',
        'title'=>'sidebar.investor_management',
        'permission'=>'investor_management',
    ],


    // reports Management
    [
        'icon'=>'fas fa-chart-bar',
        'title'=>'sidebar.report_management',
        'permission'=>'report_management',

        'subItems' => [
            // sub items vehicles reports
            [
                'icon'=>'icon-mail-open',
                'title'=>'sidebar.vehicles_reports',
                'permission'=>'vehicles_reports',

                'subSubItems' => [
                    //Vehicle status report.
                    [
                        'route'=>'dashboard.vehicleStatusReport',
                        'title'=>'sidebar.vehicle_status_report',
                        'permission'=>'vehicle_status_report',
                    ],

                    //Number of rent for the vehicle report.
                    [
                        'route'=>'dashboard.vehicleRentNumberReport',
                        'title'=>'sidebar.vehicle_rent_number_report',
                        'permission'=>'vehicle_rent_number_report',
                    ],

                    // vehicle type and branch report
                    [
                        'route'=>'dashboard.vehicleTypeBranchReport',
                        'title'=>'sidebar.vehicle_type_branch_report',
                        'permission'=>'vehicle_type_branch_report',
                    ],

                    // Company Vehicles Summary report
                    [
                        'route'=>'dashboard.companyVehiclesSummaryReport',
                        'title'=>'sidebar.company_vehicles_summary_report',
                        'permission'=>'company_vehicles_summary_report',
                    ],

                    // Vehicles rent details report
                    [
                        'route'=>'dashboard.vehiclesRentDetailsReport',
                        'title'=>'sidebar.vehicles_rent_details_report',
                        'permission'=>'vehicles_rent_details_report',
                    ],

                    // Daily vehicle movement Report
                    [
                        'route'=>'dashboard.dailyVehicleMovementReport',
                        'title'=>'sidebar.daily_vehicle_movement_report',
                        'permission'=>'daily_vehicle_movement_report',
                    ],
                ],

            ],

            // sub items Accounts Reports
            [
                'icon'=>'icon-mail-open',
                'title'=>'sidebar.accounts_reports',
                'permission'=>'accounts_reports',

                'subSubItems' => [
                    // Vehicle revenue and expenses
                    [
                        'route'=>'dashboard.vehicleRevenueExpensesReport',
                        'title'=>'sidebar.vehicle_revenue_expenses_report',
                        'permission'=>'vehicle_revenue_expenses_report',
                    ],

                    // Contract report
                    [
                        'route'=>'dashboard.contractReport',
                        'title'=>'sidebar.contract_report',
                        'permission'=>'contract_report',
                    ],

                    // Daily movement report
                    [
                        'route'=>'dashboard.dailyMovementReport',
                        'title'=>'sidebar.daily_movement_report',
                        'permission'=>'daily_movement_report',
                    ],

                ],
            ],

            // sub items maintenance reports
            [
                'icon'=>'icon-mail-open',
                'title'=>'sidebar.maintenance_reports',
                'permission'=>'maintenance_reports',
            ],
        ],
    ],

    // admins
      [
        'icon'=>'fas fa-lock',
        'route'=>'dashboard.admins.index',
        'title'=>'sidebar.manage_admins',
        'permission'=>'manage_admins',
      ],



    // membership
    [
        'icon'=>'fas fa-share',
        'route'=>'dashboard.memberships.index',
        'title'=>'sidebar.memberships',
        'permission'=>'memberships',
    ],


    // drivers
    [
        'icon'=>'mdi mdi-steering',
        'route'=>'dashboard.drivers.index',
        'title'=>'sidebar.manage_drivers',
        'permission'=>'manage_drivers',
    ],

    // branch
    [
        'icon'=>'fas fa-code-branch',
        'route'=>'dashboard.branches.index',
        'title'=>'sidebar.manage_branches',
        'permission'=>'manage_branches',
    ],

    // accessories
    [
    'icon'=>'fas fa-address-card',
    'route'=>'dashboard.accessories.index',
    'title'=>'sidebar.manage_accessories',
    'permission'=>'manage_accessories',
    ],

    // offers
    [
        'icon'=>'fas fa-coffee',
        'route'=>'dashboard.offers.index',
        'title'=>'sidebar.manage_offers',
        'permission'=>'manage_offers',
    ],

    // contracts
    [
        'icon'=>'fas fa-file-contract',
//        'route'=>'dashboard.contracts.index',
        'title'=>'sidebar.manage_contracts',
        'permission'=>'manage_contracts',
        'subItems'=>
            [
                // opened contract
                [
                    'route'=>'dashboard.contracts.index',
                    'title'=>'sidebar.open_contract',
                    'permission'=>'open_contract',
                ],
                // suspension contract
                [
                    'route'=>'dashboard.contracts.suspensionContracts',
                    'title'=>'sidebar.suspension_contract',
                    'permission'=>'suspension_contract',
                ],
                // extension contract
                [
                    'route'=>'dashboard.contracts.extensionContracts',
                    'title'=>'sidebar.extension_contract',
                    'permission'=>'extension_contract',
                ],
                // closure of the contract
                [
                    'route'=>'dashboard.contracts.closureContracts',
                    'title'=>'sidebar.closure_contract',
                    'permission'=>'closure_contract',
                ],
            ]

    ],

    // returned cars
    [
        'icon'=>'fas fa-redo-alt',
        'route'=>'dashboard.returns.index',
        'title'=>'sidebar.returned_vehicles',
        'permission'=>'returned_vehicles',
    ],

    // closure of the contract
    [
        'icon'=>'fas fa-circle-notch',
        'route'=>'dashboard.closure_contracts',
        'title'=>'sidebar.closure_contracts',
        'permission'=>'closure_contracts',
    ],

    // settings
    [
        'icon'=>'mdi-content-save-settings',
        'route'=>'dashboard.settings.edit',
        'title'=>'sidebar.system_settings',
        'permission'=>'system_settings',
    ],
    //end

];
