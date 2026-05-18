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
            background-color: #B7FDC8;
        }

        /* Header styles */
        .header {
            background-color: #BFD0C3;
            color: #fff;
            text-align: center;
            padding: 20px 0;
        }

        /* Navigation styles */
        nav {
            text-align: right; /* Align the navigation to the right */
            padding: 10px 20px;
            background-color: #555;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            margin-right: 20px;
        }

        /* Container styles */
        .container {
            max-width: 950px;
            margin: 80px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color:blue;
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

        .status-panel {
            margin-top: 22px;
            padding: 18px;
            border-radius: 10px;
            background: #f8fafc;
            border-left: 6px solid #333;
        }

        .status-panel h2 {
            margin: 0 0 12px;
            color: #1f2933;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            color: white;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .badge-new {
            background: #2563eb;
        }

        .badge-active {
            background: #15803d;
        }

        .badge-cancel {
            background: #b91c1c;
        }

        .badge-progress {
            background: #b7791f;
        }

        .timeline {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 12px;
        }

        .timeline-step {
            background: white;
            border: 1px solid #d5dce3;
            border-radius: 8px;
            padding: 14px;
            min-height: 90px;
        }

        .timeline-step.active {
            border-color: #15803d;
            box-shadow: 0 0 0 2px rgba(21, 128, 61, 0.12);
        }

        .timeline-step strong {
            display: block;
            margin-bottom: 8px;
        }

        /* Form styles */
        form {
            text-align: center;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #555;
        }

        /* Additional CSS for error message */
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
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-search"></i> Search Ration Card</h1>
    </div>

    <nav>
        <a href="html/request.html"><i class="fas fa-arrow-left"></i> BACK</a>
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
                        echo "<table>";
                        echo "<tr><th>RATION CARD ID</th><th>NAME</th><th>DOB</th><th>FATHER'S NAME</th><th>MOTHER'S NAME</th><th>GENDER</th><th>ADDRESS</th><th>CONTACT NO</th><th>AREA</th><th>WARD NO</th><th>STATUS</th></tr>";

                        $trackerHtml = "";
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status = app_value($row, 'status');
                            $statusKey = strtolower(trim($status));
                            $badgeClass = 'badge-progress';
                            $message = 'Your application is being reviewed by the admin.';

                            if ($statusKey === 'new') {
                                $badgeClass = 'badge-new';
                                $message = 'Your application has been submitted and is waiting for admin verification.';
                            } elseif ($statusKey === 'active') {
                                $badgeClass = 'badge-active';
                                $message = 'Your ration card application has been approved and activated.';
                            } elseif ($statusKey === 'cancel') {
                                $badgeClass = 'badge-cancel';
                                $message = 'Your application has been cancelled by the admin. Please contact the office for correction or re-application.';
                            }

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


                            echo "</tr>";
                            $trackerHtml = "<div class='status-panel'>";
                            $trackerHtml .= "<h2>Application Status Tracker</h2>";
                            $trackerHtml .= "<span class='status-badge ".$badgeClass."'>".$status."</span>";
                            $trackerHtml .= "<p>".$message."</p>";
                            $trackerHtml .= "<div class='timeline'>";
                            $trackerHtml .= "<div class='timeline-step active'><strong>Submitted</strong><span>Application received with ration card ID.</span></div>";
                            $trackerHtml .= "<div class='timeline-step ".(($statusKey === 'new' || $statusKey === 'in progress') ? 'active' : '')."'><strong>Verification</strong><span>Admin checks applicant details.</span></div>";
                            $trackerHtml .= "<div class='timeline-step ".(($statusKey === 'active' || $statusKey === 'cancel') ? 'active' : '')."'><strong>Final Status</strong><span>Application is marked Active or Cancel.</span></div>";
                            $trackerHtml .= "</div>";
                            $trackerHtml .= "</div>";
                        }
                        echo "</table>";
                        echo $trackerHtml;
                    } else {
                        echo "<div class='error-message'>Records not found for ID: $id</div>";
                        
                    }
		    
                    mysqli_close($con);
                ?>
            </div>
        </div>
	
    </div>
</body>
</html>
