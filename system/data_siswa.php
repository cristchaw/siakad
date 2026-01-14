<?php
if($_GET[module]=='data_siswa'){
  $ed=mysql_query("SELECT * FROM siswa a
                    JOIN detail_kelas b ON b.id_siswa=a.id_siswa 
                    JOIN kelas c ON c.id_kelas=b.id_kelas WHERE a.id_siswa='$_SESSION[id]'");
    $r=mysql_fetch_array($ed);
    $stat = substr($r[nm_kelas], 0,3);

    echo "<div class='panel-heading'>
                Data Mahasiswa
                </div>
                <div class='panel-bod'>";
    echo "<form name='myform' method=POST action='media.php?module=aksidataeditsiswa' onSubmit='return validasi_sis()' enctype='multipart/form-data'>

          <input type=hidden name=id value='$r[id_siswa]'>
            <div class='row'>
              <div class='col-lg-6'>
                    <table>
                      <tr><td>NISN Mahasiswa</td><td> : <input class=field type=text name='nisn' maxlength='10' value='$r[nisn_siswa]'></td></tr>
                      <tr><td>Nama Mahasiswa</td><td> : <input class=field type=text name='nama' maxlength='30' value='$r[nm_siswa]'></td></tr>
                      
                      <tr><td>No Telp</td><td> : <input class=field type=text name=telepon value='$r[no_telp]' maxlength=12 onkeypress='return hanyaAngka(event)'></td></tr>
                  
                      <tr><td>Tempat Lahir</td><td> : <input class=field type=text name='tempat_lahir' value='$r[tempat_lhr]'></td></tr>

                      <tr><td>Tanggal Lahir</td><td> : <input class=field type=text readonly id='tanggal_siswa' name=tgl_siswa value='$r[tgl_lahir]'></td></tr>
                
                      <tr><td valign=top>Alamat</td><td>: <textarea class=field name=alamat rows=3>$r[alamat]</textarea></td></tr>
                      

                      <tr><td>Password Mahasiswa</td><td> : <input style='width: 250px; padding: 4px; color: #222;  background: #f4f6f9;  margin-top: 0px; border: 1px solid #ccc; border-radius: 3px;' class='form-password' type='password' name=pass value='$r[pass_siswa]' maxlength=8></td></tr>
                      <tr><td></td><td><input type='checkbox' class='form-checkbox'> Show password</td></tr>
                    </table>  
              </div>

           

              <table width=100% cellpadding=0>
                    <tr><td><input class=button-submit type=submit value=Simpan>
                            <input class=button-exit type=button value=Batal onclick=self.history.back()></td></tr>
              </table>
            </form></div>";
      
}elseif($_GET[module]=='aksidataeditsiswa'){
   $nisn = $_POST[nisn];
  $nama = $_POST[nama];
  
  $tel = $_POST[telepon];
  $tempat_lahir = $_POST[tempat_lahir];
  $pass = $_POST[pass];

  $tgl=$_POST[tgl_siswa];
  
  $alamat = $_POST[alamat];

 if (empty($lokasi_file)) {
    $ubah = mysql_query("UPDATE siswa SET nisn_siswa = '$nisn', 
                                           nm_siswa = '$nama', 
                                           tgl_lahir = '$tgl', 
                                           tempat_lhr = '$tempat_lahir', 
                                       
                                           no_telp = '$tel', 
                                           
                                           alamat = '$alamat', 
                                          
                                           pass_siswa = '$pass'
                                           WHERE id_siswa = '$_POST[id]'");
  }elseif($file_size > $max_size){
    echo "<script>";
    echo "window.alert('File Size Gambar Terlalu Besar')";
    echo "</script>";
  }else {
    move_uploaded_file($lokasi_file,"../foto_siswa/$nama_file");
    $ubah = mysql_query("UPDATE siswa SET nisn_siswa = '$nisn', 
                                           nm_siswa = '$nama',  
                                           tgl_lahir = '$tgl', 
                                           tempat_lhr = '$tempat_lahir', 
                                          
                                           no_telp = '$tel', 
                                           
                                           alamat = '$alamat', 
                                          
                                           pass_siswa = '$pass'
                                           WHERE id_siswa = '$_POST[id]'");
  }

  if ($ubah) {
    header('location:data_siswa.html'); 
  }else{
    echo "Data gagal diubah. <br>".mysql_error();
    echo " <input type=button value=Kembali onclick=self.history.back()>";
  }
  
}
?>