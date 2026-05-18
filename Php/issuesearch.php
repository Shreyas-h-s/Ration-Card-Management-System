<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ration Card Information</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: lightgreen;
        }

        .navbar {
            background-color: #333;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto; /* Center the container */
            text-align: center; /* Center the image */
            border:2px solid black;
            margin-top:80px ;
            background-color:#86D984;
        }

        .header img {
            max-width: 100%;
            height: 50%;
            border-radius: 10px;
        }

        .card {
            max-width: 700px;
            margin-bottom: 20px;
            background-color: #ABEEAA;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            margin: auto;
            border: 2px solid #589957;
        }

        .card-content {
            flex: 1;
            padding: 20px;
            text-align: right;
        }

        .card img {
            width: 200px;
            border-radius: 10px 0 0 10px;
            margin-right: 30px;
            margin-left: 30px;
        }

        .card-details {
            padding: 10px 0;
        }

        .card-details p {
            margin: 5px 0;
        }

        .card-details h2 {
            text-align: center;
        }

        .dependency {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .dependency-item {
            width: calc(50% - 20px); /* Adjust as needed */
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .card-container {
             /* White background for the card */
            width: 100%; /* Set a fixed width */
            max-width: 530px; /* Maximum width */
            padding: 50px; /* Adjust padding as per your preference */
            border-radius: 20px; /* Adjust border radius */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Shadow effect */
            text-align: center; /* Center-align content */
            height: 500px; /* Set a fixed height */
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            margin: auto; /* Center the container */
            margin-bottom: 20px; /* Add margin between card container and cards */
        }

        .card-container p {
            font-weight: bold;
            margin-top: 10px;
        }

        .else-message-container {
            background-color: green;
            color: white;
            font-size: 24px;
            padding: 20px;
            border-radius: 10px;
            margin-top: 700px;
            width: fit-content;
            margin:150px auto;
        }

        .back-button {
            background-color: #4CAF50; /* Green */
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 10px;
        }

        .back-button:hover {
            background-color: white;
            color:black;
        }

        .back-button:active {
            background-color: #3e8e41;
            transform: translateY(4px);
        }

        .navbar h1 {
            margin: 0;
            color: white;
            text-align: center;
            flex: 1; /* Take remaining space */
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="html/issuesearch.html" class="back-button">Back</a>
    <h1>Ration Card Management System</h1>
</div>


<?php
require_once __DIR__ . '/app_helpers.php';
$conn = mysqli_connect("localhost", "root", "", "ss");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ration_card_id = $_POST['RATION_CARD_ID'];

    // Query to retrieve data from the app table
    $app_query = "SELECT RATION_CARD_ID, name, address, FATHER_NAME, MOTHER_NAME, GENDER, CONTACT_NO, image FROM app WHERE RATION_CARD_ID = '$ration_card_id'";
    $app_result = $conn->query($app_query);

    if ($app_result === false) {
        die("Error executing app query: " . $conn->error);
    }

    if ($app_result->num_rows > 0) {
        // Display app table data
        while ($row = $app_result->fetch_assoc()) {
            echo '<div class="container">';
            echo '<img src="images/icon.jpeg" alt="Icon" style="max-width: 100px; height: auto; margin-top:40px;">';
            echo '<p style="font-weight: 1000;">ಕರ್ನಾಟಕ ಸರ್ಕಾರ</p>';
            echo '<p style="font-weight: 600;">GOVERNMENT OF KARNATAKA</p>';
            echo '<p style="font-weight: 1000;">ಆಹಾರ, ನಾಗರಿಕ ಸರಬರಾಜು ಮತ್ತು ಗ್ರಾಹಕರ ವ್ಯವಹಾರಗಳ ಇಲಾಖೆ</p>';
            echo '<p style="font-weight: 1000;">Food, Civil Supplies and Consumer Affairs Department</p>';
            echo '<div class="card">';
            echo '<img src="' . $row["image"] . '" alt="Ration Card Image">';
            echo '<div class="card-content">';
            echo '<div class="card-details">';
            echo "<p><strong>ID:</strong> " . app_value($row, 'ration_card_id') . "</p>";
            echo "<p><strong>Name:</strong> " . app_value($row, 'name') . "</p>";
            echo "<p><strong>Address:</strong> " . app_value($row, 'address') . "</p>";
            echo "<p><strong>Father's Name:</strong> " . app_value($row, 'father_name') . "</p>";
            echo "<p><strong>Mother's Name:</strong> " . app_value($row, 'mother_name') . "</p>";
            echo "<p><strong>Gender:</strong> " . app_value($row, 'gender') . "</p>";
            echo "<p><strong>Contact No:</strong> " . app_value($row, 'contact_no') . "</p>";
            echo '</div>'; // Close card-details div
            echo '</div>'; // Close card-content div
            echo '</div>'; // Close card div

            // Query to retrieve dependency details
            $dependency_query = "SELECT * FROM dependency WHERE ration_card_id = '$ration_card_id'";
            $dependency_result = $conn->query($dependency_query);

            if ($dependency_result === false) {
                die("Error executing dependency query: " . $conn->error);
            }

            if ($dependency_result->num_rows > 0) {
                echo '<div class="card">';
                echo '<div class="card-content">';
                echo '<div class="card-details">';
                echo '<h2>Dependency Details</h2>';
                echo '<div class="dependency">';
                while ($dependency_row = $dependency_result->fetch_assoc()) {
                    echo "<div class='dependency-item'>";
                    echo "<p><strong>Dependent Name:</strong> " . $dependency_row["Depenency_Name"] . "</p>";
                    echo "<p><strong>Relationship:</strong> " . $dependency_row["Relationship"] . "</p>";
                    echo "<p><strong>Gender:</strong> " . $dependency_row["Gender"] . "</p>";
                    echo "<p><strong>Date_of_Birth:</strong> " . $dependency_row["Date_of_Birth"] . "</p>";
                    echo "<p><strong>Age:</strong> " . $dependency_row["Age"] . "</p>";
                    echo "<img src='" . $dependency_row["image"] . "' alt='Dependency Image'>";
                    echo "</div>";
                }
                echo '</div>'; // Close dependency div
                echo '</div>'; // Close card-details div
                echo '</div>'; // Close card-content div
                echo '</div>'; // Close card div
            } else {
                echo "<p class='else-message-container'>No records found for the provided RATION CARD ID.</p>";
            }
            echo '</div>'; // Close container div
        }
    } else {
        echo "<p class='else-message-container'>No records found for the provided RATION CARD ID.</p>";
    }
} else {
    echo "<p class='else-message-container'>No records found for the provided RATION CARD ID.</p>";
}

$conn->close();
?>

</body>
</html>
