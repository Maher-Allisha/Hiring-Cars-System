<?php

return [

    'add_maintenance_order' => 'Add Maintenance Order',
    'choose_plate_number' => 'Choose Plate Number',
    'choose_vehicle' => 'Choose Vehicle',
    'choose_driver' => 'Choose Driver',
    'choose_workshop_branch' => 'Choose Workshop Branch',
    'choose_workshop_type' => 'Choose Workshop Type',
    'maintenance_items' => 'Maintenance Items',
    'choose_category' => 'Choose Category',
    'code' => 'Code',
    'enter_code' => 'Enter Code',
    'exit_counter' => 'Exit Counter',
    'enter_exit_counter' => 'Please Enter Exit Counter',
    'current_date' => 'Current Date',
    'enter_current_date' => 'Enter Current Date',
    'replay_date' => 'Replay Date',
    'enter_replay_date' => 'Enter Replay Date',
    'add_notes' => 'Add Notes',
    'enter_notes' => 'Enter Notes',
    'other_documents' => 'Other Documents',
    'maintenance' => 'Maintenance',
    'service' => 'Service',
    'accident' => 'Accident',

    'edit_maintenance_order' => 'Edit Maintenance Order',
    'show_maintenance_order' => 'Show Maintenance Order',
    'maintenance_order_details' => 'Maintenance Order Details',
    'plate_number' => 'Plate Number',
    'driver_name' => 'Driver Name',
    'workshop_branch' => 'Workshop Branch',
    'workshop_type' => 'Workshop Type',
    'order_code' => 'Order Code',
    'category' => 'Category',
    'not_available' => 'Not Available',
    'notes' => 'Notes',
    'no_notes' => 'No Notes',
    'attached_documents' => 'Attached Documents',
    'view_document' => 'View Document',
    'back_to_list' => 'Back to List',

    'table_title' => 'Maintenance Orders Table',
    'add_order' => 'Add Maintenance Order',
    'number' => 'Number',
    'actions' => 'Actions',
    'no_data' => 'No Data Available to Display',
    'edit' => 'Edit',
    'show' => 'Show',
    'delete' => 'Delete',
    'confirm_delete_title' => 'Are You Sure?',
    'confirm_delete_text' => 'You will not be able to revert this!',
    'confirm' => 'Yes, Delete it!',
    'cancel' => 'Cancel',

    // for controller
    'add_message' => 'Maintenance Order Added Successfully',
    'update_message' => 'Maintenance Order Updated Successfully',
    'delete_message' => 'Maintenance Order Deleted Successfully',
    'maintenance_order' => 'Maintenance Order',

    // for MaintenanceOrderRequest

    'car_id.required' => 'Please select a car.',
    'car_id.exists' => 'The selected car does not exist.',

    'driver_id.required' => 'Please select a driver.',
    'driver_id.exists' => 'The selected driver does not exist.',

    'workshop_branch_id.required' => 'Please select a workshop branch.',
    'workshop_branch_id.exists' => 'The selected workshop branch does not exist.',

    'workshop_type_id.required' => 'Please select a workshop type.',
    'workshop_type_id.exists' => 'The selected workshop type does not exist.',

    'maintenanceItems.required' => 'Please select maintenance items.',
    'maintenanceItems.array' => 'Maintenance items must be a list.',
    'maintenanceItems.exists' => 'One of the selected maintenance items does not exist.',

    'code.required' => 'Please enter the code.',

    'current_date.required' => 'Please enter the current date.',
    'current_date.date' => 'Please enter a valid date.',

    'exit_counter.required' => 'Please manually enter the current exit counter.',
    'exit_counter.numeric' => 'The exit counter must be a number.',

    'category.in' => 'The selected category is invalid.',

    'replay_date.date' => 'Please enter a valid replay date.',
    'replay_date.after_or_equal' => 'The replay date must be after or equal to the current date.',
    'replay_date.required' => 'The replay date is required',

    'notes.string' => 'Notes must be a string.',

    'documents.mimes' => 'Documents must be of type: pdf, jpeg, png, jpg.',


];
