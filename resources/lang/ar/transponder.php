<?php

return [
    // table

    'number' => 'الرقم',
    'car' => 'المركبة',
    'driver' => 'السائق',
    'branch' => 'الفرع',
    'car_status' => 'حالة المركبة',
    'actions' => 'التحكم',
    'edit' => 'تحرير',
    'view' => 'عرض',
    'delete' => 'حذف',


// General
    'table_transponder' => 'جدول إرسال المركبات',
    'send_car' => 'إرسال سيارة',
    'no_transponders' => 'لا يوجد مركبات مرسلة لعرضهم الآن',
    'delivered' => 'مستلمة',
    'not_delivered' => 'غير مستلمة',
    'confirm_delete_title' => 'هل أنت متأكد؟',
    'confirm_delete_text' => 'لن تتمكن من التراجع عن هذا!',
    'confirm_delete_button' => 'نعم، احذفه!',
    'cancel' => 'إلغاء',

    // Add Blade
    'add_title' => 'إضافة مركبة جديدة',
    'add_success' => 'تمت إضافة المركبة بنجاح',
    'add_error' => 'فشل إضافة المركبة، يرجى المحاولة مرة أخرى',

    // Edit Blade
    'edit_title' => 'تحرير المركبة',
    'edit_success' => 'تم تحديث المركبة بنجاح',
    'edit_error' => 'فشل تحديث المركبة، يرجى المحاولة مرة أخرى',

    // Show Blade
    'show_title' => 'عرض تفاصيل المركبة',
    'show_description' => 'وصف المركبة',
    'show_driver' => 'السائق',
    'show_branch' => 'الفرع',



    // for controller

    'add_message' => 'تم إضافة مركبة مرسلة بنجاح',
    'update_message' => 'تم التعديل على مركبة مرسلة بنجاح',
    'delete_message' => 'تم حذف مركبة مرسلة بنجاح',
    'edit_message' => 'تم حذف مركبة مرسلة بنجاح',
    'show_message' => 'تم حذف مركبة مرسلة بنجاح',
    'manufacturer' => 'مركبة مرسلة',

    // for request

    'note_required' => 'هذا الحقل مطلوب',
    'note_max' => 'يجب ألا يتجاوز الحقل الملاحظة 255 حرفًا.',

    'car_id_required' => 'حقل معرف المركبة مطلوب.',
    'car_id_integer' => 'يجب أن يكون معرف المركبة عدد صحيح.',
    'car_id_exists' => 'المركبة المختارة غير موجودة.',

    'branch_id_required' => 'حقل معرف الفرع مطلوب.',
    'branch_id_integer' => 'يجب أن يكون معرف الفرع عدد صحيح.',
    'branch_id_exists' => 'الفرع المختار غير موجود.',

    'driver_id_required' => 'حقل معرف السائق مطلوب.',
    'driver_id_integer' => 'يجب أن يكون معرف السائق عدد صحيح.',
    'driver_id_exists' => 'السائق المختار غير موجود.',

    'fuel_type_required' => 'حقل نوع الوقود مطلوب.',
    'fuel_type_string' => 'يجب أن يكون نوع الوقود نصًا.',
    'fuel_type_max' => 'يجب ألا يتجاوز نوع الوقود 255 حرفًا.',

    'meter_reading_required' => 'قراءة العداد مطلوبة.',
    'meter_reading_string' => 'يجب أن تكون قراءة العداد عددًا صحيحًا.',
    'meter_reading_min' => 'قراءة العداد يجب أن تكون صفرًا أو أكثر.',

    'oil_type_required' => 'حقل نوع الزيت مطلوب.',
    'oil_type_max' => 'يجب ألا يتجاوز نوع الزيت 255 حرفًا.',

    'reflective_triangle_availability_required' => 'توفر المثلث العاكس مطلوب.',
    'reflective_triangle_availability_string' => 'يجب أن يكون توفر المثلث العاكس صحيح أو خطأ.',

    'fire_extinguisher_availability_required' => 'توفر طفاية الحريق مطلوب.',
    'fire_extinguisher_availability_string' => 'يجب أن يكون توفر طفاية الحريق صحيح أو خطأ.',

    'interior_screen_status_required' => 'حالة الشاشة الداخلية مطلوبة.',
    'interior_screen_status_max' => 'يجب ألا تتجاوز حالة الشاشة الداخلية 255 حرفًا.',

    'interior_upholstery_status_required' => 'حالة تنجيد الداخلية مطلوبة.',

    'tire_status_required' => 'حالة الإطارات مطلوبة.',

    'first_aid_kit_status_required' => 'توفر حقيبة الإسعافات الأولية مطلوب.',
    'first_aid_kit_status_string' => 'يجب أن يكون توفر حقيبة الإسعافات الأولية صحيح أو خطأ.',

    'amount_of_fuel_available_required' => 'كمية الوقود المتاحة مطلوبة.',
    'amount_of_fuel_available_string' => 'يجب أن تكون كمية الوقود المتاحة عددًا صحيحًا.',

    'recall_date_date' => 'يجب أن يكون تاريخ الاستدعاء تاريخًا صالحًا.',
    'oil_change_date_date' => 'يجب أن يكون تاريخ تغيير الزيت تاريخًا صالحًا.',

    'air_status_max' => 'يجب ألا يتجاوز حالة الهواء 255 حرفًا.',
    'radio_recorder_status_max' => 'يجب ألا تتجاوز حالة المسجل 255 حرفًا.',
    'speedometer_status_max' => 'يجب ألا تتجاوز حالة عداد السرعة 255 حرفًا.',
    'cover_equipment_max' => 'يجب ألا تتجاوز المعدات المغطاة 255 حرفًا.',
    'spare_wheel_status_max' => 'يجب ألا تتجاوز حالة العجلة الاحتياطية 255 حرفًا.',
    'key_status_max' => 'يجب ألا تتجاوز حالة المفتاح 255 حرفًا.',
    'technical_status_id' => 'حالة المركبة مطلوبة',

    'note_one_max' => 'يجب ألا يتجاوز الملاحظة الأولى 255 حرفًا.',
    'note_one_required' => 'حقل الملاحظات الأولى مطلوب.',

    'note_two_max' => 'يجب ألا يتجاوز الملاحظة الثانية 255 حرفًا.',
    'note_two_required' => 'حقل الملاحظات الثانية مطلوب.',

    // Add Blade
    'add_transponder' => 'إضافة إرسال مركبة',
    'select_transponder' => 'اختر مركبة',
    'transponder' => ' إرسال مركبة',
    'notes' => 'الملاحظات',
    'enter_note' => 'أدخل الملاحظات',


    // Edit Blade
    'edit_transponder' => 'تحرير مركبة مرسلة ',


    // Show Blade
    'show_transponder' => 'View Vehicle Details',
    'back_to_table' => 'Back to table',

];



