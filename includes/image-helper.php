<?php
class ImageHelper {
    private $upload_dir = '../assets/images/';
    private $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private $max_size = 5 * 1024 * 1024; // 5MB

    public function uploadImage($file, $folder = 'products') {
        $upload_path = $this->upload_dir . $folder . '/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        // Validate file
        $validation = $this->validateFile($file);
        if (!$validation['valid']) {
            return ['success' => false, 'message' => $validation['message']];
        }

        // Generate unique filename
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
        $full_path = $upload_path . $new_filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $full_path)) {
            // Optimize image
            $this->optimizeImage($full_path, $file_extension);
            
            $image_url = '/assets/images/' . $folder . '/' . $new_filename;
            return ['success' => true, 'image_url' => $image_url, 'filename' => $new_filename];
        } else {
            return ['success' => false, 'message' => 'Failed to save file'];
        }
    }

    private function validateFile($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['valid' => false, 'message' => 'Upload error'];
        }

        if ($file['size'] > $this->max_size) {
            return ['valid' => false, 'message' => 'File too large (max 5MB)'];
        }

        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $this->allowed_types)) {
            return ['valid' => false, 'message' => 'Invalid file type'];
        }

        // Check if it's actually an image
        $image_info = getimagesize($file['tmp_name']);
        if ($image_info === false) {
            return ['valid' => false, 'message' => 'Not a valid image file'];
        }

        return ['valid' => true];
    }

    private function optimizeImage($file_path, $extension) {
        // Basic image optimization
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                $image = imagecreatefromjpeg($file_path);
                if ($image) {
                    imagejpeg($image, $file_path, 85); // 85% quality
                    imagedestroy($image);
                }
                break;
            case 'png':
                $image = imagecreatefrompng($file_path);
                if ($image) {
                    imagepng($image, $file_path, 6); // Compression level 6
                    imagedestroy($image);
                }
                break;
        }
    }

    public function deleteImage($image_url) {
        if (empty($image_url)) return true;
        
        $file_path = $_SERVER['DOCUMENT_ROOT'] . $image_url;
        if (file_exists($file_path)) {
            return unlink($file_path);
        }
        return true;
    }

    public function resizeImage($source_path, $destination_path, $max_width = 800, $max_height = 600) {
        $image_info = getimagesize($source_path);
        if (!$image_info) return false;

        $original_width = $image_info[0];
        $original_height = $image_info[1];
        $image_type = $image_info[2];

        // Calculate new dimensions
        $ratio = min($max_width / $original_width, $max_height / $original_height);
        $new_width = intval($original_width * $ratio);
        $new_height = intval($original_height * $ratio);

        // Create image resource
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                $source_image = imagecreatefromjpeg($source_path);
                break;
            case IMAGETYPE_PNG:
                $source_image = imagecreatefrompng($source_path);
                break;
            case IMAGETYPE_GIF:
                $source_image = imagecreatefromgif($source_path);
                break;
            default:
                return false;
        }

        // Create new image
        $new_image = imagecreatetruecolor($new_width, $new_height);
        
        // Preserve transparency for PNG and GIF
        if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
            imagealphablending($new_image, false);
            imagesavealpha($new_image, true);
        }

        // Resize
        imagecopyresampled($new_image, $source_image, 0, 0, 0, 0, $new_width, $new_height, $original_width, $original_height);

        // Save resized image
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                imagejpeg($new_image, $destination_path, 85);
                break;
            case IMAGETYPE_PNG:
                imagepng($new_image, $destination_path, 6);
                break;
            case IMAGETYPE_GIF:
                imagegif($new_image, $destination_path);
                break;
        }

        // Clean up
        imagedestroy($source_image);
        imagedestroy($new_image);

        return true;
    }
}
?>
