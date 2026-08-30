<?php

// tutorial 21 : showing errors

$title = $email = $ingredients = '';
$errors = array('email' => '', 'title' => '', 'ingredients' => '');

/*if(isset($_GET['submit'])){ //"isset" command is used to check as in status for inputed data i.e text box
   echo $_GET['email'];
    echo $_GET['title'];
     echo $_GET['ingredients'];
}*/

if (isset($_POST['submit'])) {

    // tutorial 18 : XSS attacks (Protect the website input data from malicous/ dangerous link)
    // "htmlspecialchars()" is used to create a protection dome for the text box (input data)

    /* what it does:

    - take the data that we`ve input,
    - then it turns any certain special HTML characters like angle bracket, quotes into HTML entities
    - HTML entities are like safe string version code for special characters 

    */

    // tutorial 19 : Basic Form Validation

    /*
    - check forms data from text box (which not yet typed)
    - either if its a correct data type, corret word, correct expected answer or not empty
    */

    // check email
    if (empty($_POST['email'])) {
        $errors['email'] = 'An email is required <br />';
    } else {
        //echo htmlspecialchars($_POST['email']);
        $email = $_POST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'email must be a valid email address <br />';
        }
    }

    // check title
    if (empty($_POST['title'])) {
        $errors['title'] = 'A title is required <br />';
    } else {
        // echo htmlspecialchars($_POST['title']);
        $title = $_POST['title'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $title)) {
            $errors['title'] = 'Title must be letters and spaces only <br />';
        }
    }

    // check tingredients
    if (empty($_POST['ingredients'])) {
        $errors['ingredients'] = 'At least 1 ingredient is required <br />';
    } else {
        //echo htmlspecialchars($_POST['ingredients']);
        $ingredients = $_POST['ingredients'];
        if (!preg_match('/^([a-zA-Z\s]+)(,\s*[a-zA-Z\s]*)*$/', $ingredients)) {
            $errors['ingredients'] = 'Ingredients must be a comma separated list <br />';
        }
    }

    // tutorial 22 : Checking for Errors & Redirecting

    if (array_filter($errors)) {
        // echo 'errors in the form';
    } else {
        // echo 'form is valid';
        header('Location: tuto16_22_PHP.php');
    }

} // end of post check

// tutorial 20 : Filters & More validations

/*

- specific scripts that allows and not allow a certain characters to the text box

email:
- if(!filter_var($email, FILTER_VALIDATE_EMAIL))

title:
- if(!preg_match('/^[a-zA-Z\s]+$/', $title))

ingredients:
- if(!preg_match( '/^([a-zA-Z\s]+)(,\s*[a-zA-Z\s]*)*$/' , $ingredients))

*/

?>

<!DOCTYPE html>
<html>

<?php include('template/header.php'); ?>

<!-- tutorial 17 : Forms in PHP -->

<section class="container grey-text">
    <h4 class="center">Add a Pizza</h4>
    <form action="tuto17_add.php" class="white" method="POST">

        <label>Your Email:</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email) ?>">
        <div class="red-text"><?php echo $errors['email']; ?></div>

        <label>Pizza Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($title) ?>">
        <div class="red-text"><?php echo $errors['title']; ?></div>

        <label>Ingredients (comma separated):</label>
        <input type="text" name="ingredients" value="<?php echo htmlspecialchars($ingredients) ?>">
        <div class="red-text"><?php echo $errors['ingredients']; ?></div>

        <div class="center">
            <input type="submit" name="submit" value="submit" class="btn brand z-depth-0">
        </div>

    </form>
</section>

<?php include('template/footer.php'); ?>



</html>