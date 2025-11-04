<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_config.php';
require_once 'classes.php';
$db = new db_class();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve user ID and login time from POST request
        $user_ID = $_POST['id'];
        $login_time = $_POST['login_time'];

        // Update log_history table with the logout datetime
        $update = mysqli_query($db->conn, "UPDATE log_history SET logout_datetime = NOW() WHERE user_ID = '$user_ID' AND login_datetime = '$login_time'");

        if ($update) {
            echo "Logged out successfully!";
        } else {
            echo "Error occurred while logging out!";
        }
    
} else {
    echo "Invalid request!";
}
?>
