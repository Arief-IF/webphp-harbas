<?php
$mnu="";
if(isset($_GET["mnu"])){
    $mnu=$_GET["mnu"];
}	

include"layout/head.php";
include"layout/navbar.php";
include"layout/header.php";

if($mnu=="profil"){require_once"profil.php";}
else if($mnu=="tentang"){require_once"tentang.php";}
else if($mnu=="stafguru"){require_once"stafguru.php";}
else if($mnu=="kontak"){require_once"kontak.php";}
else if($mnu=="login"){require_once"login.php";}
else { require_once"home.php";}

include"layout/footer.php";
include"layout/js.php";
?>
<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>SMK Harapan Bangsa</title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <!-- progress barstle -->
  <link rel="stylesheet" href="css/css-circular-prog-bar.css">
  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,700|Raleway:400,600&display=swap" rel="stylesheet">
  <!-- font wesome stylesheet -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />




  <link rel="stylesheet" href="css/css-circular-prog-bar.css">


</head>

<body>
  <div class="top_container">
    <!-- header section strats -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.html">
            <span>
              SMK HARAPAN BANGSA
            </span>
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <div class="d-flex ml-auto flex-column flex-lg-row align-items-center">
              <ul class="navbar-nav  ">
                <li class="nav-item active">
                  <a class="nav-link" href="index.html"> Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item ">
                  <a class="nav-link" href="about.html"> Profile </a>
                </li>

                <li class="nav-item ">
                  <a class="nav-link" href="admission.html"> Prestasi </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="why.html">Ekstrakulikuler </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="contact.html">Contact Us</a>
                </li>

              </ul>
            </div>
        </nav>
      </div>
    </header>
    <section class="hero_section ">
      <div class="hero-container container">
        <div class="hero_detail-box">
          <h1>SMK Harapan Bangsa 
			Depok</h1>
          <p>
             SMK Harapan Bangsa didirikan dibawah naungan Yayasan Reste Nur Insani yang merupakan institusi pendidikan formal mempunyai visi misi dan strategi baru dalam proses pembelajaran.
              Sebagai institusi pendidikan berusaha menyelaraskan kualitas pendidikan dengan kebutuhan dunia kerja dalam pembentukan sumber daya manusia yang unggul.
          <p>
          <div class="hero_btn-continer">
            <a href="" class="call_to-btn btn_white-border">
              Read More
            </a>
          </div>
        </div>
        <div class="hero_img-container">
          <div>
            <img src="images/logo-HB.png" alt="" class="img-fluid">
          </div>
        </div>
      </div>
    </section>
  </div>
  <!-- end header section -->

  <div class="common_style">

    <!-- about section -->
    <section class="about_section">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="about_img-container">
              <img src="images/gedung.png" alt="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="about_detail-box">
              <h3>
                Profile SMK Harapan Bangsa
              </h3>
              <p>
                Tujuan pembangunan nasional Indonesia, salah satunya adalah mencerdaskan dan mendewasakan seluruh masyarakat Indonesia. Dengan cerdas dan dewasa dalam berfikir, bersikap, dan bertindak, maka tujuan-tujuan nasional lainnya akan tercapai, sebagaimana termaksud dalam pembukaan Undang-Undang Dasar 1945, yaitu: Melindungi segenap bangsa, memajukan kesejahteraan umum, mencerdaskan kehidupan bangsa, dan melaksanakan ketertiban dunia.
               Salah satu bidang garapan guna mencerdaskan dan mendewasakan kehidupan bangsa adalah dengan pendidikan dan pelatihan. Sehingga mencerdaskan kehidupan bangsa adalah satu keharusan dan tidak bisa ditawar-tawar lagi bila bangsa ini ingin maju, berkembang, dan berkarakter, sehingga bisa bersaing dan sejajar dengan bangsa-bangsa lain dalam segala bidang.</p>
              
			  <p>Kota Depok, memiliki potensi lapangan pekerjaan yang cukup banyak Sehingga dengan potensi yang ada, diperlukan sumber daya manusia yang mampu memanfaatkan potensi yang ada. Namun kendala yang dihadapi diantaranya sarana kota yang kekurangan jumlah fasilitas pendidikan, kesehatan, angkutan dan kelayakan prasarana angkutan.
               Berdasarkan latar belakang diatas, maka pada tahun 2007 SMK Harapan Bangsa lahir dibawah naungan Yayasan Reste Nur Insani yang merupakan institusi pendidikan formal mempunyai visi misi dan strategi baru dalam proses pembelajaran.</p>
			  
			 <div class="">
                <a href="" class="call_to-btn btn_white-border">
                  Read More
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- end about section -->

    <!-- admission section -->
    <section class="admission_section">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="admission_detail-box">
              <h3>
                Prestasi
                SMK Harapan Bangsa
                Depok
              </h3>
              <p>
                SMK Harapan Bangsa Memiliki beberapa Prestasi loh!!Lihat. 
				<li>Juara 1 TKJ Kota Depok</li> 
				<li>Juara 1 Farmasi Kota Depok 2015</li>
				<li>Juara 1 Ankes Jabodetabek 2019</li>
				<li>Juara 1 Paskibraka Depok 2019</li>
              </p>
              <div class="">
                <a href="" class="call_to-btn btn_white-border">
                  Read More
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="admission_img-container">
              <img src="images/piala.png" alt="">
            </div>
          </div>
        </div>
      </div>
    </section>



    <!-- end admission section -->

    <!-- why section -->
    <section class="why_section">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="why_img-container">
              <img src="images/ekstra.png" alt="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="why_detail-box">
              <h3>
                Ekstrakulikuler <ul>
			  <li>Osis</li>
			  <li>Tari</li>
			  <li>Futsal</li>
			  <li>Paskibra</li>
			  <li>Pramuka</li>
			  <li>TKJ Club</li>
			  <li>Taekwondo</li>
			  <li>PencakSilat</li>
			  <li>Paduan Suara</li>
              </h3>
          
              <div class="">
                <a href="" class="call_to-btn btn_white-border">
                  Read More
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- end why section -->

    <!-- determine section -->
    <section class="determine_section">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="determine_detail-box">
              <h3>
                Profile
              </h3>
              <p>
              <p>Visi
                 <li>Menjadi SMK terkemuka dan disegani, dengan tampilan siswa yang disiplin, berbudi pekerti, beriman dan berakhlak mulia.</li>
                 <li>Tidak menciptakan pengangguran baru, dengan lulusan yang punya nilai keunggulan, sehingga mendapat kepercayaan dan citra yang baik dan citra yang baik dari stakeholder</li>
			  </p>
			  <p>Misi
			     <li>Menyediakan fasilitas belajar mengajar yang memadai</li>       
				 <li>Menyelenggarakan proses belajar mengajar yang disiplin</li>
                 <li>Melengkapi tenaga guru sesuai proporsi ketentuan kompetensi</li>
                 <li>Menjaga keharmonisan dan kekompakkan antara Yayasan, Guru, Staf dan siswa</li>
                 <li>Mengadakan kegiatan ekstra kurikuler berikut sarana dan prasarana secara memadai</li>
                 <li>Mengembangkan guru dan staff dalam hal keterampilan teknis dan manajemen dan mengedepankan nilai seni tauladan</li>
                 <li>Menjaga situasi yang kondusif untuk menunjang semua aktifitas agar dapat berjalan sesuai dengan harapan stakeholder</li>
			  </p>
			  <P>Keunggulan</P>
			    <li>Terakreditasi A ( Sangat Baik )</li>
                <li>berakhlak baik, disiplin, tanggung jawab, dan kreatif</li>
                <li>berprestasi tingkat kota</li>
                <li>dikelola oleh Reste Nur Insani yang sudah berpengalaman dalam dunia pendidikan</li>
                <li>Disiplin belajar yang ketat, sekolah bebas Narkoba , rokok & miras.</li>
              </P>
              <div class="">
                <a href="" class="call_to-btn btn_white-border">
                  Read More
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="determine_img-container">
              <img src="images/gedung2.jpg" alt="">
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- end determine section -->

  </div>


  <!-- client section -->
  <section class="client_section layout_padding">
    <h2 class="">
      Bidang Keahlian
    </h2>
    <div class="container">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
              <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
              <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
              <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
              <div class="carousel-item active">
                  <div class="row">
                      <div class="col-md-3">
                        <div class="client_img-box">
                          <img src="images/TKJ.jpg" alt="">
                        </div>
                      </div>
                      <div class="col-md-9">
                        <div class="client_detail-box">
                          <h5>
                           Teknik Komputer Jaringan
                          </h5>
                          <p>
                            Teknik Komputer dan Jaringan merupakan ilmu berbasis Teknologi Informasi dan Komunikasi terkait kemampuan algoritma, dan pemrograman komputer, perakitan komputer, perakitan jaringan komputer, dan pengoperasian perangkat lunak, dan internet.
                          </p>
                        </div>
                      </div>
                    </div>
              </div>
              <div class="carousel-item">
                  <div class="row">
                      <div class="col-md-3">
                        <div class="client_img-box">
                          <img src="images/farmasi.jpg" alt="">
                        </div>
                      </div>
                      <div class="col-md-9">
                        <div class="client_detail-box">
                          <h5>
                            Farmasi Kesehatan
                          </h5>
                          <p>
                            Buat kamu yang mau mendalami bidang Rumah Sakit, Laboratorium Forensik dan Puskesmas ini menjadi solusinya.
                          </p>
                        </div>
                      </div>
                    </div>
              </div>
              <div class="carousel-item">
                  <div class="row">
                      <div class="col-md-3">
                        <div class="client_img-box">
                          <img src="images/tlm.jpg" alt="">
                        </div>
                      </div>
                      <div class="col-md-9">
                        <div class="client_detail-box">
                          <h5>
                            Teknologi Laboratorium Medik (Analis Kesehatan)
                          </h5>
                          <p>
                            Buat kamu yang mau mendalami bidang Laboratorium yan berhubungan dengan kesehatan ini menjadi solusinya.
                          </p>
                        </div>
                      </div>
                    </div>
              </div>
            </div>
          </div>
     
    </div>
  </section>


  <!-- end client section -->


    <!-- contact section -->

    <section class="contact_section ">

        <div class="container">
         
          <div class="row">
            <div class="col-md-6">
              <div class="d-flex justify-content-center d-md-block">
                <h2>
                  Contact Us
                </h2>
              </div>
              <form action="">
                <div class="contact_form-container">
                  <div>
                    <div>
                      <input type="text" placeholder="Name">
                    </div>
                    <div>
                      <input type="email" placeholder="Email">
                    </div>
                    <div>
                      <input type="text" placeholder="Phone Number">
                    </div>
                    <div class="mt-5">
                      <input type="text" placeholder="Message">
                    </div>
                    <div class="mt-5">
                      <button type="submit">
                        send
                      </button>
                    </div>
                  </div>
    
                </div>
    
              </form>
            </div>
            <div class="col-md-6">
              <div class="contact_img-box">
                <img src="images/students.jpg" alt="">
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- end contact section -->
      <section class="info_section layout_padding-top">
        <div class="info_logo-box">
          <h2>
              SMK Harapan Bangsa
          </h2>
        </div>
          <div class="container layout_padding2">
            <div class="row">
              <div class="col-md-3">
                <h5>
                    SMK Harapan Bangsa                                                                             
                </h5>
               <p>
                 Jl. Komjen Pol. M. Jasin ( Akses UI ) No. 89 Kelapa Dua Cimanggis, Depok Jawa Barat 16951 
               </p>
              </div>
              <div class="col-md-3">
                <h5>
                    
                </h5>
                <ul>
                  <li>
                    <a href="">
                    </a>
                  </li>
                  <li>
                   <a href="">
                      
                   </a>
                  </li>
                  <li>
                    <a href="">
                        
                    </a>
                  </li>
                </ul>
              </div>
              <div class="col-md-3">
                <h5>
                    Contact Us
                </h5>
                <p>
                   Telp. 021 ‒ 87720786 | Fax. 021- 87721016
                </p>
              </div>
              <div class="col-md-3">
           
                <div class="subscribe_container">
                  <h5>
                      Newsletter
                  </h5>
                  <div class="form_container">
                    <form action="">
                      <input type="email" placeholder="Enter your email">
                      <button type="submit">
                        Subscribe
                      </button>
                    </form>
                  </div>
                </div>
                
              </div>
            </div>
          </div>
          <div class="container">
              <div class="social_container">
                 
                  <div class="social-box">
                    <a href="https://www.facebook.com/smksharapanbangsa/">
                      <img src="images/fb.png" alt="">
                    </a>
      
                    <a href="https://twitter.com/HarBas89/">
                      <img src="images/twitter.png" alt="">
                    </a>
                    <a href="">
                      <img src="images/linkedin.png" alt="">
                    </a>
                    <a href="https://www.instagram.com/smk_harapanbangsa/">
                      <img src="images/instagram.png" alt="">
                    </a>
                  </div>
                </div>
          </div>
        </section>

  <!-- footer section -->
  <section class="container-fluid footer_section">
    <p>
       &copy; 2022 Satria.com
      <a href="https://html.design/">Free Html Templates</a>
    </p>
  </section>
  <!-- footer section -->

  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <script type="text/javascript" src="js/bootstrap.js"></script>

 
</body>

</html>