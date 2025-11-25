<?php
// Function to calculate grade based on marks
function findGrade($marks) {
    switch (true) {
        case ($marks >= 90):
            $grade = 'A';
            break;
        case ($marks >= 80):
            $grade = 'B';
            break;
        case ($marks >= 70):
            $grade = 'C';
            break;
        case ($marks >= 60):
            $grade = 'D';
            break;
        case ($marks >= 50):
            $grade = 'E';
            break;
        default:
            $grade = 'F';
            break;
    }
    return $grade;
}

// Example usage
$marks = 85;
echo "The grade for marks $marks is: " . findGrade($marks);

