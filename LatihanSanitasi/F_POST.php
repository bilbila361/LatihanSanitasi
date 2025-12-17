<!DOCTYPE html>
<html>
<head>
    <title>Form Data (POST)</title>
</head>
<body>

<h2>Form Input Data Mahasiswa - POST</h2>
<form action="proses_post.php" method="POST">
    NIM: <input type="text" name="nim"><br><br>
    Nama: <input type="text" name="nama"><br><br>
    Tempat Lahir: <input type="text" name="tempat_lahir"><br><br>
    Tanggal Lahir: <input type="date" name="tanggal_lahir"><br><br>
    Alamat: <br>
    <input type="textera" name="alamat" rows="4" cols="30"></textera><br><br>
    
    Kota:
    <select name="kota">
        <option value="Semarang">Semarang</option>
        <option value="Solo">Solo</option>
        <option value="Salatiga">Salatiga</option>
        <option value="Kudus">Kudus</option>
        <option value="Pekalongan">Pekalongan</option>
    </select><br><br>
    
    Jenis Kelamin:
    <input type="radio" name="JK" value="Laki-laki"> Laki-laki
    <input type="radio" name="JK" value="Perempuan"> Perempuan<br><br>
    Email: <input type="email" name="email"><br><br>
     <input type="submit" value="Kirim">
</form>
</body>
</html>