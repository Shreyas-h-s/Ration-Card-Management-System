<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Global styles */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-image: url(.jpeg);
            background-color: rgba(183, 253, 200, 0.5); /* Background color with 50% opacity */
            /* Adjust the RGB values and opacity level (0 to 1) as needed */
        }
        

        /* Header styles */
        .header {
            background-color: #BFD0C3;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            animation: fadeInDown 0.4s ease;
        }

        /* Navigation styles */
        nav {
            text-align: right;
            padding: 10px 20px;
            background-color: #555;
            transition: background-color 0.3s ease;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            margin-right: 20px;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #ccc;
        }

        /* Container styles */
        .container {
            max-width: 800px;
            margin: 80px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.7); /* Transparent white background */
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeIn 0.5s ease;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #f2f2f2;
            border-radius: 5px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            color: #333;
            font-weight: bold;
            background-color: #ddd;
        }

        tr:nth-child(even) {
            background-color: #e5e5e5;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        /* Form styles */
        form {
            text-align: center;
        }

        input[type="text"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: #555;
        }

        input[type="submit"] {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 10px 20px;
            margin-top:10px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            animation: shake 0.5s ease;
        }
        
    
   

        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }

        /* Additional enhancements */

        /* Enhancement 1: Add margin to header */
        .header {
            margin-bottom: 20px;
        }

        /* Enhancement 2: Increase padding for navigation links */
        nav a {
            padding: 10px;
        }

        /* Enhancement 3: Add box shadow to navigation */
        nav {
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        /* Enhancement 4: Increase padding for table cells */
        td, th {
            padding: 12px;
        }

        /* Enhancement 5: Add margin to form */
        form {
            margin-top: 20px;
        }

        /* Enhancement 6: Increase border radius for input fields */
        input[type="text"] {
            border-radius: 8px;
        }

        /* Enhancement 7: Add margin to submit button */
        input[type="submit"] {
            margin-top: 20px;
        }

        /* Enhancement 8: Increase font size for error message */
        .error-message {
            font-size: 20px;
        }

        /* Enhancement 9: Add padding to container */
        .container {
            padding: 30px;
        }

        /* Enhancement 10: Increase font size for table headers */
        th {
            font-size: 18px;
        }

        /* Enhancement 11: Increase font size for table data */
        td {
            font-size: 16px;
        }

        /* Enhancement 12: Add box shadow to container */
        .container {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Enhancement 13: Add cursor pointer to navigation links */
        nav a {
            cursor: pointer;
        }

        /* Enhancement 14: Add padding to header */
        .header {
            padding: 30px 0;
        }

        /* Enhancement 15: Adjust hover effect for submit button */
        input[type="submit"]:hover {
            background-color: #444;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fa-solid fa-window-maximize"></i>  Add Dependency</h1>
    </div>

    <nav>
        <a href="html/adminsearch.html"><i class="fas fa-arrow-left"></i> BACK</a>
    </nav>
    
    <div class="container">
        <div class="hero-image">
            <div class="hero-text">
            <?php
require_once __DIR__ . '/app_helpers.php';
    $id = $_POST['RATION_CARD_ID'];
    $con = mysqli_connect("localhost", "root", "", "ss");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $query = "SELECT * FROM app WHERE RATION_CARD_ID='$id'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
?>
            <form method="post" action="dependency.php">
                <input type="hidden" name="ration_card_id" value="<?php echo app_value($row, 'ration_card_id'); ?>">
                <input type="hidden" name="name" value="<?php echo app_value($row, 'name'); ?>">
                <input type="hidden" name="dob" value="<?php echo app_value($row, 'dob'); ?>">
                <input type="hidden" name="father_name" value="<?php echo app_value($row, 'father_name'); ?>">
                <input type="hidden" name="mother_name" value="<?php echo app_value($row, 'mother_name'); ?>">
                <input type="hidden" name="gender" value="<?php echo app_value($row, 'gender'); ?>">
                <input type="hidden" name="address" value="<?php echo app_value($row, 'address'); ?>">
                <input type="hidden" name="contact_no" value="<?php echo app_value($row, 'contact_no'); ?>">
                <input type="hidden" name="area" value="<?php echo app_value($row, 'area'); ?>">
                <input type="hidden" name="ward_no" value="<?php echo app_value($row, 'ward_no'); ?>">
                <input type="hidden" name="status" value="<?php echo app_value($row, 'status'); ?>">
                <table>
                    <tr><th>RATION CARD ID</th><td><?php echo app_value($row, 'ration_card_id'); ?></td></tr>
                    <tr><th>NAME</th><td><?php echo app_value($row, 'name'); ?></td></tr>
                    <tr><th>DOB</th><td><?php echo app_value($row, 'dob'); ?></td></tr>
                    <tr><th>FATHER'S NAME</th><td><?php echo app_value($row, 'father_name'); ?></td></tr>
                    <tr><th>MOTHER'S NAME</th><td><?php echo app_value($row, 'mother_name'); ?></td></tr>
                    <tr><th>GENDER</th><td><?php echo app_value($row, 'gender'); ?></td></tr>
                    <tr><th>ADDRESS</th><td><?php echo app_value($row, 'address'); ?></td></tr>
                    <tr><th>CONTACT NO</th><td><?php echo app_value($row, 'contact_no'); ?></td></tr>
                    <tr><th>AREA</th><td><?php echo app_value($row, 'area'); ?></td></tr>
                    <tr><th>WARD NO</th><td><?php echo app_value($row, 'ward_no'); ?></td></tr>
                    <tr><th>STATUS</th><td><?php echo app_value($row, 'status'); ?></td></tr>
                </table>
               <input type="submit" value="Add Dependency">
            </form>
<?php
        }
    } else {
        echo "<div class='error-message'>Records not found for ID: $id</div>";
    }

    mysqli_close($con);
?>

