<?php
// Enhanced version for single file subtitle translator
include_once 'vendor/mantas-done/subtitles/src/Subtitles.php';
use \Done\Subtitles\Subtitles;

// Validate input data
if (!isset($_POST['data']) || !isset($_POST['file']) || !isset($_POST['folder'])) {
    echo '';
    exit;
}

$data = $_POST['data'];
$file_name_act = $_POST['file'];
$folder = 'uploads/' . $_POST['folder'];

// Validate and decode JSON data
$decodedData = json_decode($data, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo '';
    exit;
}

// Validate that we have subtitle data
if (empty($decodedData) || !is_array($decodedData)) {
    echo '';
    exit;
}

$ext = pathinfo($file_name_act, PATHINFO_EXTENSION);
$explodedFileName = explode('/', $file_name_act);

// Create folder if it doesn't exist
if (!file_exists($folder)) {
    if (!mkdir($folder, 0777, true)) {
        echo '';
        exit;
    }
}

$file_name = $folder . '/' . $file_name_act;

// Initialize subtitles object
$subtitles = new Subtitles();

// Process subtitle entries
$validEntries = 0;
$processedEntries = 0;

foreach ($decodedData as $index => $obj) {
    // Validate required fields
    if (!isset($obj['start']) || !isset($obj['end']) || !isset($obj['text'])) {
        continue;
    }

    $text = trim($obj['text']);
    if (empty($text)) {
        continue;
    }

    $validEntries++;

    // Parse time format
    try {
        $start = explode(':', $obj['start']);
        if (count($start) !== 3) {
            continue;
        }

        $startSeconds = explode(",", $start[2]);
        if (count($startSeconds) !== 2) {
            continue;
        }

        $startTime = ($start[0] * 3600) + ($start[1] * 60) + $startSeconds[0] + ($startSeconds[1] / 1000);

        $end = explode(':', $obj['end']);
        if (count($end) !== 3) {
            continue;
        }

        $endSeconds = explode(",", $end[2]);
        if (count($endSeconds) !== 2) {
            continue;
        }

        $endTime = ($end[0] * 3600) + ($end[1] * 60) + $endSeconds[0] + ($endSeconds[1] / 1000);

        // Validate time logic
        if ($startTime >= $endTime) {
            $endTime = $startTime + 1;
        }

        // Add subtitle entry
        $subtitles->add($startTime, $endTime, $text);
        $processedEntries++;

    } catch (Exception $e) {
        continue;
    }
}

// Proceed if we have valid entries
if ($processedEntries === 0) {
    echo '';
    exit;
}

// Save the subtitle file
try {
    $subtitles->save($file_name);
    
    // Verify file was created
    if (!file_exists($file_name)) {
        echo '';
        exit;
    }
    
    // Return the file path
    echo $file_name;
    
} catch (Exception $e) {
    echo '';
    exit;
}
?>