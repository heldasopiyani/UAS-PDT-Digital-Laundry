<?php
include "koneksi.php";

$data = pg_query($conn,"SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Pelanggan</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#FFF7F3;
}


/* SIDEBAR */

.sidebar{
    width:240px;
    height:100vh;
    position:fixed;
    padding:25px;

    background:linear-gradient(
        180deg,
        #F8BBD0,
        #CDB4DB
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
    margin-bottom:12px;

    border-radius:15px;

}


.menu a:hover{

    background:white;
    color:#B56576;

}



/* CONTENT */


.content{

    margin-left:260px;
    padding:30px;

}


.header{

    background:white;

    padding:25px;

    border-radius:25px;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.08);

    margin-bottom:30px;

}


.header h1{

    color:#6D597A;

}



.btn{

    background:#F8BBD0;

    color:white;

    padding:12px 20px;

    border-radius:15px;

    text-decoration:none;

}



table{

    margin-top:25px;

    width:100%;

    border-collapse:collapse;

    background:white;

    border-radius:20px;

    overflow:hidden;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.08);

}



th{

    background:#CDB4DB;

    color:white;

    padding:15px;

}



td{

    padding:15px;

    text-align:center;

    color:#555;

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
👤 Data Pelanggan
</a>

<a href="transaksi.php">
🧾 Transaksi
</a>

<a href="laporan.php">
📊 Laporan
</a>


</div>

</div>





<div class="content">


<div class="header">

<h1>
Data Pelanggan
</h1>

<p>
Daftar pelanggan laundry
</p>

</div>


<a class="btn" href="tambah_pelanggan.php">

+ Tambah Pelanggan

</a>



<table>


<tr>

<th>ID</th>

<th>Nama</th>

<th>Alamat</th>

<th>No HP</th>

<th>Aksi</th>

</tr>



<?php while($row = pg_fetch_assoc($data)){ ?>


<tr>

<td>
<?= $row['id_pelanggan'] ?>
</td>


<td>
<?= $row['nama'] ?>
</td>


<td>
<?= $row['alamat'] ?>
</td>


<td>
<?= $row['no_hp'] ?>
</td>


<td>

<a 
onclick="return confirm('Hapus data ini?')"

href="hapus_pelanggan.php?id=<?= $row['id_pelanggan'] ?>">

<a href="edit_pelanggan.php?id=<?= $row['id_pelanggan'] ?>">

✏️ 

</a>

|
🗑️ 

</a>

</td>


</tr>


<?php } ?>



</table>


</div>



</body>
</html>