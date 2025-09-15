<?php

// resources/lang/ar/admin.php
return [
    'id' => 'المعرف',
    'name' => 'الاسم',
    'email' => 'البريد الالكتروني',
    'created_at' => 'تاريخ الإنشاء',
    'actions' => 'الإجراءات',
    'choose_supplier' => 'اختر اسم المورد',
    'edit' => 'تحرير',
    'delete' => 'حذف',
    'update' => 'تحديث',
    'add' => 'إضافة',
    'submit' => 'إرسال',
    'cancel' => 'إلغاء',
    'confirm_delete' => 'هل أنت متأكد؟',
    'delete_warning' => 'لن تتمكن من التراجع عن هذا!',
    'delete_confirmation' => 'نعم، احذفه!',
    'view' => 'عرض',
    'search' => 'بحث',
    'import' => 'استيراد',
    'export' => 'تصدير',
    'choose_purchases' => 'اختر المشتريات',
    'invoice_number' => 'رقم الفاتورة',
    'enter_invoice_number' => 'ادخل رقم الفاتورة',
    'invoice_date' => 'تاريخ الفاتورة',
    'enter_invoice_date' => 'ادخل تاريخ الفاتورة',
    'amount_before_tax' => 'المبلغ قبل الضريبة',
    'tax_percentage' => 'نسبة الضريبة',
    'enter_tax_percentage' => 'أدخل نسبة الضريبة',
    'total_after_tax' => 'المجموع بعد الضريبة',
    'enter_total_after_tax' => 'ادخل المجموع بعد الضريبة',
    'supplier_tax_number' => 'الرقم الضريبي للمورد',
    'supplier_tax_number_placeholder' => 'الرقم الضريبي للمورد',
    'purchase_quantity' => 'كمية المشتريات', // New translation key
    'enter_purchase_quantity' => 'ادخل كمية المشتريات', // New placeholder translation
    'select_supplier' => 'اختر مورد',
    'select_purchases' => 'اختر مشترريات',

    'show_invoice' => 'عرض الفاتورة',
    'invoice_details' => 'تفاصيل الفاتورة',
    'supplier_name' => 'اسم المورد:',
    'attached_purchases' => 'المشتريات المرفقة:',
    'back_to_list' => 'الرجوع إلى القائمة',

    'edit_invoice' => 'تحرير الفاتورة',
    'table_title' => 'إدارة الفواتير', // Billing Management
    'add_invoice' => 'إضافة فاتورة', // Add Invoice
    'number' => 'رقم', // Number
    'no_records' => 'لا توجد سجلات', // No records found
    'show' => 'عرض', // Show
    'confirm_delete_title' => 'هل أنت متأكد؟', // Are you sure?
    'confirm_delete_text' => 'لن تتمكن من التراجع عن هذا!', // You won\'t be able to revert this!
    'confirm_delete_confirm' => 'نعم، احذفه!', // Yes, delete it!
    'confirm_delete_cancel' => 'لا، أ取消!', // No, cancel!

    // for controller
    'add_message'=>'تم إضافة فاتورة  بنجاح',
    'update_message'=>'تم تعديل فاتورة  بنجاح',
    'delete_message'=>'تم حذف فاتورة  بنجاح',
    'bill' => 'فاتورة ',

    // for request
    'supplier_id_required' => 'يرجى اختيار اسم المورد.',
    'supplier_id_exists' => 'المورد المحدد غير موجود.',

    'invoice_number_required' => 'يرجى إدخال رقم الفاتورة.',
    'invoice_number_integer' => 'يجب أن يكون رقم الفاتورة رقمًا.',
    'invoice_number_min' => 'يجب أن يكون رقم الفاتورة أكبر من 0.',

    'invoice_date_required' => 'يرجى إدخال تاريخ الفاتورة.',
    'invoice_date_date' => 'يجب أن يكون تاريخ الفاتورة بتنسيق صحيح.',

    'amount_before_tax_required' => 'يرجى إدخال المبلغ قبل الضريبة.',
    'amount_before_tax_integer' => 'يجب أن يكون المبلغ قبل الضريبة رقمًا.',
    'amount_before_tax_min' => 'يجب ألا يكون المبلغ قبل الضريبة أقل من 1.',

    'tax_percentage_required' => 'يرجى إدخال نسبة الضريبة.',
    'tax_percentage_integer' => 'يجب أن تكون نسبة الضريبة رقمًا.',
    'tax_percentage_min' => 'يجب ألا تكون نسبة الضريبة أقل من 0%.',
    'tax_percentage_max' => 'يجب ألا تكون نسبة الضريبة أكبر من 100%.',

    'total_after_tax_required' => 'يرجى إدخال المجموع بعد الضريبة.',
    'total_after_tax_integer' => 'يجب أن يكون المجموع بعد الضريبة رقمًا.',
    'total_after_tax_min' => 'يجب ألا يكون المجموع بعد الضريبة أقل من 1.',

    'supplier_tax_number_required' => 'يرجى إدخال الرقم الضريبي للمورد.',
    'supplier_tax_number_string' => 'يجب أن يكون الرقم الضريبي بتنسيق نصي.',

    'purchase_quantity_required' => 'يرجى إدخال كمية المشتريات.',
    'purchase_quantity_string' => 'يرجى إدخال كمية المشتريات بتنسيق صحيح.',

    'maintenancePurchases_required' => 'يرجى اختيار المشتريات.',
    'maintenancePurchases_array' => 'يجب أن تكون المشتريات بتنسيق قائمة.',
    'maintenancePurchases_min' => 'يرجى اختيار على الأقل عنصر واحد من المشتريات.',
    'maintenancePurchases_exists' => 'عنصر المشتريات المحدد غير موجود.',
];
