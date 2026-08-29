<?php

//VARIABLE SCOPE

// local vars

function myFunc() {
    $price = 10;
    echo $price;    
}


function myFuncTwo($age){
    echo $age;
}

     myFuncTwo(25); // the value inside parenthesis will represent the values of the function locally
// "$age = 25" ^^


// global vars

$name = 'mario';

function sayHello(){
    global $name; // 'global' allows function to acces variables value outside of its function,
    //       ^^ its value is outside of the function

    // $name = 'yoshi'; <-- doing this will overwrite the $name values even the outside ones
    echo "hello $name";
}

sayHello(); //<--- Now it will dispplay Hello Mario



?>