<?php

include "koneksi.php";


if(isset($_POST['update'])){

$id = $_POST['id_transaksi'];

$status = $_POST['status'];


pg_query($conn,
"UPDATE transaksi 
SET status='$status'
WHERE id_transaksi='$id'"
);

}



$data = pg_query($conn,
"
SELECT 
transaksi.id_transaksi,
pelanggan.nama,
transaksi.tanggal,
transaksi.status

FROM transaksi

JOIN pelanggan
ON transaksi.id_pelanggan =
pelanggan.id_pelanggan

ORDER BY id_transaksi DESC
"
);


?>


<!DOCTYPE html>
<html>

<head>

<title>Monitoring Laundry</title>


<style>

*{

margin:0;

padding:0;

box-sizing:border-box;

font-family:'Segoe UI';

}


body{

background:#FFF7F3;

}



.sidebar{

width:240px;

height:100vh;

position:fixed;

padding:25px;

background:linear-gradient(
180deg,#F8BBD0,#CDB4DB
);

color:white;

}



.logo{

font-size:25px;

font-weight:bold;

margin-bottom:40px;

}



.menu a{

display:block;

color:white;

text-decoration:none;

padding:13px;

border-radius:15px;

margin-bottom:12px;

}


.menu a:hover{

background:white;

color:#B56576;

}



.content{

margin-left:260px;

padding:30px;

}



.card{

background:white;

padding:30px;

border-radius:25px;

box-shadow:
0 10px 25px rgba(0,0,0,.08);

}



h1{

color:#6D597A;

}



table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}



th{

background:#CDB4DB;

color:white;

padding:15px;

}


td{

padding:15px;

text-align:center;

}



select{

padding:10px;

border-radius:10px;

border:1px solid #ddd;

}


button{

background:#F8BBD0;

border:none;

padding:10px 20px;

border-radius:10px;

color:white;

}


</style>

</head>



<body>


<div class="sidebar">


<div class="logo">

🧺 LaundryKu

</div>


<div class="menu">

<a href="index.php">🏠 Dashboard</a>

<a href="pelanggan.php">👤 Pelanggan</a>

<a href="transaksi.php">🧾 Transaksi</a>

<a href="monitoring.php">📌 Monitoring</a>

<a href="laporan.php">📊 Laporan</a>


</div>


</div>




<div class="content">


<div class="card">


<h1>

Monitoring Status Cucian

</h1>



<table>


<tr>

<th>ID</th>

<th>Pelanggan</th>

<th>Tanggal</th>

<th>Status</th>

<th>Update</th>

</tr>



<?php while($row=pg_fetch_assoc($data)){ ?>


<tr>


<td>

<?= $row['id_transaksi'] ?>

</td>



<td>

<?= $row['nama'] ?>

</td>


<td>

<?= $row['tanggal'] ?>

</td>


<td>

<?= $row['status'] ?>

</td>



<td>


<form method="POST">


<input 
type="hidden"
name="id_transaksi"
value="<?= $row['id_transaksi'] ?>">


<select name="status">

<option>Diproses</option>

<option>Dicuci</option>

<option>Selesai</option>

<option>Diambil</option>

</select>



<button name="update">

Update

</button>


</form>


</td>



</tr>


<?php } ?>


</table>


</div>

</div>


</body>
</html>