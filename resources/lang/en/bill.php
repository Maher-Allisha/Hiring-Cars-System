<?php

// resources/lang/ar/admin.php
return [
    'id' => 'ID',
    'name' => 'Name',
    'email' => 'Email',
    'created_at' => 'Created At',
    'actions' => 'Actions',
    'choose_supplier' => 'Choose Supplier',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'update' => 'Update',
    'add' => 'Add',
    'submit' => 'Submit',
    'cancel' => 'Cancel',
    'confirm_delete' => 'Are you sure?',
    'delete_warning' => 'You won’t be able to undo this!',
    'delete_confirmation' => 'Yes, delete it!',
    'view' => 'View',
    'search' => 'Search',
    'import' => 'Import',
    'export' => 'Export',
    'choose_purchases' => 'Choose Purchases',
    'invoice_number' => 'Invoice Number',
    'enter_invoice_number' => 'Enter Invoice Number',
    'invoice_date' => 'Invoice Date',
    'enter_invoice_date' => 'Enter Invoice Date',
    'amount_before_tax' => 'Amount Before Tax',
    'tax_percentage' => 'Tax Percentage',
    'enter_tax_percentage' => 'Enter tax percentage',
    'total_after_tax' => 'Total After Tax',
    'enter_total_after_tax' => 'Enter the total after tax',
    'supplier_tax_number' => 'Supplier Tax Number',
    'supplier_tax_number_placeholder' => 'Supplier Tax Number',
    'purchase_quantity' => 'Purchase Quantity', // New translation key
    'enter_purchase_quantity' => 'Enter the purchase quantity',
    'select_supplier' => 'Select supplier',
    'select_purchases' => 'Select purchases',
    'edit_invoice' => 'Edit Bill',

    'show_invoice' => 'Show Invoice',
    'invoice_details' => 'Invoice Details',
    'supplier_name' => 'Supplier Name:',
    'attached_purchases' => 'Attached Purchases:',
    'back_to_list' => 'Back to List',

    'table_title' => 'Billing Management', // Adjust as needed
    'add_invoice' => 'Add Invoice', // Adjust as needed
    'number' => 'Number',
    'no_records' => 'No records found',
    'show' => 'Show',
    'confirm_delete_title' => 'Are you sure?',
    'confirm_delete_text' => 'You won\'t be able to revert this!',
    'confirm_delete_confirm' => 'Yes, delete it!',
    'confirm_delete_cancel' => 'No, cancel!',

    // for controller
    'add_message'=>'Bill was added successfully',
    'update_message'=>'Bill was updated successfully',
    'delete_message'=>'Bill was deleted successfully',
    'bill' => 'Bill',

    // for request

    'supplier_id_required' => 'Please select the supplier name.',
    'supplier_id_exists' => 'The selected supplier does not exist.',

    'invoice_number_required' => 'Please enter the invoice number.',
    'invoice_number_integer' => 'The invoice number must be an integer.',
    'invoice_number_min' => 'The invoice number must be greater than 0.',

    'invoice_date_required' => 'Please enter the invoice date.',
    'invoice_date_date' => 'The invoice date must be in the correct format.',

    'amount_before_tax_required' => 'Please enter the amount before tax.',
    'amount_before_tax_integer' => 'The amount before tax must be an integer.',
    'amount_before_tax_min' => 'The amount before tax must not be less than 1.',

    'tax_percentage_required' => 'Please enter the tax percentage.',
    'tax_percentage_integer' => 'The tax percentage must be an integer.',
    'tax_percentage_min' => 'The tax percentage must not be less than 0%.',
    'tax_percentage_max' => 'The tax percentage must not be greater than 100%.',

    'total_after_tax_required' => 'Please enter the total after tax.',
    'total_after_tax_integer' => 'The total after tax must be an integer.',
    'total_after_tax_min' => 'The total after tax must not be less than 1.',

    'supplier_tax_number_required' => 'Please enter the supplier\'s tax number.',
    'supplier_tax_number_string' => 'The tax number must be in string format.',

    'purchase_quantity_required' => 'Please enter the purchase quantity.',
    'purchase_quantity_string' => 'Please enter the purchase quantity in the correct format.',

    'maintenancePurchases_required' => 'Please select the purchases.',
    'maintenancePurchases_array' => 'The purchases must be in array format.',
    'maintenancePurchases_min' => 'Please select at least one item from the purchases.',
    'maintenancePurchases_exists' => 'The selected purchase item does not exist.',

];

