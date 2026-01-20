<?php
/**
 * Helper Functions untuk File Upload dan Image Handling
 * Created: 29 Desember 2025
 * Purpose: Sanitize filename untuk mencegah error PDF generation
 */

/**
 * Sanitize filename - remove special characters and spaces
 * 
 * @param string $filename Original filename
 * @return string Sanitized filename
 */
function sanitizeFilename($filename) {
    // Get file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);
    $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
    
    // Remove special characters and spaces, keep only alphanumeric, dash, underscore
    $nameWithoutExt = preg_replace('/[^A-Za-z0-9_-]/', '_', $nameWithoutExt);
    
    // Remove multiple underscores
    $nameWithoutExt = preg_replace('/_+/', '_', $nameWithoutExt);
    
    // Remove leading/trailing underscores
    $nameWithoutExt = trim($nameWithoutExt, '_');
    
    // Limit length to 50 characters
    $nameWithoutExt = substr($nameWithoutExt, 0, 50);
    
    // Return sanitized filename
    return $nameWithoutExt . '.' . $extension;
}

/**
 * Validate image untuk PDF generation
 * 
 * @param string $imagePath Path to image file
 * @return boolean True if valid, false otherwise
 */
function validateImageForPDF($imagePath) {
    // Check if file exists
    if (!file_exists($imagePath)) {
        error_log("Image not found: " . $imagePath);
        return false;
    }
    
    // Check if it's a valid image
    $imageInfo = @getimagesize($imagePath);
    if ($imageInfo === false) {
        error_log("Invalid image format: " . $imagePath);
        return false;
    }
    
    // Check file size (max 5MB)
    $fileSize = filesize($imagePath);
    if ($fileSize > 5 * 1024 * 1024) {
        error_log("Image too large: " . $imagePath . " (" . $fileSize . " bytes)");
        return false;
    }
    
    return true;
}

/**
 * Get safe image path for PDF generation
 * Returns no-image.jpg if original image not found or invalid
 * 
 * @param string $foto Filename from database
 * @param string $basePath Base path to media folder
 * @return string Safe image path
 */
function getSafeImagePath($foto, $basePath = "../Vendor/Media/Pegawai/") {
    // Default placeholder
    $placeholder = $basePath . "no-image.jpg";
    
    // If foto is empty, return placeholder
    if (empty($foto)) {
        return $placeholder;
    }
    
    // Construct full path
    $fullPath = $basePath . $foto;
    
    // Validate image
    if (validateImageForPDF($fullPath)) {
        // Encode spaces and special characters in URL
        return str_replace(' ', '%20', $fullPath);
    }
    
    // Return placeholder if validation fails
    return $placeholder;
}

/**
 * Generate unique filename untuk upload
 * Format: prefix_YYYYMMDD_randomstring.ext
 * 
 * @param string $originalFilename Original filename
 * @param string $prefix Prefix for filename (default: 'file')
 * @return string Unique sanitized filename
 */
function generateUniqueFilename($originalFilename, $prefix = 'file') {
    $extension = pathinfo($originalFilename, PATHINFO_EXTENSION);
    $date = date('Ymd');
    $random = substr(md5(uniqid(rand(), true)), 0, 6);
    
    // Sanitize prefix
    $prefix = preg_replace('/[^A-Za-z0-9]/', '', $prefix);
    
    return $prefix . '_' . $date . '_' . $random . '.' . $extension;
}
