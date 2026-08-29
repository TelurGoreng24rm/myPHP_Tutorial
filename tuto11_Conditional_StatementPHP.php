<?php

// CONDITIONAL STATEMENT

/* NOTE

- a system of code condition. that tells to do a certain things
- if the request isnt met, it will do another things

example:
- if a user logged in, then it will do something
- if the user cant logged in they do something else

*/

/*$price = 20;

if ($price < 10){
    echo 'the condition is met';
} else {
    echo 'condition not met'
} */

$exampleprice = 20;

if ($exampleprice < 10){
    echo 'the condition is met'; // 1st option - if false then go down

} elseif ($exampleprice < 30) {
    echo 'elseif condition is met'; // 2nd option - if false then go down

} else {
    echo 'condition not met'; // 3rd option - if false then do nothing/blank
}

// example..

$products = [
    ['name'=> 'shiny star','price'=> 20],
    ['name'=> 'green apple','price'=> 10],
    ['name'=> 'red lobster','price'=> 15],
    ['name'=> 'gold pants','price'=> 5],
    ['name'=> 'light skin','price'=> 40],
    ['name'=> 'banana monkey','price'=> 2]
];

foreach($products as $product){


   /* if($product['price'] > 15 && $product['price'] > 2){
        //  use "&&" operator ^^ to nest and include other condition
        echo $product['name'] . '<br />'; // this will display the product name that have less than price '15'
    }
    */

    if($product['price'] > 20 || $product['price'] < 10){
        //  use "||" operator ^^ to compare two condition || = 'or'
        echo $product['name'] . '<br />'; // this will display the product name that have either the prices >20 or <10
    }

}

?>