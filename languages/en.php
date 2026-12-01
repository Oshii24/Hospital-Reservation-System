
<?php

return [

    // General
    'home' => 'Home',
    'dashboard' => 'Dashboard',
    'profile' => 'Profile',
    'logout' => 'Logout',
    'login' => 'Login',
    'register' => 'Register',

    // Navigation
    'doctors' => 'Doctors',
    'patients' => 'Patients',
    'departments' => 'Departments',
    'appointments' => 'Appointments',
    'my_appointments' => 'My Appointments',

    // Buttons
    'save' => 'Save',
    'cancel' => 'Cancel',
    'delete' => 'Delete',
    'edit' => 'Edit',
    'search' => 'Search',
    'submit' => 'Submit',

    // Common labels
    'name' => 'Name',
    'email' => 'Email',
    'phone' => 'Phone',
    'password' => 'Password',
    'gender' => 'Gender',
    'date_of_birth' => 'Date of Birth',

    // Language
    'language' => 'Language',
    'english' => 'English',
    'arabic' => 'Arabic',

    // Home page
    'welcome_title' => 'Welcome to City Hospital',
    'welcome_text' => 'Book appointments, follow your visits, and manage the hospital — all in one place.',
    'register_patient' => 'Register as a Patient',
    'who_is_website_for' => 'Who is this website for?',
    'patients_description' => 'Create an account, book an appointment with a doctor, and see or cancel your appointments.',
    'doctors_description' => 'See the appointments booked with you, confirm or complete them, and write notes.',
    'admins_description' => 'Manage doctors, departments, patients, and every appointment in the hospital.',
    'our_departments' => 'Our Departments',
    'heart_care' => 'Heart and blood vessel care.',
    'general_care' => 'Check-ups and common illnesses.',
    'bone_care' => 'Bones, joints and muscles.',
    'children_care' => 'Medical care for children.',
        // Login page
    'login_title' => 'Login',
    'new_patient' => 'New patient?',
    'create_account' => 'Create an account',
        // Registration page
    'create_patient_account' => 'Create a Patient Account',
    'full_name' => 'Full name',
    'numbers_only' => 'Numbers only',
    'choose_option' => 'Choose...',
    'male' => 'Male',
    'female' => 'Female',
    'confirm_password' => 'Confirm password',
    'already_have_account' => 'Already have an account?',
    'log_in' => 'Log in',

    // Registration errors
    'fill_required' => 'Please fill all required fields.',
    'name_min' => 'Name must be at least 3 characters.',
    'invalid_email' => 'Invalid email.',
    'invalid_phone' => 'Invalid phone number.',
    'valid_gender' => 'Choose a valid gender.',
    'invalid_dob' => 'Invalid date of birth.',
    'password_min' => 'Password must be at least 6 characters.',
    'passwords_mismatch' => 'Passwords do not match.',
    'email_exists' => 'Email already exists.',
    'registration_failed' => 'Registration failed.',
    'account_created' => 'Account created successfully!',
        // Patient dashboard
    'book_appointment' => 'Book Appointment',
    'no_appointments' => 'You have no appointments yet.',
    'book_one_now' => 'Book one now',
    'date' => 'Date',
    'time' => 'Time',
    'doctor' => 'Doctor',
    'department' => 'Department',
    'reason' => 'Reason',
    'status' => 'Status',
    'doctor_notes' => 'Doctor notes',

    // Appointment statuses
    'pending' => 'Pending',
    'confirmed' => 'Confirmed',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',

    // Cancellation messages
    'appointment_cancelled' => 'Appointment cancelled.',
    'appointment_cancel_failed' => 'That appointment could not be cancelled.',
    'cancel_confirmation' => 'Are you sure you want to cancel this appointment?',
    // Book appointment page
'book_appointment_title' => 'Book an Appointment',
'choose_doctor' => 'Choose a doctor...',
'no_department' => 'No department',
'choose_time' => 'Choose...',
'visit_reason' => 'Reason for the visit',
'book' => 'Book',

// Booking validation errors
'choose_doctor_error' => 'Please choose a doctor from the list.',
'valid_date_error' => 'Please choose a valid date.',
'future_date_error' => 'The date must be today or later.',
'choose_time_error' => 'Please choose a time from the list.',
'reason_length_error' => 'The reason must be between 5 and 255 characters.',
'slot_booked_error' => 'This doctor is already booked at that time. Please pick another slot.',

// Booking success
'appointment_booked_success' => 'Appointment booked! The doctor will confirm it soon.',
// Doctor dashboard
'doctor_dashboard' => 'Doctor Dashboard',
'appointments_booked_with_me' => 'Appointments booked with me',
'born' => 'Born',
'notes_for_patient' => 'Notes for the patient...',
'save' => 'Save',
// Admin dashboard
'admin_dashboard' => 'Admin Dashboard',
'patients' => 'Patients',
'doctors' => 'Doctors',
'departments' => 'Departments',
'appointments' => 'Appointments',
'all_appointments' => 'All Appointments',
'patient' => 'Patient',
'delete' => 'Delete',
// Admin patients page
'search_name_email' => 'Search name or email',
'search' => 'Search',
'clear' => 'Clear',
'name' => 'Name',
'phone' => 'Phone',
'gender' => 'Gender',
'date_of_birth' => 'Date of birth',
'joined' => 'Joined',
'action' => 'Action',

// Patient management messages
'invalid_request' => 'Invalid request. Please try again.',
'invalid_patient_id' => 'Invalid patient ID.',
'patient_deleted' => 'Patient deleted successfully.',
'patient_not_found' => 'Patient not found.',
'patient_delete_failed' => 'Could not delete patient. Please try again.',
'delete_patient_confirmation' => 'Delete this patient? Their appointments will also be deleted.',
'no_patients_found' => 'No patients found.',
// Admin doctors page
'add_doctor' => 'Add a doctor',
'full_name' => 'Full name',
'choose' => 'Choose...',
'specialization' => 'Specialization',
'starting_password' => 'Starting password',
'contact' => 'Contact',
'doctor_name_placeholder' => 'Dr. ...',
'specialization_placeholder' => 'e.g. Cardiologist',
'no_doctors_found' => 'No doctors found.',

// Doctor management messages
'valid_doctor_information' => 'Please enter valid information in all fields.',
'email_already_registered' => 'This email is already registered.',
'valid_department_error' => 'Please select a valid department.',
'doctor_added_successfully' => 'Doctor added successfully.',
'doctor_add_failed' => 'Could not add doctor. Please try again.',
'doctor_deleted_successfully' => 'Doctor deleted successfully.',
'doctor_not_found' => 'Doctor not found.',
'delete_doctor_confirmation' => 'Are you sure you want to delete this doctor?',
// Admin departments page
'add_department' => 'Add a department',
'add' => 'Add',
'edit' => 'Edit',
'description' => 'Description',
'cardiology_description' => 'Heart and blood vessel care.',
'pediatrics_description' => 'Medical care for children.',
// Profile page
'my_profile' => 'My Profile',
'profile_role' => 'Role',
'member_since' => 'Member since',
'profile_email' => 'Email (cannot be changed)',
'new_password' => 'New password',
'leave_empty_password' => 'leave empty to keep the old one',
'save_changes' => 'Save changes',

// Profile validation messages
'profile_name_error' => 'Name must contain at least 3 characters.',
'profile_phone_error' => 'Phone must contain 8 to 15 digits.',
'profile_password_error' => 'New password must be at least 6 characters.',
'profile_updated' => 'Profile updated successfully!',
'profile_update_error' => 'Something went wrong. Please try again.',

// User roles
'admin_role' => 'Admin',
'doctor_role' => 'Doctor',
'patient_role' => 'Patient',

// JavaScript bonus
'delete_appointment_confirmation' => 'Are you sure you want to delete this appointment?',
'passwords_match' => 'Passwords match.',


// Doctor dashboard and departments (Member 4)
'no_doctor_profile' => 'No doctor profile is linked to this account. Please contact the admin.',
'invalid_appointment' => 'Invalid appointment.',
'invalid_status' => 'Invalid status.',
'notes_too_long' => 'Notes must be 1000 characters or less.',
'appointment_updated' => 'Appointment updated.',
'edit_department' => 'Edit department',
'no_departments' => 'No departments yet.',
'department_name_length' => 'Name must be between 2 and 100 characters.',
'department_description_length' => 'Description must be 500 characters or less.',
'department_name_exists' => 'A department with this name already exists.',
'department_added' => 'Department added.',
'department_updated' => 'Department updated.',
'department_deleted' => 'Department deleted.',
'delete_department_confirmation' => 'Delete this department? Its doctors will stay, without a department.',
];

?>
