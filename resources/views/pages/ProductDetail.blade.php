<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Detail Page</title>
    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="/storage/css/bootstrap.css" />

    <!-- fonts style -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- range slider -->

    <!-- font awesome style -->
    <link href="/storage/css/font-awesome.min.css" rel="stylesheet" />

    <!-- Custom styles for this template -->
    <link href="/storage/css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="/storage/css/responsive.css" rel="stylesheet" />

    <link href="/storage/css/cart.css" rel="stylesheet" />
    <link href="/storage/css/review.css" rel="stylesheet" />
    <link rel="stylesheet" href="/storage/css/styles.css" />
    <link rel="stylesheet" href="/storage/css/bootstrap.css" />
</head>

<body class="sub_page">

    <header>
        <div class="hero_area">
            <!-- header section strats -->
            @include('layouts.Header')
            <!-- end header section -->
        </div>
        @php
            $totalRating = 0;
            $avg = 0;
            $countDatas = count($review);
            foreach ($review as $items) {
                $totalRating += $items->rating;
            }
            $avg = $countDatas ? $totalRating / $countDatas : 0;
        @endphp
        <div class="">
            <div class="container py-4">
                <!-- Breadcrumb -->
                <nav class="d-flex">
                    <h6 class="mb-0">
                        <a href="" class="text-black-50">Products</a>
                        <span class="text-black-50 mx-2"> > </span>
                        <a href="" class="text-black"><u>Details</u></a>
                    </h6>
                </nav>
                <!-- Breadcrumb -->
            </div>
        </div>
        <!-- Heading -->
    </header>

    <!-- content -->
    <section class="py-5">
        <div class="container">
            <div class="row gx-5">
                <aside class="col-lg-6">
                    <div class="border rounded-4 mb-3 d-flex justify-content-center">
                        <a data-fslightbox="mygalley" class="rounded-4" target="_blank" data-type="image"
                            href="">
                            <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-4 fit"
                                src="/storage/images/{{ $product->gambar_barang }}" />
                        </a>
                    </div>
                    <!-- thumbs-wrap.// -->
                    <!-- gallery-wrap .end// -->
                </aside>
                <main class="col-lg-6">
                    <div class="ps-lg-3">
                        <h4 class="title text-dark">
                            {{ $product->nama_barang }} <br />
                            <p class="fs-6">
                                {{ $product->kategori }}
                            </p>
                        </h4>
                        <div class="d-flex flex-row my-3">
                            <div class="text-warning mb-1 me-2">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-half-alt"></i>
                                <span class="ms-1">
                                    {{ number_format($avg, 1) }}
                                </span>
                            </div>
                            <span class="text-muted"><i
                                    class="fa fa-shopping-basket fa-sm mx-1"></i>{{ $product->jumlah_barang }}
                                stok</span>
                            <!-- <span class="text-success ms-2">In stock</span> -->
                        </div>

                        <div class="mb-3">
                            <span class="h5">@currency($product->harga)</span>
                            <!-- <span class="text-muted">/per box</span> -->
                        </div>

                        <p>
                            {{ $product->deskripsi }}
                        </p>

                        <hr />
                        <form action="/add-tocart" method="POST">
                            @csrf
                            <input type="hidden" name="idproduk" id="idproduk" value="{{ $product->_id }}">
                            <input type="hidden" name="iduser" id="iduser" value="{{ auth()->user()->_id }}">
                            <input type="hidden" name="status" id="status" value="false">
                            <div class="row mb-4">
                                <!-- col.// -->
                                <div class="col-md-4 col-6 mb-3">
                                    <label class="mb-2 d-block">Quantity</label>
                                    <div class="input-group mb-3" style="width: 170px;">
                                        <button class="btn btn-white border border-secondary px-3" type="button"
                                            id="decrement" data-mdb-ripple-color="dark">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                        <input type="text" class="form-control text-center border border-secondary"
                                            placeholder="" aria-label="Quantity" aria-describedby="button-addon1"
                                            id="quantity" name="quantity" value="0" readonly />
                                        <button class="btn btn-white border border-secondary px-3" type="button"
                                            id="increment" data-mdb-ripple-color="dark">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-primary" type="submit"><i
                                class="me-1 fa fa-shopping-basket"></i> Add to cart</button>
                            {{-- <a href="#" class="btn btn-primary shadow-0"> <i
                                    class="me-1 fa fa-shopping-basket"></i> Add to cart </a> --}}
                        </form>
                    </div>
                </main>
            </div>
        </div>
    </section>
    <!-- content -->

    <div class="container py-4 border-top">
        <div class="row">
            <div class="course-details-content">
                <div class="course-details-card">
                    <div class="course-content">
                        <h5 class="mb--20">Review</h5>
                        <div class="row row--30">
                            <div class="col-lg-12">
                                <div class="rating-box">
                                    <div class="rating-number">{{ number_format($avg, 1) }}</div>
                                    <div class="rating"> <i class="fa fa-star" aria-hidden="true"></i> <i
                                            class="fa fa-star" aria-hidden="true"></i> <i class="fa fa-star"
                                            aria-hidden="true"></i> <i class="fa fa-star" aria-hidden="true"></i> <i
                                            class="fa fa-star" aria-hidden="true"></i> </div>
                                    <span>({{ $countDatas }} Review)</span>
                                </div>
                            </div>
                        </div>
                        <div class="comment-wrapper pt--40">
                            <div class="section-title">
                                <h5 class="mb--25">Reviews</h5>
                            </div>
                            <!--  Comment Box start--->
                            @foreach ($reviews as $items)
                                {{-- {{ $namaPembeli }} --}}
                                <div class="edu-comment">
                                    <div class="thumbnail"> <img src="/storage/images/imgreview.png" alt="Comment Images"> </div>
                                    <div class="comment-content">
                                        <div class="comment-top">
                                            <h6 class="title">{{ $items['namaPembeli'] }}</h6>
                                            <div class="rating"> 
                                                @for ($i = 0; $i < $items['rating']; $i++)
                                                    <i class="fa fa-star" aria-hidden="true"></i> 
                                                @endfor
                                            </div>
                                        </div>
                                        <span class="subtitle">{{ $items['dates'] }}</span>
                                        <p>
                                            {{ $items['komentar'] }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                            <div class="edu-comment">
                                <img src="/storage/images/udahan.jpg" alt="Comment Images" style="object-fit: cover; width: 1100px; height: 100px">
                            </div>
                            <!-- Comment Box end--->
                            <!--  Comment Box start--->
                            
                            <!--  Comment Box end--->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- info section -->
    @include('layouts.Footer')
    <!-- footer section -->

    <!-- jQery -->
    <script src="/storage/js/jquery-3.4.1.min.js"></script>
    <!-- bootstrap js -->
    <script src="/storage/js/bootstrap.js"></script>
    <!-- custom js -->
    <script src="/storage/js/custom.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get the quantity input and buttons
            var quantityInput = document.getElementById("quantity");
            var incrementButton = document.getElementById("increment");
            var decrementButton = document.getElementById("decrement");

            // Set the maximum value based on the product quantity (change this value accordingly)
            var maxQuantity = {{ $product->jumlah_barang }}; // Change this to the actual maximum quantity

            // Add click event listener for the increment button
            incrementButton.addEventListener("click", function() {
                var currentValue = parseInt(quantityInput.value, 10);
                if (currentValue < maxQuantity) {
                    quantityInput.value = currentValue + 1;
                }
            });

            // Add click event listener for the decrement button
            decrementButton.addEventListener("click", function() {
                var currentValue = parseInt(quantityInput.value, 10);
                if (currentValue > 0) {
                    quantityInput.value = currentValue - 1;
                }
            });
        });
    </script>


</body>

</html>
