<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #FCF6F5;
        }

        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            border: 2px solid #4CAF50;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }

        th {
            color: white;
            font-weight: bold;
            height: 40px;
            background-color: #990011;
            opacity: 0.6;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: lightcyan;
        }

        tr:hover td {
            background-color: #A5D7A7;
            color: black;
        }

        a.button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background-color: #990011;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        a.button:hover {
            background-color: lightcyan;
            color: black;
            
        }

        /* Navbar styles */
        .navbar {
            background-color: #6FBF72;
            overflow: hidden;
            height: 80px; /* Adjusted height */
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        .navbar h2 {
            color: #fff;
            margin: 0;
            margin-left: 37%;
        }



    </style>
</head>
<body>
    <div class="navbar">
        <h2>RATION CARD USERS INFORMATION</h2>
        <a href="html/view.html" class="button">Back</a>
    </div>

    <?php
    $con = mysqli_connect("localhost", "root", "", "ss");
    $records = mysqli_query($con, "SELECT * FROM app");
    ?>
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
            <th>STATUS</th>
            <th>DATE</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_array($records)) {
            echo "<tr>
                <td>".$row['9']."</td>
                <td>".$row['0']."</td>
                <td>".$row['1']."</td>
                <td>".$row['2']."</td>
                <td>".$row['3']."</td>
                <td>".$row['4']."</td>
                <td>".$row['5']."</td>
                <td>".$row['6']."</td>
                <td>".$row['7']."</td>
                <td>".$row['8']."</td>
                <td>".$row['10']."</td>
                <td>".$row['11']."</td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
