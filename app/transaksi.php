<?php
include "koneksi.php";


if(isset($_POST['simpan'])){

    $id_pelanggan = $_POST['id_pelanggan'];
    $total = $_POST['total'];
    $status = $_POST['status'];


    pg_query($conn,
    "INSERT INTO transaksi
    (id_pelanggan,id_cabang,total,status)
    VALUES
    ('$id_pelanggan',1,'$total','$status')"
    );


    header("location:transaksi.php");
}



$pelanggan = pg_query($conn,
"SELECT * FROM pelanggan"
);



$transaksi = pg_query($conn,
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

ORDER BY id_transaksi DESC
"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Transaksi Laundry</title>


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



input,select{

width:100%;

padding:12px;

border-radius:15px;

border:1px solid #ddd;

margin-bottom:15px;

}


button{

background:#F8BBD0;

border:none;

padding:12px 25px;

border-radius:15px;

color:white;

}


table{

width:100%;

border-collapse:collapse;

}


th{

background:#CDB4DB;

color:white;

padding:12px;

}


td{

text-align:center;

padding:12px;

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

<a href="laporan.php">📊 Laporan</a>


</div>

</div>





<div class="content">


<div class="card">


<h1>Tambah Transaksi</h1>

<br>


<form method="POST">


<select name="id_pelanggan">

<?php while($p=pg_fetch_assoc($pelanggan)){ ?>

<option value="<?= $p['id_pelanggan'] ?>">

<?= $p['nama'] ?>

</option>

<?php } ?>


</select>



<input 
type="number"
name="total"
placeholder="Total pembayaran">


<select name="status">

<option>
Diproses
</option>


<option>
Dicuci
</option>


<option>
Selesai
</option>


<option>
Diambil
</option>


</select>


<button name="simpan">

💾 Simpan

</button>


</form>


</div>





<div class="card">


<h1>Data Transaksi</h1>

<br>


<table>


<tr>

<th>ID</th>

<th>Pelanggan</th>

<th>Tanggal</th>

<th>Total</th>

<th>Status</th>

</tr>



<?php while($t=pg_fetch_assoc($transaksi)){ ?>

<tr>


<td>
<?= $t['id_transaksi'] ?>
</td>


<td>
<?= $t['nama'] ?>
</td>


<td>
<?= $t['tanggal'] ?>
</td>


<td>
Rp <?= $t['total'] ?>
</td>


<td>
<?= $t['status'] ?>
</td>


</tr>


<?php } ?>


</table>


</div>



</div>



</body>
</html>