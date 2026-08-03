<?php

// Name of the archive to be created
$zipFileName = 'backup_' . date('Y-m-d_H-i-s') . '.zip';

// Initialize the ZipArchive class
$zip = new ZipArchive();

if ($zip->open($zipFileName, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    
    // Get the absolute path of the current directory
    $rootPath = realpath('./');

    // Create a recursive iterator to find all files and folders
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($rootPath),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        // Skip directories (they are added automatically when files inside them are added)
        if (!$file->isDir()) {
            // Get real and relative path for current file
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($rootPath) + 1);

            // Important: Don't add the zip file itself to the archive!
            if ($file->getFilename() !== $zipFileName) {
                $zip->addFile($filePath, $relativePath);
            }
        }
    }

    // Close and create the archive
    $zip->close();
    echo "Successfully created: " . $zipFileName;
} else {
    echo "Failed to create the zip file.";
}

?>
