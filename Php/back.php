<html>
<head>
<style>


body{
  background-color:lightpink;
}
<body>                                                                                   

              
</style>
</head>

<center><h2><font color=red>
APPLICATION DETAILS<hr color=crayn>
<?php


    $con=mysqli_connect("localhost","root","","ss");

    $records=mysqli_query($con, "select * from app");

?>
                                                                     
<table border=2>
<tr><th><ID></th><th>NAME</th><th>DOB</th><th>FATHER'S NAME</th><th>MOTHER'S NAME</th><th>GENDER</th><th>ADDRESS</th><th>CONTACT NO</th><th>AREA</th><th>WARD   NO</th><th>RATION CARD ID</th>
</tr>

<?php

    while($row=mysqli_fetch_array($records))
    {
       echo"<tr><td>".$row[0]."</td><td>".$row[1]."</td><td>".$row[2]."</td><td>".$row[3]."</td><td>".$row[4]."</td><td>".$row[5]."</td><td>".$row[6]."</td><td>".$row[7]."</td><td>".$row[8]."</td><td>".$row[9]."</td></tr>";
    }

?>
</table><br><br>
<a href="html/main.html">HOME</a>
</body>
</html>