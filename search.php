<?php

include 'db.php';

$search = $_GET['search'];

$query = "SELECT * FROM jobs
WHERE title LIKE '%$search%'";

$result = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result)){

echo $row['title']."<br>";
}
?>