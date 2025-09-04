<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset>
    <legend>
        Biodata siswa 
    </legend>
    <form action="" method="post">
        <label for="">Nama</label>
        <input type="text" name="nama" id="">
        <br>
        <label for="">Kelas</label>
        <input type="text" name ="kelas" id="">
        <br>
        <label for="">Jenis Kelamin </label>
        <input type="radio" name ="jk" value="laki-laki" id=""> laki-laki
        <input type="radio" name ="jk" value="perempuan" id=""> perempuan
        <br>
        <label for="">tanggal lahir</label>
        <input type="date" name ="tgl" id="">
        <br>
        <label for="">agama</label>
        <select name="agama" id="">
         <option value = "islam">ISLAM</option>
         <option value = "kristen">KRISTEN</option>
         <option value = "hindu">HINDU</option>
         <option value = "buddha"> BUDDHA </option>

</select>
     <br>
     <input type="submit" value="submit">
    </form>
     </fieldset>
     <?php
     class biodata
     {
        public $nama;
        public $kelas;
        public $jk;
        public $tgl;
        public $agama;

        public function __construct($nama,$kelas,$jk,$tgl,$agama)
        {
            $this->nama = $nama;
            $this->kelas = $kelas;
            $this->jk = $jk;
            $this->tgl = $tgl;
            $this->agama = $agama;
        }

        public function nama()
        {
            return $this->nama;
        }
        public function kelas()
        {
            return $this->kelas;
        }
        public function jk()
        {
            return $this->jk;
        }
        public function tgl()
        {
            return $this->tgl;
        }
        public function agama()
        {
            return $this->agama;
        }
     }

       if($_SERVER['REQUEST_METHOD'] == "POST"){
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $jk = $_POST['jk'];
        $tgl = $_POST['tgl'];
        $agama = $_POST['agama'];

        $biodata = new biodata($nama,$kelas,$jk,$tgl,$agama);
        echo "<br>";
        echo "nama : " . $biodata->nama();
        echo "<br>";
        echo "kelas : " . $biodata->kelas();
        echo "<br>";
        echo "jenis kelamin : " . $biodata->jk();
        echo "<br>";
        echo "tanggal lahir : " . $biodata->tgl();
        echo "<br>";
        echo "agama : " . $biodata->agama();
       }
     ?>

</body>
</html>