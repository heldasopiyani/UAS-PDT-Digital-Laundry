<?php

include "koneksi.php";


if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];


    pg_query($conn,
    "INSERT INTO pelanggan
    (nama, alamat, no_hp)
    VALUES
    ('$nama','$alamat','$no_hp')"
    );


    header("location:pelanggan.php");

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Tambah Pelanggan</title>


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



.card{

    width:500px;

    background:white;

    padding:35px;

    border-radius:25px;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.08);

}


h1{

    color:#6D597A;

    margin-bottom:25px;

}



label{

    color:#555;

}



input{

    width:100%;

    padding:13px;

    margin-top:8px;

    margin-bottom:20px;

    border-radius:15px;

    border:1px solid #ddd;

}



button{

    background:#F8BBD0;

    color:white;

    border:none;

    padding:13px 25px;

    border-radius:15px;

    cursor:pointer;

}



button:hover{

    background:#B56576;

}



.back{

    margin-left:15px;

    text-decoration:none;

    color:#B56576;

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


<div class="card">


<h1>
Tambah Pelanggan
</h1>


<form method="POST">


<label>
Nama Pelanggan
</label>

<input 
type="text" 
name="nama"
placeholder="Masukkan nama"
required>



<label>
Alamat
</label>


<input 
type="text" 
name="alamat"
placeholder="Masukkan alamat"
required>



<label>
No HP
</label>


<input 
type="text" 
name="no_hp"
placeholder="Masukkan nomor HP"
required>



<button name="simpan">

💾 Simpan

</button>


<a class="back" href="pelanggan.php">

Kembali

</a>



</form>


</div>


</div>


</body>


</html>