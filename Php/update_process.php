<?php
// Initialize status message variable
$statusMessage = '';

// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "ss");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs for security
    $id = $_POST['id'];
    $status = $_POST['status'];
    $date = $_POST['date'];

    // Update status and date in the database
    $sql = "UPDATE app SET status='$status', DATE='$date' WHERE RATION_CARD_ID='$id'";

    if (mysqli_query($conn, $sql)) {
        // Set status message for success
        $statusMessage = "Status and date updated successfully!";
    } else {
        // Set status message for error
        $statusMessage = "Error updating status and date: " . mysqli_error($conn);
    }
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Update Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .success-message {
            color: green;
            font-weight: bold;
        }
        .error-message {
            color: red;
            font-weight: bold;
        }
        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Status Update Confirmation</h2>
        <?php if (!empty($statusMessage)): ?>
            <div class="<?php echo ($statusMessage === 'Status and date updated successfully!') ? 'success-message' : 'error-message'; ?>">
                <?php echo $statusMessage; ?>
            </div>
        <?php endif; ?>

        <!-- Back button to redirect to html/admin.html -->
        <a href="html/admin.html" class="back-button">Back</a>
    </div>
</body>
</html>
