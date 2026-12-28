<?php
$person1 =[
  "name"=> "一郎",
  "age"=>25,
  "hobby"=>"サッカー",
];

$person2 = [
  "name" => "二郎",
  "age" => 30,
  "hobby" => "読書"];
  
  $people = Array_merge([$person1],[$person2]);
  $age=Array_column($people,"age");
  
  Array_multisort($age,SORT_ASC,$people);
  foreach ($people as $person) {
    echo "名前：" . $person["name"];
    echo "（" . $person["age"] . "歳）";
    echo "- 趣味：" . $person["hobby"];
    echo "<br>";
  }
  $average = array_sum($age)/count($age);
    echo "平均年齢：" . $average . "歳";