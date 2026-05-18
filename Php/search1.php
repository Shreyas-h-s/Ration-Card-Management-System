<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ration Card Search Results</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #B7FDC8;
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
            max-width: 950px;
            margin: 80px auto;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: blue;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f2f2f2;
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
        <a class="back-button" href="html/search1.html">Back</a>
    </div>
    <div class="container">
        <h1><i class="fas fa-search"></i> Search Results</h1>
        <?php
require_once __DIR__ . '/app_helpers.php';
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['WARD_NO'])) {
                $ward_no = $_POST['WARD_NO'];
                $con = mysqli_connect("localhost", "root", "", "ss");

                if (!$con) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                $query = "SELECT * FROM app WHERE WARD_NO='$ward_no'";
                $result = mysqli_query($con, $query);

                if (!$result) {
                    die("Query failed: " . mysqli_error($con));
                }

                if (mysqli_num_rows($result) > 0) {
                    echo "<table>";
                    echo "<tr><th>NAME</th><th>DOB</th><th>FATHER'S NAME</th><th>MOTHER'S NAME</th><th>GENDER</th><th>ADDRESS</th><th>CONTACT NO</th><th>AREA</th><th>WARD NO</th><th>RATION CARD ID</th></tr>";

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
                    echo "<div class='error-message'>Records not found for this ward_no: $ward_no</div>";
                }
                mysqli_close($con);
            } else {
                echo "<div class='error-message'>Ward number not provided.</div>";
            }
        ?>
    </div>
</body>
</html>
