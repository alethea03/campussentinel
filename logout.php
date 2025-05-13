<?php
    // Start the session
    session_start();

    // Destroy all session data
    session_unset(); // Clears all session variables
    session_destroy(); // Destroys the session

    // Redirect to the login page (make sure the file name is correct, like 'index.php' or 'login.php')
    header('Location: index.php'); 
    exit(); // Ensure no further code is executed
?>