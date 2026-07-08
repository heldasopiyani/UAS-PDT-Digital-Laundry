<?php
include "koneksi.php";

$jml_pelanggan = pg_fetch_result(
pg_query($conn,"SELECT COUNT(*) FROM pelanggan"),0);

$jml_transaksi = pg_fetch_result(
pg_query($conn,"SELECT COUNT(*) FROM transaksi"),0);

$jml_layanan = pg_fetch_result(
pg_query($conn,"SELECT COUNT(*) FROM layanan"),0);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Laundry</title>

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
    background:linear-gradient(
        180deg,
        #F8BBD0,
        #CDB4DB
    );
    position:fixed;
    color:white;
    padding:25px;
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
    transition:0.3s;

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
    margin-bottom:30px;
    box-shadow:
    0 10px 25px rgba(0,0,0,0.08);

}


.header h1{

    color:#6D597A;

}


.header p{

    color:#888;

}



.cards{

    display:flex;
    gap:25px;

}


.card{

    width:250px;
    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:
    0 10px 25px rgba(0,0,0,0.08);

    transition:0.3s;

}


.card:hover{

    transform:translateY(-8px);

}



.card h2{

    color:#B56576;
    font-size:42px;

}


.card p{

    margin-top:10px;
    color:#777;

}


.icon{

    font-size:40px;
    margin-bottom:10px;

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

<a href="monitoring.php">
📌 Monitoring
</a>

<a href="laporan.php">
📊 Laporan
</a>

</div>

</div>



<div class="content">


<div class="header">

<h1>
Dashboard Laundry
</h1>

<p>
Sistem Informasi Multi Branch Laundry
</p>

</div>



<div class="cards">


<div class="card">

<div class="icon">👥</div>

<h2>
<?= $jml_pelanggan ?>
</h2>

<p>
Total Pelanggan
</p>

</div>



<div class="card">

<div class="icon">🧺</div>

<h2>
<?= $jml_transaksi ?>
</h2>

<p>
Total Transaksi
</p>

</div>



<div class="card">

<div class="icon">⭐</div>

<h2>
<?= $jml_layanan ?>
</h2>

<p>
Jenis Layanan
</p>

</div>


</div>

</div>


</body>
</html>