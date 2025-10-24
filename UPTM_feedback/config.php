<?php

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); 
define('DB_NAME', 'UPTM_feedback_db'); 

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if($conn->connect_error){
    die("<h1>❌ CRITICAL CONNECTION FAILED!</h1>" . 
        "<p><strong>Error:</strong> " . $conn->connect_error . "</p>" .
        "<p><strong>Troubleshooting:</strong></p>" .
        "<ul>" .
        "<li>Is <strong>MySQL</strong> running in XAMPP?</li>" .
        "<li>Is the database name '<strong>" . DB_NAME . "</strong>' spelled exactly right in this file?</li>" .
        "</ul>"
    );
}

define('ADMIN_USER', 'admin_uptm'); 
define('ADMIN_PASS', 'Feedback@UPTM'); 
?>
