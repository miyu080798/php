<?php

//PHP_1-6_for文
// for ($a = 2; $a < 6; $a + 2){
//     echo $a;
// }
// for ($i = 1; $i <= 5; $i++) {
//     echo $i * 2 . "<br />";
// }

//PHP_1-6_while文
// $count = 0;
// // while ($count < 20) {
// //     echo $count + 1 . "<br />";
// //     $count += 1;
// // }

// //PHP_1-6_while文2
// while ($count <= 100){
//     if ($count === 20){
//         break;
//     }
//     if ($count % 3 === 0 ){
//         $count++;
//         continue;
//     }
//     echo $count . "<br />";
//     $count++;
// }

//PHP_1-6_do…while文
// $num  = 0;
// do {
//     echo "num = " . $num . "<br />";
//     $num++;
// }
// while ($num < 3);

//PHP_1-6_応用問題
// for ($i = 1; $i <= 50; $i++) {
//     if ($i % 15 == 0) {
//         echo "FizzBuzz" . "<br />";
//     }
//     elseif ($i % 3 == 0) {
//         echo "Fizz" . "<br />";
//     }
//     elseif ($i % 5 == 0) {
//         echo "Buzz" . "<br />";
//     }
//     else {
//         echo "$i . "<br />";
//     }
// }

//PHP_1-6_二重ループ
// for ($i = 1; $i < 6; $i++) {
//     echo "●●●●●" . "<br />";
// }

//解答
for ($i = 1; $i < 6; $i++) {
    for ($j = 1; $j < 6; $j++) {
        echo "●";
    }
    echo "<br />";
}