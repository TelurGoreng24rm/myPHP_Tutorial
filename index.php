<?php

/* NOTE BASIC PHP
- PHP is a server-side scripting language
HTML        |
CSS         |--------->   PHP (host server)
Javascript  |

- With PHP to render dynamic content
- PHP helps communicate with Mysql Database

TL;DR
- HTML, CSS, Javascript is like the structure coding
- PHP is the navigation that connects the structure to online pathway
*/

/*NOTE 

VARIABLES :
- To represent something and work like "class =" in html
- use"$" in front ;
i.e :

$name= 'Boy';


CONSTANT :
- Already defined variables, fixed and cannot be change
- how it works?:
define('VARIABLES NAME' , 'VALUES');

*/



//echo 'hello,guys';

define('NAME','John');

$name = "ali";
$age = 30;

/*NOTE

STRING
- A "string" of characters, combination of character
- Must use double quote (" ") to create a string with variable inside it
i.e: 
- "My name is ABU" /
- 'My name is ABU' X

PERIOD (.)
- USed to join two or more Variables or string together

PUT DOUBLE QUOTE IN STRING
*/

$stringOne = ' my email is ';
$stringTwo = ' johnjohandanali@lembu.com ';

echo $stringOne . $stringTwo;



?>

<!DOCTYPE html>
<html>

<head>
    <title>My PHP Tutorial</title>
</head>

<body>

    <h1><?php echo 'hello, guys'; ?></h1>

    <div><?php echo $name;?> </div>
     <div><?php echo $age;?> </div>
         <div><?php echo NAME;?> </div>


            <div>echo "My name is ABU and im $age";</div>
            <div>echo 'My name is ABU and im $age';</div>
</body>

</html>