<?php
/**
 * Validation Functions
 */

require_once 'functions.php';

function validate_lead_form($data) {
    $errors = [];
    
    $required = ['full_name', 'email'];
    foreach ($required as $field) {
        if (empty(trim($data[$field] ?? ''))) {
            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' wajib diisi.';
        }
    }
    
    if (!empty($data['email']) && !validate_email($data['email'])) {
        $errors['email'] = 'Format email tidak valid.';
    }
    
    if (!empty($data['phone']) && !validate_phone($data['phone'])) {
        $errors['phone'] = 'Format nomor telepon tidak valid. Gunakan format Indonesia.';
    }
    
    if (!empty($data['full_name']) && strlen($data['full_name']) < 2) {
        $errors['full_name'] = 'Nama lengkap minimal 2 karakter.';
    }
    
    return $errors;
}

function validate_admin_login($data) {
    $errors = [];
    
    if (empty(trim($data['username'] ?? ''))) {
        $errors['username'] = 'Username wajib diisi.';
    }
    
    if (empty(trim($data['password'] ?? ''))) {
        $errors['password'] = 'Password wajib diisi.';
    }
    
    return $errors;
}

function email_exists($email, $pdo, $exclude_id = null) {
    try {
        $sql = "SELECT id FROM leads WHERE email = ?";
        $params = [$email];
        
        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log("Email exists check error: " . $e->getMessage());
        return false;
    }
}

function validate_file_upload($file, $allowed_types = null, $max_size = null) {
    if ($allowed_types === null) {
        $allowed_types = ALLOWED_FILE_TYPES;
    }
    
    if ($max_size === null) {
        $max_size = MAX_FILE_SIZE;
    }
    
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Terjadi kesalahan saat upload file.';
        return $errors;
    }
    
    if ($file['size'] > $max_size) {
        $errors[] = 'Ukuran file terlalu besar. Maksimal ' . ($max_size / 1024 / 1024) . 'MB.';
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_extension, $allowed_types)) {
        $errors[] = 'Tipe file tidak diizinkan. Gunakan: ' . implode(', ', $allowed_types);
    }
    
    return $errors;
}
?>