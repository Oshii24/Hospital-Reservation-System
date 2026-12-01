
<?php

return [

    // General
    'home' => 'الرئيسية',
    'dashboard' => 'لوحة التحكم',
    'profile' => 'الملف الشخصي',
    'logout' => 'تسجيل الخروج',
    'login' => 'تسجيل الدخول',
    'register' => 'إنشاء حساب',

    // Navigation
    'doctors' => 'الأطباء',
    'patients' => 'المرضى',
    'departments' => 'الأقسام',
    'appointments' => 'المواعيد',
    'my_appointments' => 'مواعيدي',

    // Buttons
    'save' => 'حفظ',
    'cancel' => 'إلغاء',
    'delete' => 'حذف',
    'edit' => 'تعديل',
    'search' => 'بحث',
    'submit' => 'إرسال',

    // Common labels
    'name' => 'الاسم',
    'email' => 'البريد الإلكتروني',
    'phone' => 'رقم الهاتف',
    'password' => 'كلمة المرور',
    'gender' => 'النوع',
    'date_of_birth' => 'تاريخ الميلاد',

    // Language
    'language' => 'اللغة',
    'english' => 'الإنجليزية',
    'arabic' => 'العربية',

    // Home page
    'welcome_title' => 'مرحباً بكم في مستشفى المدينة',
    'welcome_text' => 'احجز المواعيد، وتابع زياراتك، وأدر شؤون المستشفى — كل ذلك في مكان واحد.',
    'register_patient' => 'إنشاء حساب كمريض',
    'who_is_website_for' => 'لمن هذا الموقع؟',
    'patients_description' => 'أنشئ حساباً، واحجز موعداً مع الطبيب، واستعرض مواعيدك أو ألغِها.',
    'doctors_description' => 'استعرض المواعيد المحجوزة لديك، وأكّدها أو أكملها، واكتب الملاحظات.',
    'admins_description' => 'إدارة الأطباء والأقسام والمرضى وجميع مواعيد المستشفى.',
    'our_departments' => 'أقسامنا',
    'heart_care' => 'رعاية القلب والأوعية الدموية.',
    'general_care' => 'الفحوصات الطبية والأمراض الشائعة.',
    'bone_care' => 'العظام والمفاصل والعضلات.',
    'children_care' => 'الرعاية الطبية للأطفال.',
        // Login page
    'login_title' => 'تسجيل الدخول',
    'new_patient' => 'مريض جديد؟',
    'create_account' => 'إنشاء حساب',
        // Registration page
    'create_patient_account' => 'إنشاء حساب مريض',
    'full_name' => 'الاسم الكامل',
    'numbers_only' => 'أرقام فقط',
    'choose_option' => 'اختر...',
    'male' => 'ذكر',
    'female' => 'أنثى',
    'confirm_password' => 'تأكيد كلمة المرور',
    'already_have_account' => 'لديك حساب بالفعل؟',
    'log_in' => 'تسجيل الدخول',

    // Registration errors
    'fill_required' => 'يرجى ملء جميع الحقول المطلوبة.',
    'name_min' => 'يجب ألا يقل الاسم عن 3 أحرف.',
    'invalid_email' => 'البريد الإلكتروني غير صحيح.',
    'invalid_phone' => 'رقم الهاتف غير صحيح.',
    'valid_gender' => 'يرجى اختيار النوع الصحيح.',
    'invalid_dob' => 'تاريخ الميلاد غير صحيح.',
    'password_min' => 'يجب ألا تقل كلمة المرور عن 6 أحرف.',
    'passwords_mismatch' => 'كلمتا المرور غير متطابقتين.',
    'email_exists' => 'البريد الإلكتروني مستخدم بالفعل.',
    'registration_failed' => 'فشل إنشاء الحساب.',
    'account_created' => 'تم إنشاء الحساب بنجاح!',  
        // Patient dashboard
    'book_appointment' => 'حجز موعد',
    'no_appointments' => 'ليس لديك أي مواعيد حتى الآن.',
    'book_one_now' => 'احجز موعداً الآن',
    'date' => 'التاريخ',
    'time' => 'الوقت',
    'doctor' => 'الطبيب',
    'department' => 'القسم',
    'reason' => 'السبب',
    'status' => 'الحالة',
    'doctor_notes' => 'ملاحظات الطبيب',

    // Appointment statuses
    'pending' => 'قيد الانتظار',
    'confirmed' => 'تم التأكيد',
    'completed' => 'مكتمل',
    'cancelled' => 'ملغي',

    // Cancellation messages
    'appointment_cancelled' => 'تم إلغاء الموعد.',
    'appointment_cancel_failed' => 'تعذر إلغاء هذا الموعد.',
    'cancel_confirmation' => 'هل أنت متأكد أنك تريد إلغاء هذا الموعد؟',
    // Book appointment page
'book_appointment_title' => 'حجز موعد',
'choose_doctor' => 'اختر طبيباً...',
'no_department' => 'بدون قسم',
'choose_time' => 'اختر...',
'visit_reason' => 'سبب الزيارة',
'book' => 'احجز',

// Booking validation errors
'choose_doctor_error' => 'يرجى اختيار طبيب من القائمة.',
'valid_date_error' => 'يرجى اختيار تاريخ صحيح.',
'future_date_error' => 'يجب أن يكون التاريخ اليوم أو بعده.',
'choose_time_error' => 'يرجى اختيار وقت من القائمة.',
'reason_length_error' => 'يجب أن يكون سبب الزيارة بين 5 و255 حرفاً.',
'slot_booked_error' => 'هذا الطبيب لديه موعد محجوز في هذا الوقت. يرجى اختيار وقت آخر.',

// Booking success
'appointment_booked_success' => 'تم حجز الموعد! سيقوم الطبيب بتأكيده قريباً.',
// Doctor dashboard
'doctor_dashboard' => 'لوحة تحكم الطبيب',
'appointments_booked_with_me' => 'المواعيد المحجوزة لدي',
'born' => 'تاريخ الميلاد',
'notes_for_patient' => 'ملاحظات للمريض...',
'save' => 'حفظ',
// Admin dashboard
'admin_dashboard' => 'لوحة تحكم المسؤول',
'patients' => 'المرضى',
'doctors' => 'الأطباء',
'departments' => 'الأقسام',
'appointments' => 'المواعيد',
'all_appointments' => 'جميع المواعيد',
'patient' => 'المريض',
'delete' => 'حذف',
// Admin patients page
'search_name_email' => 'ابحث بالاسم أو البريد الإلكتروني',
'search' => 'بحث',
'clear' => 'مسح',
'name' => 'الاسم',
'phone' => 'رقم الهاتف',
'gender' => 'الجنس',
'date_of_birth' => 'تاريخ الميلاد',
'joined' => 'تاريخ التسجيل',
'action' => 'الإجراء',

// Patient management messages
'invalid_request' => 'طلب غير صالح. يرجى المحاولة مرة أخرى.',
'invalid_patient_id' => 'رقم المريض غير صالح.',
'patient_deleted' => 'تم حذف المريض بنجاح.',
'patient_not_found' => 'المريض غير موجود.',
'patient_delete_failed' => 'تعذر حذف المريض. يرجى المحاولة مرة أخرى.',
'delete_patient_confirmation' => 'هل تريد حذف هذا المريض؟ سيتم حذف مواعيده أيضاً.',
'no_patients_found' => 'لم يتم العثور على أي مرضى.',
// Admin doctors page
'add_doctor' => 'إضافة طبيب',
'full_name' => 'الاسم الكامل',
'choose' => 'اختر...',
'specialization' => 'التخصص',
'starting_password' => 'كلمة المرور الأولية',
'contact' => 'بيانات الاتصال',
'doctor_name_placeholder' => 'د. ...',
'specialization_placeholder' => 'مثال: طبيب قلب',
'no_doctors_found' => 'لم يتم العثور على أطباء.',

// Doctor management messages
'valid_doctor_information' => 'يرجى إدخال بيانات صحيحة في جميع الحقول.',
'email_already_registered' => 'هذا البريد الإلكتروني مسجل بالفعل.',
'valid_department_error' => 'يرجى اختيار قسم صحيح.',
'doctor_added_successfully' => 'تمت إضافة الطبيب بنجاح.',
'doctor_add_failed' => 'تعذرت إضافة الطبيب. يرجى المحاولة مرة أخرى.',
'doctor_deleted_successfully' => 'تم حذف الطبيب بنجاح.',
'doctor_not_found' => 'الطبيب غير موجود.',
'delete_doctor_confirmation' => 'هل أنت متأكد أنك تريد حذف هذا الطبيب؟',
// Admin departments page
'add_department' => 'إضافة قسم',
'add' => 'إضافة',
'edit' => 'تعديل',
'description' => 'الوصف',
'cardiology_description' => 'رعاية القلب والأوعية الدموية.',
'pediatrics_description' => 'الرعاية الطبية للأطفال.',
// Profile page
'my_profile' => 'ملفي الشخصي',
'profile_role' => 'الوظيفة',
'member_since' => 'عضو منذ',
'profile_email' => 'البريد الإلكتروني (لا يمكن تغييره)',
'new_password' => 'كلمة المرور الجديدة',
'leave_empty_password' => 'اتركه فارغاً للاحتفاظ بكلمة المرور القديمة',
'save_changes' => 'حفظ التغييرات',

// Profile validation messages
'profile_name_error' => 'يجب أن يتكون الاسم من 3 أحرف على الأقل.',
'profile_phone_error' => 'يجب أن يتكون رقم الهاتف من 8 إلى 15 رقماً.',
'profile_password_error' => 'يجب أن تتكون كلمة المرور الجديدة من 6 أحرف على الأقل.',
'profile_updated' => 'تم تحديث الملف الشخصي بنجاح!',
'profile_update_error' => 'حدث خطأ ما. يرجى المحاولة مرة أخرى.',

// User roles
'admin_role' => 'مدير',
'doctor_role' => 'طبيب',
'patient_role' => 'مريض',

// JavaScript bonus
'delete_appointment_confirmation' => 'هل أنت متأكد أنك تريد حذف هذا الموعد؟',
'passwords_match' => 'كلمتا المرور متطابقتان.',


// Doctor dashboard and departments (Member 4)
'no_doctor_profile' => 'لا يوجد ملف طبيب مرتبط بهذا الحساب. يرجى التواصل مع المسؤول.',
'invalid_appointment' => 'موعد غير صالح.',
'invalid_status' => 'حالة غير صالحة.',
'notes_too_long' => 'يجب ألا تزيد الملاحظات عن 1000 حرف.',
'appointment_updated' => 'تم تحديث الموعد.',
'edit_department' => 'تعديل القسم',
'no_departments' => 'لا توجد أقسام حتى الآن.',
'department_name_length' => 'يجب أن يكون الاسم بين 2 و 100 حرف.',
'department_description_length' => 'يجب ألا يزيد الوصف عن 500 حرف.',
'department_name_exists' => 'يوجد قسم بهذا الاسم بالفعل.',
'department_added' => 'تمت إضافة القسم.',
'department_updated' => 'تم تحديث القسم.',
'department_deleted' => 'تم حذف القسم.',
'delete_department_confirmation' => 'هل تريد حذف هذا القسم؟ سيبقى أطباؤه بدون قسم.',
];

?>
