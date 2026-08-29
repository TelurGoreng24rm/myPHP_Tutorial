<?php

// BREAK

/* NOTE

- keyword in PHP that automatically let us break out of the loop 

*/

$products = [
    ['name' => 'shiny star', 'price' => 20],
    ['name' => 'green apple', 'price' => 10],
    ['name' => 'red lobster', 'price' => 15],
    ['name' => 'gold pants', 'price' => 5],
    ['name' => 'light skin', 'price' => 40],
    ['name' => 'banana monkey', 'price' => 2]
];

foreach ($products as $product) {

    if ($product['name'] === 'light skin') {
        break; // when the variable of $product name is equal to === light skin
        // the loop will break and stop
    }

    if ($product['price'] > 15) {
        continue;
    }

    echo $product['name'] . '<br />';

}

?>