<?php

//GOTO:
// The goto statement in php is used to move from one part of the program to another using a label.

//Example:

// echo "Start <br>";

// goto skip; //skip : label(any name) name , goto : statement [.....................(return)]
// echo "this will skip";
// echo "this will skip";
// echo "this will skip";

// skip:
// echo "End <br>";


//Todo : check user pass of fail

// $marks = 30;

// if ($marks >= 30){
//     echo "pass";
// }else{
//     echo "fail";
// }


// $marks >= 40 ? "pass" : "fail" ; //expression : returns a value
// echo $marks >= 40 ? "pass" : "fail" ; //statement : produce an action but not returns value

if ($marks < 40 ){
    goto fail;
}

echo "You Passed";

fail:
echo "You failed";


?>