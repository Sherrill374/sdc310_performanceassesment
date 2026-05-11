<?php session_start(); ?>
<html>
     <head>
         <title>Week5 PA -LeBresha Sherrill</title>
     </head>
     <body>
         <h2>
              Nameis: <?php echo $_SESSION['name']; ?>
         </h2>
         <h3>
              Date of Birth: <?php echo $_SESSION['dob']; ?>
         </h3>
         <br>
         <a href="data_entry.php">Back to Session Example Page</a>
     </body>
</html>