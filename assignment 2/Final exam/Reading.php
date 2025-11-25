<?php
$filename = "ashish.txt";

// Attempt to open the file
$file = fopen($filename, "r");
if ($file === false) {
    echo "Error opening file";
    exit();
}

// Get the file size using the correct function
$fileSize = filesize($filename);

// Read the file contents
$filetext = fread($file, $fileSize);

// Close the file properly
fclose($file);

// Output the file size
echo "File size: " . $fileSize . " bytes<br>";

// Output the file contents
echo "File contents: " . nl2br($filetext);
?>
