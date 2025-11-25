<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>

    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

    <!-- fonts style -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- range slider -->

    <!-- font awesome style -->
    <link href="storage/css/font-awesome.min.css" rel="stylesheet" />

    <!-- Custom styles for this template -->
    <link href="storage/css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="storage/css/responsive.css" rel="stylesheet" />

    <link href="storage/css/cart.css" rel="stylesheet" />
    <link href="storage/css/review.css" rel="stylesheet" />

    <link rel="stylesheet" media="all" href="storage/css/styles.css" />
    <link rel="stylesheet" media="all" href="storage/css/bootstrap.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css" />

</head>

<body class="sub_page">

    @include('layouts.Header')

    <section class="bg-light py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-8 mb-4">
                    <!-- Checkout -->
                    {{-- {{ $checkout = session('checkout') }} --}}
                    {{-- {{ $checkout }} --}}
                    <div class="card shadow-0 border">
                        <div class="p-4">
                            <h5 class="card-title mb-3">Payment Summary</h5>
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-2">Address:</p>
                                        <p class="mb-2">{{ $checkout->alamat }}</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-2">Courier:</p>
                                        <p class="mb-2">{{ $checkout->jasa_kurir }}</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-2">Payment Service:</p>
                                        <p class="mb-2">{{ $jenisPembayaran->nama_pembayaran }}</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-2">No VA:</p>
                                        <p class="mb-2">{{ $checkout->no_va }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr />

                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-2">Total price:</p>
                                        <p class="mb-2">@currency($checkout->total_harga)</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-2">Status:</p>
                                        @if ($checkout->status)
                                        <p class="mb-2 text-success">Sudah Dibayar</p>
                                        @else
                                        <p class="mb-2 text-danger">Belum Dibayar</p>
                                        @endif
                                        <!-- <p class="mb-2 text-success">Lunas</p> -->
                                    </div>
                                </div>
                                @if (!$checkout->status)
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <p class="mb-2">Bayar:</p>
                                        <form action="/va-check" method="POST">
                                            @csrf
                                            <input type="text" id="payva" name="payva" placeholder="Masukan Nomor VA Sesuai yang telah ditentukan" class="form-control" />
                                            <input type="hidden" id="idco" name="idco" value="{{ $checkout->_id }}">
                                            <button class="btn btn-success" type="submit">Bayar</button>
                                        </form>
                                        <!-- <p class="mb-2 text-success">Lunas</p> -->
                                    </div>
                                </div>
                                @endif
                                
                            </div>
                        </div>
                    </div>
                    <!-- Checkout -->
                </div>
            </div>
        </div>
    </section>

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
