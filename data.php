<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi</title>
    <style>
        table {
            border-collapse: collapse; /* Ensures a single border between cells */
            width: 100%; /* Optional: makes table width responsive */
        }
        th, td {
            border: 1px solid black; /* Single border for each cell */
            padding: 8px;
            text-align: left; /* Aligns the text to the left */
        }
        th {
            background-color: #f2f2f2; /* Optional: adds a background color for headers */
        }
    </style>
</head>
<body>
    <h1>Data Transaksi</h1>
    <table>
       <tr>
        <th>#</th>
        <th>Nomor Transaksi</th>
        <th>Tanggal</th>
        <th>Nama Produk</th>
        <th>Harga Satuan</th>
        <th>Jumlah</th>
        <th>Total</th>
       </tr>
       <?php
       include('koneksi.php');

       $sql="SELECT * FROM transaksi JOIN produk ON transaksi.kode_produk=produk.kode_produk";
       $stmt=$conn->prepare($sql);
       $stmt->execute();
       $result=$stmt->get_result();
       $nomor = 1;
       while($transaksi=$result->fetch_object()){
        $total="Rp".number_format($transaksi->total,2,',','.');
        $harga="Rp".number_format($transaksi->harga,2,',','.');
        
        echo "<tr>";
        echo "<td>$nomor</td>";
        echo "<td>$transaksi->nomor</td>";
        echo "<td>$transaksi->tanggal</td>";
        echo "<td>$transaksi->nama_produk</td>";
        echo "<td>$harga</td>";
        echo "<td>$transaksi->jumlah</td>";  
        echo "</tr>";
        $nomor++;
       }
       ?>
    </table>
</body>
</html>
