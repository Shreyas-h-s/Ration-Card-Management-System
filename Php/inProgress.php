<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>In-Progress Applications</title>
<style>
/* Global Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

/* Container Styles */
.container {
    margin: 20px auto;
    width: 100%;
    max-width: 100%;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    background-color: #fff;
    opacity: 0.9;
    box-sizing: border-box;
    overflow-x: auto;
}

/* Table Styles */
table {
        width: 100%;
        min-width: 1180px;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: #fff;
        margin-bottom: 20px;
        
    }

th, td {
    padding: 8px 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-size: 18px;
    font-weight:600;
}

th {
    background-color: #f2f2f2;
    font-weight: bold;
    color: #333;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f5f5f5;
}

/* Button Styles */
input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 6px 12px;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

/* Animation Keyframes */
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

</style>
</head>
<body>

<div class="container">
    <h1 style="text-align: center; margin-bottom: 20px;">In-Progress Applications</h1>
    
    <?php
require_once __DIR__ . '/app_helpers.php';
    // Connect to the database
    $conn = mysqli_connect("localhost", "root", "", "ss");

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch records with status 'In Progress'
    $sql = "SELECT * FROM app WHERE status='In Progress'";
    $result = mysqli_query($conn, $sql);

    // Display records
    if (mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>NAME</th>
                <th>DOB</th>
                <th>FATHER'S NAME</th>
                <th>MOTHER'S NAME</th>
                <th>GENDER</th>
                <th>ADDRESS</th>
                <th>CONTACT NO</th>
                <th>AREA</th>
                <th>WARD NO</th>
                <th>STATUS</th>
                <th>DATE</th>
                <th>Actions</th>
              </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".app_value($row, 'ration_card_id')."</td>";
            echo "<td>".app_value($row, 'name')."</td>";
            echo "<td>".app_value($row, 'dob')."</td>";
            echo "<td>".app_value($row, 'father_name')."</td>";
            echo "<td>".app_value($row, 'mother_name')."</td>";
            echo "<td>".app_value($row, 'gender')."</td>";
            echo "<td>".app_value($row, 'address')."</td>";
            echo "<td>".app_value($row, 'contact_no')."</td>";
            echo "<td>".app_value($row, 'area')."</td>";
            echo "<td>".app_value($row, 'ward_no')."</td>";
            echo "<td>".app_value($row, 'status')."</td>";
            echo "<td>".app_value($row, 'date')."</td>";
            echo "<td>
                    <form action='statusUpdate.php' method='get'>
                        <input type='hidden' name='id' value='".app_value($row, 'ration_card_id')."'>
                        <input type='submit' value='Update'>
                    </form>
                </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No records in progress.</p>";
    }

    // Close connection
    mysqli_close($conn);
    ?>
</div>

</body>
</html>
