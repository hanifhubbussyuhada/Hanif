<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Program Total Pembayaran & Diskon</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}

body{
    background:linear-gradient(135deg,#4facfe,#00f2fe);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.container{
    width:450px;
    background:#fff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 15px 35px rgba(0,0,0,0.25);
}

h2{
    text-align:center;
    color:#2c3e50;
    margin-bottom:10px;
}

.subtitle{
    text-align:center;
    color:#777;
    margin-bottom:25px;
    font-size:15px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#444;
}

input[type=number]{
    width:100%;
    padding:12px;
    border:2px solid #ddd;
    border-radius:10px;
    font-size:16px;
    transition:0.3s;
}

input[type=number]:focus{
    outline:none;
    border-color:#3498db;
    box-shadow:0 0 8px rgba(52,152,219,.3);
}

button{
    width:100%;
    margin-top:20px;
    padding:13px;
    border:none;
    border-radius:10px;
    background:#3498db;
    color:white;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#2980b9;
    transform:translateY(-2px);
}

.hasil{
    margin-top:25px;
    background:#f8f9fa;
    border-left:6px solid #3498db;
    border-radius:10px;
    padding:18px;
}

.hasil h3{
    text-align:center;
    color:#2c3e50;
    margin-bottom:15px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table td{
    padding:10px 5px;
    border-bottom:1px solid #ddd;
}

table td:last-child{
    text-align:right;
    font-weight:bold;
}

.total{
    color:#27ae60;
    font-size:18px;
}

.footer{
    text-align:center;
    margin-top:20px;
    color:#888;
    font-size:13px;
}
</style>

</head>
<body>

<div class="container">

<h2>🛒 Total Pembayaran & Diskon</h2>
<p class="subtitle">
Masukkan jumlah belanja untuk mengetahui diskon dan total pembayaran.
</p>

<form method="POST">

<label>Total Belanja (Rp)</label>

<input
type="number"
name="belanja"
placeholder="Contoh : 250000"
required>

<button type="submit" name="hitung">
Hitung Sekarang
</button>

</form>

<?php

if(isset($_POST['hitung'])){

    $belanja = $_POST['belanja'];

    // Menentukan diskon
    if($belanja >= 500000){
        $diskon = 20;
    }
    elseif($belanja >= 300000){
        $diskon = 15;
    }
    elseif($belanja >= 100000){
        $diskon = 10;
    }
    else{
        $diskon = 0;
    }

    $potongan = $belanja * $diskon / 100;
    $total = $belanja - $potongan;

?>

<div class="hasil">

<h3>Hasil Perhitungan</h3>

<table>

<tr>
<td>Total Belanja</td>
<td>Rp <?= number_format($belanja,0,",","."); ?></td>
</tr>

<tr>
<td>Diskon</td>
<td><?= $diskon; ?>%</td>
</tr>

<tr>
<td>Potongan Harga</td>
<td>Rp <?= number_format($potongan,0,",","."); ?></td>
</tr>

<tr>
<td><strong>Total Pembayaran</strong></td>
<td class="total">
Rp <?= number_format($total,0,",","."); ?>
</td>
</tr>

</table>

</div>

<?php } ?>

<div class="footer">
© <?= date("Y"); ?> | Program Algoritma & Pemrograman PHP
</div>

</div>

</body>
</html>