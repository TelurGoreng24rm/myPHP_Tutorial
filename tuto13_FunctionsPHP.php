<?php

// FUNCTION

/* NOTE

- Blocks of code that can be executed to do something

input ----> FUNCTION ----> output

i.e. 

1. strtoupper('word) - string to upper / change the string to upper case letter

'mario ----> strtoupper ----> 'MARIO'
*/

function sayHello() {
    echo "Good Day";
}


sayHello(); // the function envoked and it will display "Good Day"


function formatProduct( $product ) {
    //echo "{$product ['name'] } costs $($product ['price']} to buy <bt />";
    return "{$product ['name'] } costs $($product ['price']} to buy <bt />"; 
    // whatever value in this string ^^ will return to the variable $formatted below
}

//$formatted = formatProduct(['name' => 'gold star', 'price'=> 20]);
//echo $formatted;

?>