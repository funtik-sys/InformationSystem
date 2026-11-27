<?
    include 'connect.php';

    $name = $_POST['name'];
    $user_id = $_POST['foreman_id'];
    $address = $_POST['address'];
    $date_start = $_POST['start_date'];
    $date_end = $_POST['end_date'];

    $sql = "INSERT INTO projectss (user_id, name, address, start_date, end_date) VALUES ('$user_id','$name','$address','$date_start','$date_end')";
    $query = mysqli_query($mysql, $sql);  

    header("Location: index.php");
?> 