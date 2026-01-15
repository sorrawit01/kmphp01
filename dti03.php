<?php

    function showHello(){
        echo "<h1 style =\"color: #0000ff\">Hello World <h1/>";

    }

    showHello();
    showHello();

    function showHi($fname, $lname){
        echo "ยินดีต้อนรับ" . $fname . " " . $lname;
        echo "<br/>";
    }

    showHi("สมบัติ", "ใจดี");
    showHi("สมชาย", "ใจดี");

    function sendBye(){
        echo "Wow wow wow";
        return "Bye bye . . .";
    }

    echo sendBye();
    $data = sendBye();
    echo "<br/>" . $data . "DTI-SAU";

    function sumNumber($num1, $num2){
        $sum = $num1 + $num2;
        return $sum;
    }
    //Arrow Function (เขียนในรูปแบบที่เรียก Expression Function)
    //Arrow Funtion ของ PHP จะเป็น auto return
    echo "<br/><br/>100 + 200 =" . sumNumber(100,200);

    $woo = fn() => "<br/> woo woo woo";
    echo $woo();

    $hi = fn($nickname) => "<br/>สวัสดี " . $nickname;

    echo $hi("bat");
?>