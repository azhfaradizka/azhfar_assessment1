<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=h, initial-scale=1.0">
    <title>Document</title>
    <style>
        h1{
            text-align: center;
            background-color: black;
            color: orange;
            padding: 60px;
        }

        h2 {
            color: orange;  
        }
    </style>
</head>
<body>
    <h1>Selamat Datang di SmartFlood Bandung – Sistem Peringatan Dini Banjir
Berbasis IoT</h1>

<form action="/hasilsensor" method="POST">
    @csrf
    <h2>Pilih Lokasi Sensor</h2>
    <select name="lokasi">
        <option value="dayeuhkolot">Dayeuhkolot</option>
        <option value="baleendah">Baleendah</option>
        <option value="majalaya">Majalaya</option>
    </select> <br><br>

    <label>Ketinggian Air:</label>
    <input type="number" name="air"><br><br>
    
    <label>Curah Hujan:</label>
    <input type="number" name="hujan"><br><br>
    
    <label>Kelembapan Tanah:</label>
    <input type="number" name="tanah"><br><br>
    
    <button type="submit">Kirim</button>
</form>
</body>
</html>