<?php
date_default_timezone_set("Asia/Tokyo");

$d = date("Y-m-d H:i:s");
printf("現在、%s<br>", $d);

$todate = date("Y年m月d日");
echo "今日は" . $todate . "です。<br>";
echo "明日は" . date("Y年m月d日", strtotime("+1 day")) . "です。<br>";
echo "昨日は" . date("Y年m月d日", strtotime("-1 day")) . "です。<br>";
echo "一週間後は" . date("Y年m月d日", strtotime("+1 week")) . "です。<br>";

$today = new DateTimeImmutable("today");
$later = $today->modify("+3 months");
$interval = $today->diff($later);

echo "3ヶ月後は" . $later->format("Y年m月d日") . "です。<br>";
echo "3ヶ月後の日付まで" . $interval->days . "日です。";