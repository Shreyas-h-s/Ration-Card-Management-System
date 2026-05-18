<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Dependency</title>
    <!-- Add Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url("images/55.jpeg");
            margin: 0;
            padding: 0;
            background-repeat: no-repeat;
            background-size: cover;
        }

        /* Styles for the navbar */
        .navbar {
            background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent background */
            padding: 10px;
            height: 65px;
            opacity: 0.9; /* Adjust opacity as needed */
        }

        .navbar h2 {
            color: white; /* Set text color to white */
            text-align: center;
            margin: 0;
            padding: 0;
            line-height: 65px; /* Vertically center the text */
            font-size: 24px; /* Increase font size */
        }

        .back-button {
            color: black;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            background-color: #87CEEB; /* Sky blue */
            float: right;
            font-size: 20px;
            margin-top: -1px;
            margin-right: 20px;
            transition: background-color 0.3s ease; /* Add transition */
        }

        .back-button:hover {
            background-color: green; /* Darker sky blue on hover */
        }

        /* Gap between navbar and form */
        .gap {
            height: 20px;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background-color: lightblue; /* Light blue background */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            opacity: 0.9; /* Adjust opacity as needed */
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="date"],
        select,
        input[type="number"],
        input[type="file"] {
            width: calc(100% - 10px);
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg fill="#666666" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px top 50%;
            background-size: 20px;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        select:focus,
        input[type="number"]:focus,
        input[type="file"]:focus {
            border-color: #555;
        }

        input[type="submit"] {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: block;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #555;
        }

        /* Additional CSS for better styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 16px;
        }

        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group select,
        .form-group input[type="number"],
        .form-group input[type="file"] {
            font-size: 16px;
        }

        .form-group select {
            padding: 10px;
        }

        .form-group input[type="file"] {
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h2><i class="fas fa-user-plus" style="font-size: 30px;"></i> Add Dependency's For Your Ration Card</h2>
        <a href="html/adminsearch.html" class="back-button">Back</a>
    </nav>

    <div class="gap"></div> <!-- Gap between navbar and form -->

    <form name="myform" action="submit_dependency.php" method="post" id="dependencyForm" enctype="multipart/form-data">
        <!-- Display Name and ID from previous page in readonly fields -->

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo $_GET['name']; ?>" readonly>

        <label for="ration_card_id">Ration Card ID:</label>
        <input type="text" id="ration_card_id" name="ration_card_id" value="<?php echo isset($_GET['ration_card_id']) ? $_GET['ration_card_id'] : ''; ?>" readonly>

        <!-- Dependency details -->
        <label for="dname">Dependency Name:</label>
        <input type="text" id="dname" name="dname" required>

        <label for="drelationship">Relationship:</label>
        <select id="drelationship" name="drelationship" required>
            <option value="">Select Relationship</option>
            <option value="Parent">Parent</option>
            <option value="Spouse">Spouse</option>
            <option value="Child">Child</option>
            <!-- Add more options if needed -->
        </select>

        <label for="dgender">Gender:</label>
        <select id="dgender" name="dgender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
            <!-- Add more options if needed -->
        </select>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required>

        <label for="age">Age:</label>
        <input type="text" id="age" name="age" required>

        <label for="image">Image:</label>
        <input type="file" id="image" name="image" accept="image/*" required>

        <input type="submit" onclick="return logincheck();" value="Submit">
    </form>


    <script>
        function logincheck() {
            var dname = document.myform.dname.value;
            var age = document.myform.age.value;
           
            if(dname == "") {
                alert("Please Enter Dependency Name");
                document.myform.dname.focus();
                return false;
            } else {
                // Allow only letters and spaces
                var lettersAndSpaces = /^[a-zA-Z\s]+$/;
                if(!dname.match(lettersAndSpaces)) {
                    alert("Dependency Name Should Contain Only Letters and Spaces!");
                    document.myform.dname.focus();
                    return false;
                }
            }
            
            if(age == "") {
                alert("Please Enter Your Age");
                document.myform.age.focus();
                return false;
            } else {
                // Allow digits only, and between 1 and 3 digits
                var numericExpression = /^[0-9]{1,3}$/;
                if(!age.match(numericExpression)) {
                    alert("Age Should Be a Number Between 1 and 3 Digits!");
                    document.myform.age.focus();
                    return false;
                }
            }
        }
    </script>
</body>
</html>
