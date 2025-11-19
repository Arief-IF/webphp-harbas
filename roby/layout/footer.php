    <!-- Footer Start -->
    <div
      class="container-fluid bg-secondary text-white mt-5 py-5 px-sm-3 px-md-5"
    >
      <div class="row pt-5">
        <div class="col-lg-3 col-md-6 mb-5">
          <a
            href=""
            class="navbar-brand font-weight-bold text-primary m-0 mb-4 p-0"
            style="font-size: 40px; line-height: 40px"
          >
            <i class="flaticon-043-teddy-bear"></i>
            <span class="text-white"> SMK
                HARBAS</span>
          </a>
          <p class="text-justify">
          SMK Harapan Bangsa didirikan dibawah naungan Yayasan Reste Nur Insani yang merupakan institusi pendidikan formal mempunyai visi misi dan 
          strategi baru dalam proses pembelajaran.Sebagai institusi pendidikan berusaha menyelaraskan kualitas 
          pendidikan dengan kebutuhan dunia kerja dalam pembentukan sumber daya manusia yang unggul.
          </p>
          <div class="d-flex justify-content-start mt-4">
            <a
              class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
              style="width: 38px; height: 38px"
              href="https://twitter.com/harbas89" target="_news"
              ><i class="fab fa-twitter"></i
            ></a>
            <a
              class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
              style="width: 38px; height: 38px"
              href="https://www.facebook.com/smksharapanbangsa/" target="_news"
              ><i class="fab fa-facebook-f"></i
            ></a>
            <a
              class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
              style="width: 38px; height: 38px"
              href="#"
              ><i class="fab fa-linkedin-in"></i
            ></a>
            <a
              class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
              style="width: 38px; height: 38px"
              href="#"
              ><i class="fab fa-instagram"></i
            ></a>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-5">
          <h3 class="text-primary mb-4">Kontak</h3>
          <div class="d-flex">
            <h4 class="fa fa-map-marker-alt text-primary"></h4>
            <div class="pl-3">
              <h5 class="text-white">Alamat :</h5>
              <p>Jl. Komjen Pol. M. Jasin ( Akses UI ) No. 89 Kelapa Dua Cimanggis, Depok, Jawa Barat 16951</p>
            </div>
          </div>
          <div class="d-flex">
            <h4 class="fa fa-envelope text-primary"></h4>
            <div class="pl-3">
              <h5 class="text-white">Email</h5>
              <p>SMK HARBAS.com</p>
            </div>
          </div>
          <div class="d-flex">
            <h4 class="fa fa-phone-alt text-primary"></h4>
            <div class="pl-3">
              <h5 class="text-white">Phone</h5>
              <p>021 ‒ 87720786 | Fax. 021- 87721016</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-5">
          <h3 class="text-primary mb-4">Komentar</h3>
          <div class="d-flex flex-column justify-content-start">
            <?php  
			  $sql="select * from `tb_pengunjung` order by `id` desc";
			  $jum=getJum($conn,$sql);
				$arr=getData($conn,$sql);
				foreach($arr as $d) {						
						$id=$d["id"];
						$nama=strtoupper($d["nama"]);
						$pesan=strtoupper($d["pesan"]);
					?>
					<?php
					echo "Nama: $nama <br>";
					echo "Pesan: $pesan<br>";
					}
					
			?>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-5">
          <h3 class="text-primary mb-4">Beri Komentar</h3>
          <form method="post" >
            <div class="form-group">
              <input
                type="text"
                class="form-control border-0 py-4"
                placeholder="Your Name"
                required="required" name="nama"
              />
            </div>
            <div class="form-group">
              <input
                type="email"
                class="form-control border-0 py-4"
                placeholder="Your Email"
                required="required" name="email"
              />
            </div>
			<div class="form-group">
              <input
                type="text"
                class="form-control border-0 py-4"
                placeholder="Komentar" name="pesan"
                required="required"
              />
            </div>
            <div>
              <button
                class="btn btn-primary btn-block border-0 py-3"
                type="submit" name="Kirim"
              >
               Kirim
              </button>
            </div>
          </form>
        </div>
      </div>
      <div
        class="container-fluid pt-5"
        style="border-top: 1px solid rgba(23, 162, 184, 0.2) ;"
      >
        <p class="m-0 text-center text-white">
          &copy;
          <a class="text-primary font-weight-bold" href="#">Roby.com</a>.
          All Rights Reserved.

          <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
          Designed by
          <a class="text-primary font-weight-bold" href="https://htmlcodex.com"
            >HTML Codex</a
          >
          <br />Distributed By:
          <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
        </p>
      </div>
    </div>
    <!-- Footer End -->
	
	<?php
$id="";
$nama="";
$email="";
$pesan="";


if(isset($_POST["Kirim"])){
	$id=strip_tags($_POST["id"]);
	$nama=strip_tags($_POST["nama"]);
	$email=strip_tags($_POST["email"]);
	$pesan=strip_tags($_POST["pesan"]);
	
	
$sql="INSERT INTO `tb_pengunjung` (
`id`, `nama`, `email`, `pesan`) VALUES (
'', '$nama', '$email', '$pesan')";
	
$simpan=process($conn,$sql);
	if($simpan) {echo "<script>alert('Data $nama terkirim !');document.location.href='?mnu=home';</script>";}
		else{echo"<script>alert('Data $nama gagal terkirim...');document.location.href='?mnu=home';</script>";}
}


?>