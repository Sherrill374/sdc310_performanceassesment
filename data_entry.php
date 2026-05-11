<?php
//Start the session
session_start();

//Give the session entry an initial value
if (!isset($_COOKIE['name'])) {
    $name = "";
} else {
    $name = $_COOKIE['name'];
}
if (!isset($_SESSION['dob'])) {
    $_SESSION['dob'] = "No Entry";
//If the user is setting the user name,
//store it in the session
  
if (isset($_POST['submit'])) {
    setcookie("name", $_POST['name'], time() + 86400);

    $_SESSION['dob'] = $_POST['dob'];

    $name = $_POST['name'];
}
?>
<html>
   <head>
       <title>Week5 PA -LeBresha Sherrill</title>
   </head>

     <body>
         <h2>Enter Information</h2>
         <form method="POST">
             <h3>Name: <input type="text" name="name"
               value="<?php echo $name; ?>"/></h3>
        <form method="POST">
             <h3>Date of Birth: <input type="date" name="dob"
               value="<?php echo $_SESSION['dob']; ?>"/></h3>
          <input type="submit" value="Submit" value="Submit"/>    
         </form>
         <br>
         <a href="data_display.php">Go to Display Page</a>
     </body>
</html>