<?
    include 'connect.php';

    $ID = $_POST['ID_dop'];
    $sql = "DELETE FROM projectss WHERE id='$ID'";
    $query = mysqli_query($mysql, $sql);  

    header("Location: index.php");
?> 