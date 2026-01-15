<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>ผลการคำนวณ</h1>
    <hr>
    <?php
        if(empty($_GET["num1"]) == true || empty($_GET["num2"]) == true){
            echo "ตรวจสอบการป้อนจำนวนเงิน จำนวนคน";
        }else if(floatval($_GET["num1"]) == 0 || floatval($_GET["num2"]) == 0){
            echo "ตรวจสอบ จำนวนเงินหรือคน ห้ามเป็น 0";
        }else{
        $result = $_GET["num1"] / $_GET["num2"];
        echo "เงิน " . $_GET["num1"] . " บาท<br/>";
        echo "คน " . $_GET["num2"] . " คน<br/>";
        echo "หารกันคนละ " . $result . " บาท";
        }

    ?>


</body>
</html>