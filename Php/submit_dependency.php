<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: lightpink;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            border: 2px solid black;
            width: 300px;
            height: 100px;
            padding: 20px;
            border-radius: 5px;
            background: white;
            text-align: center;
        }

        .buttons button {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            cursor: pointer;
            background-color: #87CEEB;
            color: black;
            font-weight: 600;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .buttons button:hover {
            background-color: cyan;
        }
    </style>
</head>
<body>

<div class="container">
    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form data
        $name = $_POST['name'];
        $ration_card_id = $_POST['ration_card_id'];
        $dname = $_POST['dname'];
        $drelationship = $_POST['drelationship'];
        $dgender = $_POST['dgender'];
        $dob = $_POST['dob'];
        $age = $_POST['age'];

        // Image file handling
        $imageName = $_FILES['image']['name'];
        $imageTmpName = $_FILES['image']['tmp_name'];

        // Read image data
        $imageData = addslashes(file_get_contents($imageTmpName));

        // Connect to the database
        $con = mysqli_connect("localhost", "root", "", "ss");

        // Check connection
        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit();
        }

        // Prepare SQL statement to insert data into dependency table
        $sql = "INSERT INTO dependency (Name, Ration_Card_ID, Depenency_Name, Relationship, Gender, Date_of_Birth, Age, image) VALUES ('$name', '$ration_card_id', '$dname', '$drelationship', '$dgender', '$dob', '$age', '$imageName')";

        // Execute the SQL query
        if (mysqli_query($con, $sql)) {
            // Display success message
            echo "<div class='buttons'>";
            echo "<p>Do you want to add dependency?</p>";
        echo "<button onclick='location.href=\"dependency1.php?name=$name&ration_card_id=$ration_card_id\"'>Yes</button>";
        echo "<button onclick='location.href=\"html/admin.html\" '>No</button>";
        echo "</div>";
        } else {
            echo "Error: " . mysqli_error($con);
        }

        // Close connection
        mysqli_close($con);
    } else {
        echo "Form submission method not allowed.";
    }
    ?>
</div>

</body>
</html>
