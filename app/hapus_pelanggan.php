<?php

include "koneksi.php";


$id = $_GET['id'];


pg_query($conn,
"DELETE FROM pelanggan 
 WHERE id_pelanggan='$id'"
);


header("location:pelanggan.php");


?>