<?php
echo 'PKMC BCA';
echo '<br/>';
echo "Kathmandu,Nepal";
$a = 'Test';
echo <<< "MY"
    Hello PKKMC <br/>
    <h1>
    $a
    BCA ,Nepal</h1>
MY;
echo <<< 'MY'
    Hello PKKMC <br/>
    <h1>
    $a
    BCA ,Nepal</h1>
MY;

function printType($var){
    echo gettype($var);
    echo '<br/>';
}
$age = 25;
printType($age);
$age = 025;
printType($age);
$weight = 56.2;
printType($weight);
$married = false;
printType($married);
$students = ['Bina','Binita'];
printType($students);
class Student{

}

$ranjana = new Student();
printType($ranjana);

$salary = NULL;
printType($salary);
$fp = fopen('hello.php','r');
echo printType($fp);

//define and use of constant value
define('PI',3.147);
// const PI = 3.147;
// PI = 65.5;// error while changing value
echo PI * 3*3;
?>