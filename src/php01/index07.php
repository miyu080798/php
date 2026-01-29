<?php
//PHP_1-7_関数定義の種類
// function text($number1, $number2){
//     $value = $number1 + $number2;
//     return $value;
// }
// $total = text(2, 3);
// echo $total;

//PHP_1-7_問題1
function jadg($score1, $score2, $score3){
    $total = $score1 + $score2 + $score3;
    // return $total;
        // $total = judg(100, 100, 100)
    if ($total > 210){
        echo "合計点は" . $total . "点なので合格です" . "<br />";
    }
    else {
        echo "合計点は" . $total. "点なので不合格です" . "<br />";
    }
}
    echo (jadg(100, 100, 100));

//PHP_1-7_問題2
//回答
/*function keisan($a, $b, $c){
    $sankaku = $a * $b / 2;
    $shikaku = $a * $b;
    $daikei = ($a + $c) * $b / 2; 

    echo "三角形の面積は" . $sankaku . "<br />";
    echo "四角形の面積は" . $shikaku . "<br />";
    echo "台形の面積は" . $daikei . "<br />";
}

$atai = (keisan(4, 3, 2));*/

//解答
function getSquareArea($base, $height)
{
  return $base * $height;
}
function getTriangleArea($base, $height)
{
  return $base * $height / 2;
}
function getTrapezoidArea($upperBase, $lowerBase, $height)
{
  return ($upperBase + $lowerBase) * $height / 2;
}

echo getSquareArea(5, 5) . "\n";
echo getTriangleArea(7, 8) . "\n";
echo getTrapezoidArea(4, 5, 4);

