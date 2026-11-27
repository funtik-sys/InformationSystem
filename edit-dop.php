<?
    include 'connect.php';

    $ID = $_POST['ID_dop'];
    $name = $_POST['name']; 
    $foreman_id = $_POST['foreman_id'];
    $address = $_POST['address'];
    $sdate = $_POST['start_date'];
    $edate = $_POST['end_date'];

    $sql = "UPDATE projectss SET user_id='$foreman_id', name='$name', address='$address', start_date='$sdate', end_date='$edate' WHERE id='$ID'";
    $query = mysqli_query($mysql, $sql);

    header("Location: index.php");
?> 