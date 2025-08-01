<?php

$string = ["Hello","World","PHP","Programming"];

foreach($string as $str){

    //$lowerString = strtolower($str);
    $upperString = strtoupper($str);
    //var_dump($lowerString);
    //exit;

     $vowelCount = 0;

     //$vowels = ["a","e","i","o","u"];

     //$vowels = ["a","e","i","o","u","A","E","I","O","U"];

     $vowels = ["A","E","I","O","U"];

    for($i=0; $i < strlen($str); $i++){

        if(in_array($upperString[$i],$vowels)){
            $vowelCount++;
            
        }
    }

    

    $reversedString = strrev($str);
    //var_dump($reversedString);
    //exit;

    echo "Original String: ". $str .", ". "Vowel Count: ". $vowelCount .", ". "Reversed String: ". $reversedString ."\n";
}


