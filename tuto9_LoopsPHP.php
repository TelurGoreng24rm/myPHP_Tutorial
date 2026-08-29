<?php
 // LOOP IN PHP

 /* NOTE
- Repeat and go through same code over n over until its false 
- For loop
*/


//FOR LOOP

$ninjas = ['shaun' , 'john' , 'ali'];

/*for( $i = 0, $i < count($ninjas), $i++ ){

echo $ninjas[$i] . '</br>';
}*/

// the '</br>' stands for line break where the code will execute on a new line everytime

foreach( $ninjas as $ninjaNEW ){
    echo $ninja .'</br>';
}

// this "foreach" is an other method for "for loop"
// here it means ===== 'for each array in $ninjas variable set it "as" new variable '$ninjaNEW
// foreach / for loop will repeat the process all over again until the "(....inside paranthesis/index...)" is false


//WHILE LOOP

/*NOTE
- works the same as for loop
- while can be use for big array/multidimensional array
*/


$products = [
    ['name' => 'shiny star', 'price' => 20],
    ['name' => 'green shell', 'price' => 10],
    ['name' => 'red shell', 'price' => 15],
    ['name' => 'gold coin', 'price' => 5],
    ['name' => 'lightning bolt', 'price' => 40],
    ['name' => 'banana skin', 'price' => 2]
];

$i = 0;

while( $i < count($products) ) {
    echo $products[$i]['name'];
    echo '</br>';
    $i++;

}

// BOOLEAN NOTE

/* NOTE

- Boolean is for comparison
- TRUE or FALSE

*/
?>

