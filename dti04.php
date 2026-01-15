<?php
    //Array 
    //index Array
        //0     1       2       3       4
    $dataA = [10, 20, 30, 40, 50];
    $dataB = array (11, 22, 33, 44, 55);
    $dataC = array ("aa", "bb", "cc", "dd", "ee");
    
    echo $dataA[3] . "  ";
    echo $dataB[1] . "  ";
    echo $dataC[4] . "  ";

    //Associative Array
    $faculty = ["as" =>"Arts Sci", "en"=>"Engineer", "bu"=>"Bussiness"];
    $subject = array("th"=>"Thai", "en"=>"English", "jp"=>"Japan");

    echo "<br/>" . $faculty["as"];
    echo "<br/>" . $faculty["en"];
    echo "<br/>" . $subject["jp"];









?>