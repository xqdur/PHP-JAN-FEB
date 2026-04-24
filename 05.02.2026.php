<?php
    // 1.8
    // 1
$num = range(1, 10);
print_r($num);

    // 2
$num = range(2, 100, 2);
print_r($num);
    // 3
$num = [1.456, 2.125, 3.32, 4.1, 5.34];
$result = [];

foreach($num as $value,) {
    $result[] = round($value, 1)
}
    // 1.9
    // 1
$links = [
    "http://google.com",
    "https://yandex.ru",
    "httpss://my-site.local",
    "ftp://files.com"
];

$res = [];
foreach ($links as $value){
    if (str_starts_with($value, "http://")) {
        $res[] = $value;
    }
}
print_r($res)

    // 2

$files = [
    'jf.html',
    'fjcm.php',
    'jmvm.js',
    'nvx.html'
];

$res=[];
foreach ($files as $value){
    if (str_ends_with($value, ".html")){
        $res[] = $value;
    }
}

print_r($res);

    // 3
$num = [4, 53, 6, 311, 3, 2, 5, 123];
$res = [];

foreach ($num as $value) {
    $res[] = $value * 1.1;
}

print_r($res);


    // 1.10
    // 1

$num = [];

for ($i = 0; $i < 5; $i++) {
    $num[] = rand(1, 100);
}

print_r($num);
    // 2
$num = 12345;
$d = strrev((string)$num);
echo $d;

    // 3

$arr = [1, 2, 3, 4, 5, 6];

$mod = array_chunk($arr, 2);

foreach ($mod as $value) {
    print_r($value);
}

    // 4
$arr1 = [1, 2, 3];
$arr2 = [4, 5, 6];

$result = array_merge($arr1, $arr2);

print_r($result);
?>