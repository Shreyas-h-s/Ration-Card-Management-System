<?php
// Connect to the database
$con = mysqli_connect("localhost", "root", "", "ss");

// Check if ID is set in the URL
if(isset($_GET['id'])) {
    // Get the ID from the URL
    $id = $_GET['id'];
} else {
    echo "ID parameter is missing!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('images/hh.jpeg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            max-width: 400px;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column; /* Change flex-direction to column */
            align-items: center; /* Center items horizontally */
        }

        .logo {
            margin-bottom: 20px; /* Move the logo below the heading */
            width: 100px; /* Adjust size as needed */
            border-radius :60px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            width: 100%; /* Take full width */
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 8px;
            box-sizing: border-box; /* Include padding and border in width */
        }

        label {
            font-weight: bold;
        }

        select,
        input[type="submit"],
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="card">
        <img class="logo" src="images/qww.jpeg" alt="Logo">
        <h2>Update Form</h2>
        <form action="update_process.php" method="post">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <label for="status">Status:</label>
            <select name="status" id="status">
                <option value="In Progress">In Progress</option>
                <option value="Active">Active</option>
                <option value="Cancel">Cancel</option>
            </select>
            <br><br>
            <label for="date">Date:</label>
            <input type="date" id="date" name="date">
            <br><br>
            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>
