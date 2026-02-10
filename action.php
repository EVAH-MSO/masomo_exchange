<?php
// Retrieve form data
$title = $_POST['title'];
$category = $_POST['category'];
$url = $_POST['url'];
$email = $_POST['email'];

// Initialize an error array
$errors = [];

// Validate Resource Title
if (strlen($title) < 5) {
    $errors[] = "Resource Title must be at least 5 characters long.";
}

// Validate Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email format is invalid.";
} elseif (!str_ends_with($email, ".ac.ke")) {
    $errors[] = "Email must end with '.ac.ke'.";
}
// Check if there are any validation errors
if (empty($errors)) {
    // Success message
    echo "<h3 style='color:green'>Submission Successful!</h3>";

    // Display submitted data in a table
    echo "<table border='1' cellpadding='5'>
            <tr><th>Title</th><td>" . htmlspecialchars($title) . "</td></tr>
            <tr><th>Category</th><td>" . htmlspecialchars($category) . "</td></tr>
            <tr><th>URL</th><td><a href='" . htmlspecialchars($url) . "' target='_blank'>" . htmlspecialchars($url) . "</a></td></tr>
            <tr><th>Email</th><td>" . htmlspecialchars($email) . "</td></tr>
          </table>";
} else {
    // Display errors in red
    foreach ($errors as $error) {
        echo "<p style='color:red'>" . htmlspecialchars($error) . "</p>";
    }
}
?>