<?php
// Determine the status options based on the current page
$statusOptions = array();
$page = basename($_SERVER['PHP_SELF']); // Get the current page filename
switch ($page) {
    case 'inProgress.php':
        $statusOptions = array('Active', 'Cancel');
        break;
    case 'active.php':
        $statusOptions = array('In Progress', 'Cancel');
        break;
    case 'cancel.php':
        $statusOptions = array('In Progress', 'Active');
        break;
    default:
        // Default options (if page filename doesn't match any case)
        $statusOptions = array('In Progress', 'Active', 'Cancel');
}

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
<html>
<head>
    <title>Update Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            color: #4CAF50;
            text-align: center;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        form {
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #555;
        }

        select {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s ease;
            background-color: #f9f9f9;
            color: #555;
        }

        select:focus {
            border-color: #4CAF50;
            outline: none;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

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
        <h2>Update Form</h2>
        <form action="update_process.php" method="post">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <label for="status">Select Status:</label>
            <select name="status" id="status">
                <?php foreach ($statusOptions as $option): ?>
                    <option value="<?php echo $option; ?>"><?php echo $option; ?></option>
                <?php endforeach; ?>
            </select>
            <br><br>
            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>
