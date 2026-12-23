<?php
$age = (6 * 4) - 8 + (4 / 1);

echo "My name is Patcharapon Wechjaroen ID: 6830202558 Major: Science Year: 2 I am $age years old. <br>";

if ($age < 20){
        echo "คุณยังไม่บรรลุนิติภาวะ<br>";
}
else if ($age > 20){
        echo "คุณบรรลุนิติภาวะแล้ว<br>";
}
else if($age == 20){
        echo "คุณบรรลุนิติภาวะแล้ว<br>";
}
else if($age >= 20){
        echo "สามารถไปเที่ยวคนเดียวได้แล้ว<br>";
}
else if($age <= 20){
        echo "ไม่สามารถไปเที่ยวคนเดียวได้<br>";
}
else{
        echo "คุณยังไม่ได้ใส่อายุของคุณ<br>";
}
switch ($age) {
    case 20:
        echo "ฉันเกิดปี 2549<br>";
        break;
    case 21:
        echo "ฉันเกิดปี 2550<br>";
        break;
    case 22:
        echo "ฉันเกิดปี 2551<br>";
        break;
    default:
        echo "คุณยังไม่ได้ใส่อายุของคุณ<br>";
}
?>