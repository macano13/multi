<?php
// Enhanced version for single file subtitle translator download
$folder = $_POST['folder'] ?? '';
$data = $_POST['data'] ?? '';

// Validate input
if (empty($data) || empty($folder)) {
    header('HTTP/1.1 400 Bad Request');
    echo 'Missing required parameters';
    exit;
}

$decodedData = json_decode($data, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    header('HTTP/1.1 400 Bad Request');
    echo 'Invalid data format';
    exit;
}

$files = array();
$validFiles = array();

// Enhanced file validation
foreach ($decodedData as $item) {
    $filePath = '';
    
    // Handle different data formats
    if (is_string($item)) {
        // Simple file path
        $filePath = trim($item);
    } elseif (is_array($item)) {
        // New format with metadata
        if (isset($item['file'])) {
            $filePath = trim($item['file']);
        } elseif (isset($item['file_path'])) {
            $filePath = trim($item['file_path']);
        }
    }
    
    // Skip empty paths
    if (empty($filePath)) {
        continue;
    }
    
    // Verify file exists and has content
    if (file_exists($filePath) && filesize($filePath) > 0) {
        // Additional verification: check if file has actual subtitle content
        $fileContent = file_get_contents($filePath);
        if (!empty($fileContent) && strlen(trim($fileContent)) > 10) {
            // Count subtitle entries to verify it's a valid subtitle file
            $subtitleCount = substr_count($fileContent, '-->');
            
            if ($subtitleCount > 0) {
                $validFiles[] = $filePath;
                $files[] = $filePath;
            }
        }
    }
}

// Check if we have any valid files to download
if (empty($validFiles)) {
    header('HTTP/1.1 404 Not Found');
    echo 'No valid translated files found for download. Please ensure all translations are complete.';
    exit;
}

// Generate ZIP filename with timestamp
$zipname = 'translated_subtitles_' . date('Y-m-d_H-i-s') . '.zip';

// Create ZIP archive
$zip = new ZipArchive;
$zipResult = $zip->open($zipname, ZipArchive::CREATE | ZipArchive::OVERWRITE);

if ($zipResult !== TRUE) {
    header('HTTP/1.1 500 Internal Server Error');
    echo 'Could not create ZIP file. Error code: ' . $zipResult;
    exit;
}

$addedFiles = 0;
// Add files to ZIP with verification
foreach ($validFiles as $file) {
    $basename = basename($file);
    
    // Ensure unique filenames in ZIP
    $counter = 1;
    $originalBasename = $basename;
    while ($zip->locateName($basename) !== false) {
        $pathInfo = pathinfo($originalBasename);
        $basename = $pathInfo['filename'] . '_' . $counter . '.' . $pathInfo['extension'];
        $counter++;
    }
    
    if ($zip->addFile($file, $basename)) {
        $addedFiles++;
    }
}

// Verify that files were added to ZIP
if ($addedFiles == 0) {
    $zip->close();
    if (file_exists($zipname)) {
        unlink($zipname);
    }
    header('HTTP/1.1 500 Internal Server Error');
    echo 'Failed to add files to ZIP archive';
    exit;
}

$zip->close();

// Verify ZIP file was created successfully
if (!file_exists($zipname) || filesize($zipname) == 0) {
    header('HTTP/1.1 500 Internal Server Error');
    echo 'ZIP file creation failed';
    exit;
}

// Send ZIP file to browser
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename=' . $zipname);
header('Content-Length: ' . filesize($zipname));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Use output buffering to prevent any additional output
ob_clean();
flush();
readfile($zipname);

// Cleanup - run in background to not delay download
register_shutdown_function(function() use ($folder, $zipname, $validFiles) {
    // Cleanup folder
    $folderPath = 'uploads/' . $folder;
    if (file_exists($folderPath)) {
        // More secure cleanup
        $realFolderPath = realpath($folderPath);
        if ($realFolderPath && strpos($realFolderPath, realpath('uploads/')) === 0) {
            system("rm -rf " . escapeshellarg($realFolderPath));
        }
    }

    // Cleanup ZIP file
    if (file_exists($zipname)) {
        unlink($zipname);
    }

    // Cleanup individual files that were zipped
    foreach ($validFiles as $file) {
        if (file_exists($file)) {
            unlink($file);
        }
    }
});

exit;
?>