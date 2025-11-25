<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Page</title>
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

<body class="sub_page">

    <div class="hero_area">
        <!-- header section strats -->
        @include('layouts.Header')
    </div>


    <!-- product section -->

    <section class="product_section layout_padding">
        <div class="container">
            {{-- {{ $products }} --}}
            <div class="heading_container heading_center">
                <h2>
                    Our Products
                </h2>
            </div>
            <div class="row">
                @foreach ($products as $items)
                    <div class="col-sm-6 col-lg-4">
                        <div class="box">
                            <div class="img-box">
                                <img src="storage/images/{{ $items['gambar_barang'] }}"
                                    class="card-img-top rounded-2" style="object-fit: cover; height: 200px; width: 500px;" />
                                <a href="/products-detail/{{ $items['_id'] }}" class="add_cart_btn">
                                    <span>
                                        Details
                                    </span>
                                </a>
                            </div>
                            <div class="detail-box">
                                <h5>
                                    {{ $items['nama_barang'] }}
                                </h5>
                                <span class="fs-6">
                                    {{ $items['kategori'] }}
                                </span>
                                <div class="product_info">
                                    <h5>
                                        <span>@currency($items['harga'])</span>
                                    </h5>
                                    <div class="star_container">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- end product section -->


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
