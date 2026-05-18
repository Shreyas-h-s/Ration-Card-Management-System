<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Newly Applied Applications</title>
    <style>
        /* Table Styles */
        table {
            width: 100%;
            min-width: 1180px;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #f8f9fa; /* Background color for the table */
            margin: 20px 0;
            animation: fadeIn 0.5s ease;
        }

        th {
            background-color: #00FA9A; /* Blue background for heading */
            color: white;
            font-size: 20px;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #0056b3; /* Darker shade for border */
        }

        th, td {
            padding: 14px; /* Increased padding for better readability */
            text-align: left;
            border-bottom: 1px solid #dee2e6;
            font-size: 18px;
            color: #343a40;
            font-weight: bold; /* Text color and weight for table cells */
            
        }

        tr {
        /* Transition effect for background color */
            border-radius: 8px; /* Apply border radius to soften edges */
            background-color: white; /* Default background color for rows */
        }

        tr:hover {
            background-color: skyblue; /* Background color on hover */
        }

        /* Button Styles */
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px; /* Adjust padding for buttons */
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #28a745; /* Green color when hovered */
        }

        /* Container Styles */
        .container {
            width: 100%;
            max-width: 100%;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: lightblue; /* Updated container background color */
            opacity: 0.9;
            margin: 20px 0;
            animation: fadeIn 0.5s ease;
            background-color: lightblue;
            box-sizing: border-box;
            overflow-x: auto;
        }

        .container h1 {
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px; /* Adjust font size as needed */
            background-color: rgb(15, 56, 60);
            opacity: 0.9;
            padding:10px;
        }

        td {
            vertical-align: top;
            word-break: break-word;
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
    <?php
require_once __DIR__ . '/app_helpers.php';
    $con = mysqli_connect("localhost", "root", "", "ss");
    $records = mysqli_query($con, "SELECT * FROM app WHERE status='new'");
    ?>
    <div class="container">
        <h1>All Newly Applied Applications</h1>

        <table>
            <tr>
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
                <th>DATE</th>
                <th>Actions</th> <!-- New column for the Update button -->
            </tr>
            <?php
            $count = 0;
            while ($row = mysqli_fetch_array($records)) {
                $count++;
                $bg_color = ($count % 2 == 0) ? '#f9f9f9' : ''; // Alternate row color
                echo "<tr>
                    <td>".app_value($row, 'ration_card_id')."</td>
                    <td>".app_value($row, 'name')."</td>
                    <td>".app_value($row, 'dob')."</td>
                    <td>".app_value($row, 'father_name')."</td>
                    <td>".app_value($row, 'mother_name')."</td>
                    <td>".app_value($row, 'gender')."</td>
                    <td>".app_value($row, 'address')."</td>
                    <td>".app_value($row, 'contact_no')."</td>
                    <td>".app_value($row, 'area')."</td>
                    <td>".app_value($row, 'ward_no')."</td>
                    <td>".app_value($row, 'date')."</td>
                    <td>
                        <form action='../update.php' method='get'>
                            <input type='hidden' name='id' value='".app_value($row, 'ration_card_id')."'>
                            <input type='submit' value='Update'>
                        </form>
                    </td> <!-- Form with hidden input field to pass the ID -->
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
