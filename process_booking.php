<?php
// Handle booking submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect POST details
    $name = $_POST['name'] ?? '';
    // Process records into DB here...
    
    // Redirect or show success
    header("Location: index.php?success=1");
    exit();
}
?>