<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="storage/css/bootstrap.css" />

    <!-- fonts style -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- range slider -->

    <!-- font awesome style -->
    <link href="storage/css/font-awesome.min.css" rel="stylesheet" />

    <!-- Custom styles for this template -->
    <link href="storage/css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="storage/css/responsive.css" rel="stylesheet" />
</head>

<body>

    <div class="hero_area">
        @include('layouts.Header')
        <!-- end header section -->
        <!-- slider section -->
        <section class="slider_section ">
            <div id="customCarousel1" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="container ">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-box">
                                        <h1>
                                            Selamat datang di IKELA
                                        </h1>
                                        <p>
                                            Temukan peralatan elektronik terkini dengan kualitas terbaik hanya di toko IKELA!
                                        </p>
                                        <a href="/product">
                                            Cek Produk Kami
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="img-box">
                                        <img src="storage/images/slider-img.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="container ">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-box">
                                        <h1>
                                            Hemat dan Berkualitas
                                        </h1>
                                        <p>
                                            IKELA, tempatnya belanja hemat untuk peralatan elektronik berkualitas tinggi! 
                                            Kami menawarkan harga yang kompetitif tanpa mengorbankan mutu produk.
                                        </p>
                                        <a href="/product">
                                            Cek Produk Kami!
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="img-box">
                                        <img src="storage/images/slider-img.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="container ">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-box">
                                        <h1>
                                            Pengalaman Belanja Tanpa Khawatir
                                        </h1>
                                        <p>
                                        Bersiaplah untuk pengalaman belanja elektronik tanpa khawatir di IKELA! 
                                        Kami menjamin kepuasan pelanggan dengan koleksi peralatan elektronik terbaik dan layanan purnajual yang responsif.
                                        </p>
                                        <a href="/product">
                                            CEK PRODUK KAMI!
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="img-box">
                                        <img src="storage/images/slider-img.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel_btn_box">
                    <a class="carousel-control-prev" href="#customCarousel1" role="button" data-slide="prev">
                        <i class="fa fa-angle-left" aria-hidden="true"></i>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#customCarousel1" role="button" data-slide="next">
                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </section>
        <!-- end slider section -->
    </div>

    <!-- end product section -->

    <!-- about section -->

    <section class="about_section">
        <div class="container-fluid  ">
            <div class="row">
                <div class="col-md-5 ml-auto">
                    <div class="detail-box pr-md-3">
                        <div class="heading_container">
                            <h2>
                                PUSAT ELEKTRONIK TERBAIK DI ARUMAN CITY!
                            </h2>
                        </div>
                        <p>
                            Selamat datang di website olshop kami, tempat terbaik untuk memenuhi kebutuhan 
                            peralatan elektronik Anda! Kami dengan bangga menyajikan koleksi produk 
                            elektronik terbaik, mulai dari smartphone, laptop, hingga perangkat rumah 
                            pintar, dengan kualitas terjamin dan harga yang kompetitif. Kami berkomitmen 
                            untuk memberikan pengalaman berbelanja yang luar biasa dengan layanan pelanggan 
                            yang prima. Selain itu, kami menawarkan keistimewaan berupa pengiriman gratis ke 
                            seluruh wilayah, sehingga Anda dapat menikmati belanja tanpa beban biaya 
                            pengiriman tambahan. Jelajahi beragam pilihan produk berkualitas tinggi, dan 
                            temukan solusi elektronik yang sesuai dengan kebutuhan Anda. Selamat berbelanja 
                            di olshop kami, di mana kepuasan pelanggan adalah prioritas utama kami!
                        </p>
                        <a href="/product">
                            Cek Produk Kami
                        </a>
                    </div>
                </div>
                <div class="col-md-6 px-0">
                    <div class="img-box">
                        <img src="storage/images/about-img.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- end about section -->

    <!-- why us section -->

    <section class="why_us_section layout_padding">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>
                    Kenapa Kami?
                </h2>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="box ">
                        <div class="img-box">
                            <img src="storage/images/w2.png" alt="">
                        </div>
                        <div class="detail-box">
                            <h5>
                                Prinsip AMAZON
                            </h5>
                            <p>
                                Barang elektronik hadir dari A hingga Z
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box ">
                        <div class="img-box">
                            <img src="storage/images/w1.png" alt="">
                        </div>
                        <div class="detail-box">
                            <h5>
                                ONGKIR GRATIS!
                            </h5>
                            <p>
                                Tidak perlu menambah biaya untuk pengiriman
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box ">
                        <div class="img-box">
                            <img src="storage/images/w3.png" alt="">
                        </div>
                        <div class="detail-box">
                            <h5>
                                Kualitas Terbaik
                            </h5>
                            <p>
                                Barang elektronik langsung diambil dari PABRIK!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- end why us section -->

    <!-- info section -->
    @include('layouts.Footer')
    <!-- footer section -->

    <!-- jQery -->
    <script src="storage/js/jquery-3.4.1.min.js"></script>
    <!-- bootstrap js -->
    <script src="storage/js/bootstrap.js"></script>
    <!-- custom js -->
    <script src="storage/js/custom.js"></script>


</body>

</html>
