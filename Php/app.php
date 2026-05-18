<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f0f0f0; /* Set the background color of the body */
            font-family: Arial, sans-serif; /* Change font for better readability */
        }
    </style>
</head>
<body>
<?php
// Establish connection to MySQL database
$conn = mysqli_connect("localhost", "root", "", "ss");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs for security
    $name = $_POST['NAME'];
    $dob = $_POST['DOB'];
    $fatherName = $_POST['FATHER_NAME'];
    $motherName = $_POST['MOTHER_NAME'];
    $gender = $_POST['GENDER'];
    $address = $_POST['ADDRESS'];
    $contactNo = $_POST['CONTACT_NO'];
    $area = $_POST['AREA'];
    $wardNo = $_POST['WARD_NO'];
    $status = "New";

    // Generate unique ID
    $uniqueID = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 5);

    // Get current date
    $currentDate = date("Y-m-d");

    // Handle image upload
    $imagePath = "";
    if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // File was uploaded successfully
        $imageName = $_FILES['image']['name'];
        $imageTmpName = $_FILES['image']['tmp_name'];
        $uploadDir = __DIR__ . "/uploads";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $safeImageName = preg_replace("/[^A-Za-z0-9._-]/", "_", basename($imageName));
        $imagePath = "uploads/" . $uniqueID . "_" . $safeImageName;

        if (!move_uploaded_file($imageTmpName, __DIR__ . "/" . $imagePath)) {
            echo "Error saving uploaded file.";
            exit;
        }
    } else {
        // Handle file upload error
        echo "Error uploading file: " . $_FILES['image']['error'];
        exit; // Terminate script execution
    }

    // Insert data into database
    $sql = "INSERT INTO app (name, dob, father_name, mother_name, gender, address, contact_no, area, ward_no, RATION_CARD_ID, status, DATE, image)
            VALUES ('$name', '$dob', '$fatherName', '$motherName', '$gender', '$address', '$contactNo', '$area', '$wardNo', '$uniqueID', '$status', '$currentDate','$imagePath')";

    if (mysqli_query($conn, $sql)) {
        // Display success message
        echo "
        <div style='background-color: #54c4c8; color: white; padding: 20px; border-radius: 10px; text-align: center; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);'>
            <h2>Thank you for applying!</h2>
            <p>Your Ration Card ID: <strong>$uniqueID</strong></p>
            <form action='html/request.html'> <!-- Redirects to index.php -->
                <input type='submit' value='OK' style='background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>
            </form>
        </div>";
    } else {
        // Display error message
        echo "<div style='background-color: #f44336; color: white; padding: 20px; border-radius: 10px; text-align: center; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);'>Error: " . $sql . "<br>" . mysqli_error($conn) . "</div>";
    }
}

// Close connection
mysqli_close($conn);
?>
</body>
</html>
