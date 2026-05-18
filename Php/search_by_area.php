<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ration Card Search Results by Area</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #333;
            overflow: hidden;
        }

        .navbar a {
            float: left;
            display: block;
            color: #f2f2f2;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
            font-size: 17px;
        }

        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }

        .navbar .back-button {
            float: right;
        }

        .container {
            max-width: 1000px;
            margin: 80px auto;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333; /* Type 1: Color */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #e0e0e0; /* Change background color */
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #cccccc; /* Change background color */
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #dddddd; /* Change hover background color */
        }

        .error-message {
            color: red;
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="html/view.html">Home</a>
        <a class="back-button" href="html/search_by_area.html">Back</a>
    </div>
    <div class="container">
        <h1>Ration Card Search Results by Area</h1>
        <?php
require_once __DIR__ . '/app_helpers.php';
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['AREA'])) {
            $area = $_POST['AREA'];
            $con = mysqli_connect("localhost", "root", "", "ss");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $query = "SELECT * FROM app WHERE AREA='$area'";
            $result = mysqli_query($con, $query);

            if (mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<tr><th>Name</th><th>DOB</th><th>Father's Name</th><th>Mother's Name</th><th>Gender</th><th>Address</th><th>Contact No</th><th>Area</th><th>Ward No</th><th>Ration Card ID</th></tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".app_value($row, 'name')."</td>";
                    echo "<td>".app_value($row, 'dob')."</td>";
                    echo "<td>".app_value($row, 'father_name')."</td>";
                    echo "<td>".app_value($row, 'mother_name')."</td>";
                    echo "<td>".app_value($row, 'gender')."</td>";
                    echo "<td>".app_value($row, 'address')."</td>";
                    echo "<td>".app_value($row, 'contact_no')."</td>";
                    echo "<td>".app_value($row, 'area')."</td>";
                    echo "<td>".app_value($row, 'ward_no')."</td>";
                    echo "<td>".app_value($row, 'ration_card_id')."</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='error-message'>No records found for the provided area: $area</div>";
            }

            mysqli_close($con);
        } else {
            echo "<div class='error-message'>Area not provided.</div>";
        }
        ?>
    </div>
</body>
</html>
