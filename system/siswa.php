
<?php

if ($_GET[module]=='siswa'){ 

  echo "<div class='panel-heading'>
                Manajemen Data Mahasiswa
                </div>
                <div class='panel-body'>";
  echo "<input  class=button-submit type=button value='Tambah Mahasiswa' 
          onclick=\"window.location.href='media.php?module=tambahsiswa';\">

          <table id='data' class='display' width=100% cellpadding=0>
              <thead>
                <tr>
                  <th class='data' width=20px>No</th>
                  <th class='data'>NISN</th>
                  <th class='data'>Nama Mahasiswa</th>
                  <th class='data nosorting' width=130px>Action</th>
                </tr>
              </thead>
              <tbody>";
                    $sql = mysql_query("SELECT * FROM siswa ORDER BY nisn_siswa ASC");
                    $no = 1;
                    while ($r=mysql_fetch_array($sql)){
          
                       echo "<tr class='data'><td class='data'>$no</td>
            <td class='data'>$r[nisn_siswa]</td>
            <td class='data'>$r[nm_siswa]</td>
            <td class='data' align=center><a class=button-action href=media.php?module=editsiswa&id=$r[id_siswa]>Edit</a> | 
                     <a class=button-hapus href=media.php?module=hapussiswa&id=$r[id_siswa] onClick=\"return confirm('Anda yakin menghapus $r[nm_siswa]?')\">Hapus</a> 
                     
            </td>
          </tr>";
          $no++;
        }
        
        echo "</tbody></table>";
    echo "</div>";
  
}elseif($_GET[module]=='tambahsiswa'){
  echo "<div class='panel-heading'>
                Tambah Mahasiswa
                </div>
                <div class='panel-bod'>";

echo " <form name='myform' method=POST action='media.php?module=aksitambahsiswa' onSubmit='return validasi_sis()' enctype='multipart/form-data'>
          <div class='row'>
              <div class='col-lg-6'>
                    <table>
                      <tr><td>NISN Mahasiswa</td><td> : <input class=field type=text name='nisn' maxlength='10' placeholder='Masukan NISN Mahasiswa' onkeypress='return hanyaAngka(event)'></td></tr>
                      <tr><td>Nama Mahasiswa</td><td> : <input class=field type=text name='nama' maxlength='30' placeholder='Masukan Nama Mahasiswa'></td></tr>

                      <tr><td></td><td>: <img id=preview src=../images/camera.png width=100px></td></tr>
                      <tr><td>Foto Mahasiswa</td><td> : <input type=file id=fupload name=fupload class=input accept='.jpg, .png'  onchange=tampilkanPreview(this,'preview') /></td></tr>
                      <tr><td></td><td style='color:red'>*File tipe jpg or png</td></tr>
                     
                      <tr><td>Jenis Kelamin</td><td> : <input type=radio name=jenis value='L' checked>Laki-Laki
                                                      <input type=radio name=jenis value='P'>Perempuan</td></tr>
                      <tr><td>No Telp</td><td> : <input class=field type=text name=telepon maxlength=12 onkeypress='return hanyaAngka(event)' placeholder='Ex. 08xxxxxxxx'></td></tr>
                        
                      <tr><td>Tempat Lahir</td><td> : <input class=field type=text name='tempat_lahir'></td></tr>

                      <tr><td>Tanggal Lahir</td><td> : <input class=field type=text readonly id='tanggal_siswa' name=tgl_siswa></td></tr>
                      
                      <tr><td valign=top>Alamat</td><td>: <textarea class=field name=alamat rows=5></textarea></td></tr>

                      
                      
                    </table>  
              </div>

              <div class='col-lg-4'>
                    
                </div>
            </div>

              <table width=100% cellpadding=0>
                    <tr><td colspan=2><input class=button-submit type=submit value=Simpan>
                            <input type=button class=button-exit value=Batal onclick=self.history.back()></td></tr>
              </table>
              </form></div>";
      
}elseif($_GET[module]=='aksitambahsiswa'){
  $nisn = $_POST[nisn];
  $pass_n = substr($_POST[nisn], 4,6);
  $pass_a = substr($_POST[nama], 0,2);
  $nama = $_POST[nama];
  $file_size  = $_FILES[fupload][size];
  $max_size = 1000000; // 1MB
  $lokasi_file = $_FILES[fupload][tmp_name];
  $nama_f   = $_FILES[fupload][name];

  $acak      = "SMKN2-";
  $nama_file = ($acak.$nisn.substr($nama_f, -4));

  $jenis = $_POST[jenis];
  $tel = $_POST[telepon];
  
  $tempat_lahir = $_POST[tempat_lahir];

  $tgl=$_POST[tgl_siswa];
  
  $alamat = $_POST[alamat];
  

  $eror   = false;
  //type file yang bisa diupload
  $file_type  = array('jpg','png');
  //cari extensi file dengan menggunakan fungsi explode
  $explode  = explode('.',$nama_file);
  $extensi  = $explode[count($explode)-1];

$cekdata = mysql_query("SELECT nisn_siswa from siswa WHERE nisn_siswa='$nisn'");
  if (mysql_num_rows($cekdata)>0) {
    echo "<script> alert('NISN Sudah Ada Didalam Database');window.location='media.php?module=tambahsiswa'</script>\n";
  }else{

if (empty($lokasi_file)) {
      $insert = mysql_query("INSERT INTO siswa(nisn_siswa,
                                                nm_siswa,
                                                jenis_kelamin,
                                                tgl_lahir,
                                                tempat_lhr,
                                             
                                                no_telp,
                                                
                                                alamat)
                                                 
                                              VALUES('$nisn', 
                                                     '$nama',
                                                     '$jenis', 
                                                     '$tgl',
                                                     '$tempat_lahir',
                                                     
                                                     '$tel',
                                                     '$alamat',
                                                     
                                                     
                                                    
                                                     'aktif')");

  }if(!in_array($extensi,$file_type)){
    $eror   = true;
    $pesan .= '- Type file yang anda upload tidak sesuai file harus bertipe jpg atau png<br />';
  }
  if($file_size > $max_size){
    $eror   = true;
    $pesan .= '- Ukuran file melebihi batas maximum<br />';
  }
  //check ukuran file apakah sudah sesuai

  if($eror == true){
    echo "<script> 
            onload = function(){
              alert('$pesan');onclick=self.history.back()
            return false;
            }
          </script>\n";
  }
  else {
    move_uploaded_file($lokasi_file,"../foto_siswa/$nama_file");
      $insert = mysql_query("INSERT INTO siswa(nisn_siswa,
                                                nm_siswa,
                                                foto_siswa,
                                                jenis_kelamin,
                                                tgl_lahir,
                                                tempat_lhr,
                                                
                                                no_telp,
                                                
                                                
                                                alamat)
                                                
                                                 
                                              VALUES('$nisn', 
                                                     '$nama',
                                                     '$nama_file', 
                                                     '$jenis', 
                                                     '$tgl',
                                                     '$tempat_lahir',
                                                    
                                                     '$tel',
                                                    
                                                    
                                                     '$alamat')");
                                                     
                                                     
  
  }
  
    if ($insert) {
      header('location:siswa.html'); 
    }else{
      echo "Data gagal disimpan".mysql_error();
      echo " <input type=button value=Kembali onclick=self.history.back()>";
    }
  }
  
}elseif($_GET[module]=='editsiswa'){
  $edi=mysql_query("SELECT * FROM siswa WHERE id_siswa='$_GET[id]'");
  $ed=mysql_query("SELECT * FROM siswa a
                    JOIN detail_kelas b ON b.id_siswa=a.id_siswa 
                    JOIN kelas c ON c.id_kelas=b.id_kelas WHERE a.id_siswa='$_GET[id]'");
    $r=mysql_fetch_array($edi);
    $u=mysql_fetch_array($ed);
    $stat = substr($u[nm_kelas], 0,3);

    echo "<div class='panel-heading'>
                Edit Siswa
                </div>
                <div class='panel-bod'>";
    echo "<form name='myform' method=POST action='media.php?module=aksieditsiswa' onSubmit='return validasi_sis()' enctype='multipart/form-data'>

          <input type=hidden name=id value='$r[id_siswa]'>
            <div class='row'>
              <div class='col-lg-6'>
                    <table>
                      <tr><td>NISN siswa</td><td> : <input class=field type=text name='nisn' maxlength='10' value='$r[nisn_siswa]' onkeypress='return hanyaAngka(event)'></td></tr>
                      <tr><td>Nama siswa</td><td> : <input class=field type=text name='nama' maxlength='30' value='$r[nm_siswa]'></td></tr>
                      <tr><td></td><td> : <img id=preview src='../foto_siswa/$r[foto_siswa]' width=100 height=50></td></tr>
                      <tr><td>Foto siswa</td><td> : <input type=file name=fupload class=input accept='.jpg, .png'  onchange=tampilkanPreview(this,'preview') ></td></tr>
                      
                      <tr><td></td><td style='color:red'>*File tipe jpg or png</td></tr>
                      <tr><td></td><td> * kosongkan jika tidak ingin diubah</td></tr>";

                        if ($r[jenis_kelamin]=='L'){
                          echo "<tr><td valign='top'>Jenis Kelamin</td>
                                <td> : <input type=radio name='jenis' value='L' checked>Laki-Laki
                                     <input type=radio name='jenis' value='P'> Perempuan</td></tr>";
                        }
                        else{
                          echo "<tr><td valign='top'>Jenis Kelamin</td>
                                <td> : <input type=radio name='jenis' value='L'>Laki-Laki  
                                     <input type=radio name='jenis' value='P' checked>Perempuan</td></tr>";
                        }

                      echo "
                      <tr><td>No Telp</td><td> : <input class=field type=text name=telepon maxlength=12 value='$r[no_telp]' onkeypress='return hanyaAngka(event)'></td></tr>
                   
                     
                    

                      <tr><td>Tempat Lahir</td><td> : <input class=field type=text name='tempat_lahir' value='$r[tempat_lhr]'></td></tr>

                      <tr><td>Tanggal Lahir</td><td> : <input class=field type=text readonly id='tanggal_siswa' name=tgl_siswa value='$r[tgl_lahir]'></td></tr>
                     
                      <tr><td valign=top>Alamat</td><td>: <textarea class=field name=alamat rows=4>$r[alamat]</textarea></td></tr>
                      
                      

                      
                      ";
                      if ($stat == 'XII') {
                        echo "<tr><td>Status Siswa</td>
                      <td>: <select name='status_siswa' class=field>
                      <option value=$r[status_siswa] selected> $r[status_siswa] </option>
                      <option value=lulus>Lulus</option>
                      <option value=aktif>Aktif</option>
                      </select></td></tr>";
                      }
                      if ($_SESSION['leveluser'] == 'admin') {
                        echo "<tr><td>Password Siswa</td><td> : <input class=field type=text name=pass size=30 value='$r[pass_siswa]' maxlength=8></td></tr>";
                      }
                      
                      echo "
                    </table>  
              </div>

              
                </div>
            </div>

              <table width=100% cellpadding=0>
                    <tr><td><input class=button-submit type=submit value=Update>
                            <input class=button-exit type=button value=Batal onclick=self.history.back()></td></tr>
              </table>
            </form></div>";
      
}elseif($_GET[module]=='aksieditsiswa'){
   $nisn = $_POST[nisn];
  $nama = $_POST[nama];
  $file_size  = $_FILES[fupload][size];
  $max_size = 1000000; // 1MB
  $lokasi_file = $_FILES[fupload][tmp_name];
  $nama_f   = $_FILES[fupload][name];

  $acak      = "SMKN2-";
  $nama_file = ($acak.$nisn.substr($nama_f, -4));

  $jenis = $_POST[jenis];
  $tel = $_POST[telepon];
  
  
  $tempat_lahir = $_POST[tempat_lahir];
  
  $pass = $_POST[pass];

  $tgl=$_POST[tgl_siswa];
  
  $alamat = $_POST[alamat];
  

  $eror   = false;
  //type file yang bisa diupload
  $file_type  = array('jpg','png');
  //cari extensi file dengan menggunakan fungsi explode
  $explode  = explode('.',$nama_file);
  $extensi  = $explode[count($explode)-1];

 if (empty($lokasi_file)) {
    $ubah = mysql_query("UPDATE siswa SET nisn_siswa = '$nisn', 
                                           nm_siswa = '$nama', 
                                           jenis_kelamin = '$jenis', 
                                           tgl_lahir = '$tgl', 
                                           tempat_lhr = '$tempat_lahir', 
                                           
                                           no_telp = '$tel', 
                                            alamat = '$alamat' 
                                           WHERE id_siswa = '$_POST[id]'");
  }if(!in_array($extensi,$file_type)){
    $eror   = true;
    $pesan .= '- Type file yang anda upload tidak sesuai file harus bertipe jpg atau png<br />';
  }
  if($file_size > $max_size){
    $eror   = true;
    $pesan .= '- Ukuran file melebihi batas maximum<br />';
  }
  //check ukuran file apakah sudah sesuai

  if($eror == true){
    echo "<script> 
            onload = function(){
              alert('$pesan');onclick=self.history.back()
            return false;
            }
          </script>\n";
  }else {
    $d = '../foto_siswa/'.$nama_file;
      unlink ("$d");
    move_uploaded_file($lokasi_file,"../foto_siswa/$nama_file");
    $ubah = mysql_query("UPDATE siswa SET nisn_siswa = '$nisn', 
                                           nm_siswa = '$nama', 
                                           foto_siswa = '$nama_file',
                                           jenis_kelamin = '$jenis', 
                                           tgl_lahir = '$tgl', 
                                           tempat_lhr = '$tempat_lahir', 
                                            
                                           no_telp = '$tel', 
                                            alamat = '$alamat' 
                                            
                                           WHERE id_siswa = '$_POST[id]'");
  }

  if ($ubah) {
    header('location:siswa.html'); 
  }else{
    echo "Data gagal diubah. <br>".mysql_error();
    echo " <input type=button value=Kembali onclick=self.history.back()>";
  }
  
}elseif($_GET[module]=='hapussiswa'){
  $hapus=mysql_query("SELECT * FROM siswa WHERE id_siswa='$_GET[id]'");
    $r=mysql_fetch_array($hapus);
  $d = '../foto_siswa/'.$r[foto_siswa];
  unlink ("$d");
  mysql_query("DELETE FROM siswa WHERE id_siswa='$_GET[id]'");
  header('location:siswa.html');
}

?>

