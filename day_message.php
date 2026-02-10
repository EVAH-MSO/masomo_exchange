<?php
// Get the full name of the current day
$today = date("l");

// Display message based on day
switch ($today) {
    case "Monday":
        $message = "Welcome to Server-Side Programming!";
        break;
    case "Tuesday":
        $message = "Core Syntax Lab Today!";
        break;
    case "Wednesday":
        $message = "Project Work Session";
        break;
    case "Thursday":
        $message = "Theory Lecture";
        break;
    case "Friday":
        $message = "Revision and Q&A";
        break;
    default:
        $message = "Enjoy your weekend!";
}

// Output the message
echo "<p>$message</p>";
?>