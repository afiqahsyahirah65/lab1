<?php
/*
Full Stack Web Development
Afiqah Syahirah binti Kamalzulaimi

Activity: My First PHP Script

*/

// This line prints a message to the browser
echo "Hello World!";

$nama = "Afiqah";
$umur = 19;
$berat = 50;
$isStudent = true;

$nama = "Afiqah";

// Defining constant
define("SITE_URL","https://pkt.mypolycc.edu.my");

// 1. Defining a Constant (Fixed value)
define("TAX_RATE", 0.06); // 6% Sales Tax

// 2. Declaring Variables (Can change)
$itemName = "Laptop";
$price = 2500;

// 3. Calculation
$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;


# You can also include HTML tags inside echo
echo "<h1>Welcome to PHP Programming</h1>";
echo "<br>";
echo "<h2>Selamat Datang</h2>";

echo "<hr>";

// Display output
echo $nama . "<br>";
echo $umur . "<br>";
echo $berat . "<br>";
echo $isStudent; 
echo "<br>";

echo "Nama $nama" . "<br>";
echo 'Nama $nama';
echo "<br>";

// Using constant
echo 'Thank you for visiting - ' . SITE_URL;
echo "<br>";

echo "<h2>Variable VS Constant</h2>"; 
// 4. Output
echo "Item: " . $itemName . "<br>";
echo "Base Price: RM " . $price . "<br>";
echo "Total with Tax: RM " . $totalPrice;
?>
