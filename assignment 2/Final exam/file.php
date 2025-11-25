<?php
$myFile = "ashish.txt";
$fb = fopen($myFile, "w"); // Open file for writing

if ($fb == false) {
    echo "Error opening file";
    exit();
} else {
    fwrite($fb, "have a nice day"); // Write to file
    fclose($fb); // Close the file
}
?>
