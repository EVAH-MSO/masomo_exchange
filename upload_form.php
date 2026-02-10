<!DOCTYPE html>
<html>
<head>
    <title>Masomo Resource Submission</title>
</head>
<body>
    <h2>Submit a Resource</h2>
    <form action="action.php" method="post">
        <!-- Resource Title -->
        <label>Resource Title:</label><br>
        <input type="text" name="title" required minlength="5"><br><br>

        <!-- Resource Category -->
        <label>Resource Category:</label><br>
        <select name="category" required>
            <option value="Notes">Notes</option>
            <option value="Video">Video</option>
            <option value="Source Code">Source Code</option>
        </select><br><br>

        <!-- URL -->
        <label>URL:</label><br>
        <input type="url" name="url" required><br><br>

        <!-- Contributor Email -->
        <label>Contributor Email:</label><br>
        <input type="email" name="email" required><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>