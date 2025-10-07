<!DOCTYPE html>
<html>
<head>
    <title>Form Daftar Tamu</title>
</head>
<body>
    <h2>Input Daftar Tamu</h2>
    <form action="/hasilTamu" method="post">
        @csrf 
        <label>Nama:</label>
        <input type="text" name="nama"><br><br>

        <label>Umur:</label>
        <input type="number" name="umur"><br><br>

        <label>Alamat:</label>
        <textarea name="alamat"></textarea><br><br>
        <label>Durasi menginap:</label>
        <input type="text" name="durasi"><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>