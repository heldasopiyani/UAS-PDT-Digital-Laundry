<?php

include "koneksi.php";


$data = pg_query($conn,
"
SELECT
transaksi.id_transaksi,
pelanggan.nama,
transaksi.tanggal,
transaksi.total,
transaksi.status

FROM transaksi

JOIN pelanggan
ON transaksi.id_pelanggan =
pelanggan.id_pelanggan

ORDER BY transaksi.tanggal DESC
"
);


$total = pg_fetch_result(
pg_query($conn,
"SELECT SUM(total) FROM transaksi"
),0);


?>


<!DOCTYPE html>
<html>

<head>

<title>Laporan Laundry</title>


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

margin-bottom:25px;

}



h1{

color:#6D597A;

}



.total{

font-size:30px;

color:#B56576;

margin-top:10px;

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



tr:hover{

background:#FFF0F5;

}



</style>


</head>


<body>



<div class="sidebar">


<div class="logo">

🧺 LaundryKu

</div>


<div class="menu">


<a href="index.php">
🏠 Dashboard
</a>


<a href="pelanggan.php">
👤 Pelanggan
</a>


<a href="transaksi.php">
🧾 Transaksi
</a>


<a href="monitoring.php">
📌 Monitoring
</a>


<a href="laporan.php">
📊 Laporan
</a>


</div>


</div>





<div class="content">



<div class="card">


<h1>

Total Pendapatan

</h1>


<div class="total">

Rp <?= $total ?>

</div>



</div>






<div class="card">


<h1>

Laporan Transaksi Laundry

</h1>


<table>


<tr>

<th>ID</th>

<th>Pelanggan</th>

<th>Tanggal</th>

<th>Total</th>

<th>Status</th>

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

Rp <?= $row['total'] ?>

</td>



<td>

<?= $row['status'] ?>

</td>



</tr>



<?php } ?>



</table>



</div>


</div>



</body>

</html>