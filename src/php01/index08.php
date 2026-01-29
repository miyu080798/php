<?php
/*$people = array(
  'person1' => 'Taro',
  'person2'  => 'Jiro',
  'person3'  => 'Saburo'
);

foreach ($people as $person => $name) {
  print $person . "は" . $name . "です" . '<br />';
}*/

$people = [
    [
    "name" => "Taro",
    "age" => "25歳",
    "gender" => "men"
    ],
    [
    "name" => "Jiro",
    "age" => "20歳",
    "gender" => "men",
    ],
    [
    "name" => "hanako",
    "age" => "16歳",
    "gender" => "women"
    ]
];
foreach ($people as $person) {
    echo $person["name"] . "(" . $person["age"] . $person["gender"] . ")" . "<br />";
}

//解答
/*$people = [
  ['Taro', 25, 'men'],
  ['Jiro', 20, 'men'],
  ['hanako', 16, 'women']
];

foreach ($people as $person) {
  echo $person[0] . '(' . $person[1] . '歳' . $person[2] . ')'. '<br />';
}*/

