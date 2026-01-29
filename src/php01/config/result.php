<?php
// $order = htmlspecialchars($_POST["name","conpornent","number"], ENT_QUOTES);
// print "私の名前は、". $name <\n>,
//  "ご希望の商品は、" . $conpornent <\n>,
//  "注文数は、" . $number;

$my_name = htmlspecialchars($_POST['my_name'], ENT_QUOTES);
$choices = htmlspecialchars($_POST['choices'], ENT_QUOTES);
$number = htmlspecialchars($_POST['number'], ENT_QUOTES);

print "私の名前は、" . $my_name . "<br>";
print "ご希望の商品は、" . $choices . "<br>";
print "注文数は、" . $number;