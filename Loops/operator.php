<?php
// Define variables
$a = 20;
$b = 10;

// Arithmetic Operators
echo "Arithmetic Operators:\n";
echo "Addition: " . ($a + $b) . "\n";       // Output: 30
echo "Subtraction: " . ($a - $b) . "\n";    // Output: 10
echo "Multiplication: " . ($a * $b) . "\n"; // Output: 200
echo "Division: " . ($a / $b) . "\n";       // Output: 2
echo "Modulus: " . ($a % $b) . "\n";        // Output: 0

// Assignment Operators
echo "\nAssignment Operators:\n";
$a += $b; // Equivalent to $a = $a + $b
echo "a after addition assignment (a += b): " . $a . "\n"; // Output: 30
$a -= $b; // Equivalent to $a = $a - $b
echo "a after subtraction assignment (a -= b): " . $a . "\n"; // Output: 20

// Comparison Operators
echo "\nComparison Operators:\n";
echo "a == b: " . ($a == $b ? 'true' : 'false') . "\n";    // Output: false
echo "a > b: " . ($a > $b ? 'true' : 'false') . "\n";      // Output: true
echo "a != b: " . ($a != $b ? 'true' : 'false') . "\n";    // Output: true

// Logical Operators
echo "\nLogical Operators:\n";
$bool1 = true;
$bool2 = false;
echo "bool1 AND bool2: " . ($bool1 && $bool2 ? 'true' : 'false') . "\n"; // Output: false
echo "bool1 OR bool2: " . ($bool1 || $bool2 ? 'true' : 'false') . "\n";  // Output: true

// Increment/Decrement Operators
echo "\nIncrement/Decrement Operators:\n";
$a = 10;
echo "Pre-increment (++a): " . (++$a) . "\n"; // Output: 11
echo "Post-increment (a++): " . ($a++) . "\n"; // Output: 11 (then a becomes 12)
echo "Current value of a: " . $a . "\n";       // Output: 12

// String Operators
echo "\nString Operators:\n";
$str1 = "Hello";
$str2 = " World!";
echo "Concatenation (str1 . str2): " . $str1 . $str2 . "\n"; // Output: Hello World!
$str1 .= " PHP";
echo "Concatenation assignment (str1 .= ' PHP'): " . $str1 . "\n"; // Output: Hello PHP

// Ternary Operator
echo "\nTernary Operator:\n";
$result = ($a > $b) ? "a is greater than b" : "b is greater than or equal to a";
echo $result . "\n"; // Output: a is greater than b
