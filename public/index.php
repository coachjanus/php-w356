<h1>Hello html</h1>

<?php
/**
 * 
 */
// <h1>Hello php</h1>

echo "<h1>Hello php</h1>";
print("<h1>Hello print</h1>");

$foo = "I'm foo";
$bar = "I'm bar";

$foobar = 'It\'s foobar';

echo $foo;

$a = 2;
$b = 2;

// echo '$a + $b';
$c = $a + $b;
echo $c;
// echo $a + $b;
// $s = '<br>$a + $b = ' + "$a + $b";
echo '<br>$a + $b = ', $c;
echo '<br>$a + $b = ', "$a + $b";

echo "<br>$a + $b = ", $a + $b;

$value=10;
echo "<br>";
echo gettype($value), $value ;
settype($value, 'double');
echo "<br>";
echo gettype($value), $value;

echo "<br>";
print_r($value);
var_dump($value);

$arr = [1,2,3,4,5,6];
var_dump($arr);
print_r($arr);

const PI = 3.14;
// PI = 555; error
echo PI;

define($NAME, "Learn PHP on DiscussDesk");
echo $NAME;
echo __DIR__;
echo __FILE__;
echo __LINE__;

function my_foo() 
{
    return "Hello function";
}

echo my_foo();

function my_bar($foo) 
{
    return "<h1>$foo</h1>";
}

echo my_bar("Hello FOO");

function add() {
    static $number = 0;
    $number++;
    return $number;
}
echo add();
echo add();
echo add();

echo dirname(__dir__)."/myinc.php";
include(dirname(__dir__)."/myinc.php");

// $greet = function($name) {
//     printf("Hello %s\r\n", $name);
// };
$greet('World');


// var_export($_SERVER);
?>