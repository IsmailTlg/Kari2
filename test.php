<?php
function paire($a){
    if($a%2 == 0){
        echo " paire ;";
    }
    else{
        echo " pas paire ";
    }
}
$name = "Ahmed";
$num1 = 4;
$num6 = 3;
echo "hello" . " " . $name . " Result : " . $num1 + $num6;
echo var_dump($name) . " " . var_dump($num1 + 10);
$cars = ['bmw', 'mercedis', 'renault', 'citron', 'Ferrari', 'Buggati', 'Porche', 'Golf'];
$person = [
    "name" => "ahmed",
    "age" => "23",
    "nationality" => "moroccan"
];
var_dump($cars);
foreach ($cars as $i => $a) {
    // $i++;
    echo $i . "). ". $a . ", ";
    paire($i); 
}
var_dump(array_keys($cars));
echo false;
echo '<h1>This is a first title</h1>';
echo '<h2>This is a second title</h2>';
?>
<html>
    <h1>TEST</h1>
</html>