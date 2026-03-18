<?php
/**
 * Plugin Name: WPForms PDF Rename - KidneyX Pattern
 * Description: Renames PDF files upon upload in WPForms to follow [TeamName]_[Abbrev]_KidneyXEmpower_Submission.pdf pattern
 * Version: 1.0
 * Author: Wembassy
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Rename PDF files uploaded via WPForms to KidneyX pattern
 * Pattern: [TeamName]_[Abbrev]_KidneyXEmpower_Submission.pdf
 * 
 * @param array $file The uploaded file data
 * @param array $field The field properties
 * @param array $form_data The form data
 * @return array Modified file data
 */
add_filter('wpforms_process_upload', 'wembassy_kidneyx_pdf_rename', 10, 3);

function wembassy_kidneyx_pdf_rename($file, $field, $form_data) {
    // Check if it's a PDF file
    $file_info = wp_check_filetype($file['name']);
    
    if ($file_info['ext'] !== 'pdf') {
        return $file;
    }
    
    // Get the upload directory
    $upload_dir = wp_upload_dir();
    $upload_path = $upload_dir['path'];
    
    // Get form data for dynamic naming
    $form_fields = $form_data['fields'] ?? [];
    
    // Extract TeamName and Abbrev from form fields
    // Adjust field IDs based on your WPForms field IDs
    $team_name = '';
    $abbrev = '';
    
    foreach ($form_fields as $form_field) {
        // Look for team name field (adjust field type/ID as needed)
        if ($form_field['type'] === 'text' && strpos(strtolower($form_field['label']), 'team') !== false) {
            $team_name = sanitize_file_name($form_field['value'] ?? '');
        }
        // Look for abbreviation field
        if ($form_field['type'] === 'text' && strpos(strtolower($form_field['label']), 'abbrev') !== false) {
            $abbrev = sanitize_file_name($form_field['value'] ?? '');
        }
    }
    
    // Alternative: Use specific field IDs if known
    // $team_name = sanitize_file_name($form_fields['1']['value'] ?? ''); // Replace 1 with actual field ID
    // $abbrev = sanitize_file_name($form_fields['2']['value'] ?? '');    // Replace 2 with actual field ID
    
    // Build filename following pattern: [TeamName]_[Abbrev]_KidneyXEmpower_Submission.pdf
    if (!empty($team_name) && !empty($abbrev)) {
        $new_filename = $team_name . '_' . $abbrev . '_KidneyXEmpower_Submission.pdf';
    } elseif (!empty($team_name)) {
        // Fallback if only team name is available
        $new_filename = $team_name . '_KidneyXEmpower_Submission.pdf';
    } else {
        // Ultimate fallback: use original name with pattern
        $original_name = pathinfo($file['name'], PATHINFO_FILENAME);
        $sanitized_name = sanitize_file_name($original_name);
        $new_filename = $sanitized_name . '_KidneyXEmpower_Submission.pdf';
    }
    
    // Ensure filename is unique by appending number if file exists
    $counter = 1;
    $base_filename = pathinfo($new_filename, PATHINFO_FILENAME);
    $extension = 'pdf';
    $final_filename = $new_filename;
    
    while (file_exists($upload_path . '/' . $final_filename)) {
        $final_filename = $base_filename . '_' . $counter . '.' . $extension;
        $counter++;
    }
    
    // Build full paths
    $old_file_path = $file['tmp_name'];
    $new_file_path = $upload_path . '/' . $final_filename;
    
    // Rename the file
    if (rename($old_file_path, $new_file_path)) {
        $file['tmp_name'] = $new_file_path;
        $file['name'] = $final_filename;
    }
    
    return $file;
}

/**
 * Alternative: Hardcoded values for TeamName and Abbrev
 * Use this if the values are fixed and don't come from form fields
 */
add_filter('wpforms_process_upload', 'wembassy_kidneyx_pdf_rename_hardcoded', 20, 3);

function wembassy_kidneyx_pdf_rename_hardcoded($file, $field, $form_data) {
    // Skip if already renamed by previous filter
    if (strpos($file['name'], 'KidneyXEmpower_Submission') !== false) {
        return $file;
    }
    
    // Check if it's a PDF file
    $file_info = wp_check_filetype($file['name']);
    if ($file_info['ext'] !== 'pdf') {
        return $file;
    }
    
    // CONFIGURE THESE VALUES
    $team_name = 'YourTeamName';  // Replace with actual team name
    $abbrev = 'YTN';               // Replace with actual abbreviation
    
    // Get the upload directory
    $upload_dir = wp_upload_dir();
    $upload_path = $upload_dir['path'];
    
    // Build filename: [TeamName]_[Abbrev]_KidneyXEmpower_Submission.pdf
    $new_filename = $team_name . '_' . $abbrev . '_KidneyXEmpower_Submission.pdf';
    
    // Ensure filename is unique
    $counter = 1;
    $base_filename = pathinfo($new_filename, PATHINFO_FILENAME);
    $final_filename = $new_filename;
    
    while (file_exists($upload_path . '/' . $final_filename)) {
        $final_filename = $base_filename . '_' . $counter . '.pdf';
        $counter++;
    }
    
    // Rename the file
    $old_file_path = $file['tmp_name'];
    $new_file_path = $upload_path . '/' . $final_filename;
    
    if (rename($old_file_path, $new_file_path)) {
        $file['tmp_name'] = $new_file_path;
        $file['name'] = $final_filename;
    }
    
    return $file;
}

/**
 * Version with form field mapping
 * Map specific field IDs to TeamName and Abbrev
 */
add_filter('wpforms_process_upload', 'wembassy_kidneyx_pdf_rename_mapped', 30, 3);

function wembassy_kidneyx_pdf_rename_mapped($file, $field, $form_data) {
    // Skip if already renamed
    if (strpos($file['name'], 'KidneyXEmpower_Submission') !== false) {
        return $file;
    }
    
    // Check if it's a PDF file
    $file_info = wp_check_filetype($file['name']);
    if ($file_info['ext'] !== 'pdf') {
        return $file;
    }
    
    // CONFIGURE FIELD IDs HERE
    // Replace with actual WPForms field IDs from your form
    $team_name_field_id = '1';  // Replace with Team Name field ID
    $abbrev_field_id = '2';     // Replace with Abbreviation field ID
    
    $form_fields = $form_data['fields'] ?? [];
    
    $team_name = '';
    $abbrev = '';
    
    // Get values by field ID
    if (isset($form_fields[$team_name_field_id])) {
        $team_name = sanitize_file_name($form_fields[$team_name_field_id]['value'] ?? '');
    }
    
    if (isset($form_fields[$abbrev_field_id])) {
        $abbrev = sanitize_file_name($form_fields[$abbrev_field_id]['value'] ?? '');
    }
    
    // Only rename if we have both values
    if (empty($team_name) || empty($abbrev)) {
        return $file;
    }
    
    // Get the upload directory
    $upload_dir = wp_upload_dir();
    $upload_path = $upload_dir['path'];
    
    // Build filename: [TeamName]_[Abbrev]_KidneyXEmpower_Submission.pdf
    $new_filename = $team_name . '_' . $abbrev . '_KidneyXEmpower_Submission.pdf';
    
    // Ensure filename is unique
    $counter = 1;
    $base_filename = pathinfo($new_filename, PATHINFO_FILENAME);
    $final_filename = $new_filename;
    
    while (file_exists($upload_path . '/' . $final_filename)) {
        $final_filename = $base_filename . '_' . $counter . '.pdf';
        $counter++;
    }
    
    // Rename the file
    $old_file_path = $file['tmp_name'];
    $new_file_path = $upload_path . '/' . $final_filename;
    
    if (rename($old_file_path, $new_file_path)) {
        $file['tmp_name'] = $new_file_path;
        $file['name'] = $final_filename;
    }
    
    return $file;
}
