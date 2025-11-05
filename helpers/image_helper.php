<?php
function get_product_image_url(?string $image_url = null): string {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    $BASE = $_SESSION['BASE_URL'] ?? '';
    
    // If no image provided, return placeholder
    if (empty($image_url)) {
        return $BASE . '/public/uploads/products/no-image.png';
    }

    // If it's already a full URL, return as is
    if (preg_match('~^https?://~i', $image_url)) {
        return $image_url;
    }

    // Strip any leading slashes
    $image_url = ltrim($image_url, '/');
    
    // If image is just a filename, assume it's in products folder
    if (!str_contains($image_url, '/')) {
        $image_url = 'public/uploads/products/' . $image_url;
    }

    // If image doesn't have an extension, try to find one
    if (!preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $image_url)) {
        $possible_extensions = ['.jpg', '.png', '.webp'];
        $found = false;
        foreach ($possible_extensions as $ext) {
            if (file_exists($_SERVER['DOCUMENT_ROOT'] . $BASE . '/' . $image_url . $ext)) {
                $image_url .= $ext;
                $found = true;
                break;
            }
        }
        if (!$found) {
            return $BASE . '/public/uploads/products/no-image.png';
        }
    }

    return $BASE . '/' . $image_url;
}