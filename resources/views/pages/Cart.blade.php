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

    <link href="storage/css/cart.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body class="sub_page">

    <header>
        <div class="hero_area">
            <!-- header section strats -->
            @include('layouts.Header')
            <!-- end header section -->
        </div>

        <!-- Heading -->
        <div class="">
            <div class="container py-4">
                <!-- Breadcrumb -->
                <nav class="d-flex">
                    <h6 class="mb-0">
                        <a href="/" class="text-black-50">Home</a>
                        <span class="text-black-50 mx-2"> > </span>
                        <a href="/cart" class="text-primary"><u>Shopping Cart</u></a>
                    </h6>
                </nav>
                <!-- Breadcrumb -->
            </div>
        </div>
        <!-- Heading -->
    </header>

    <!-- cart + summary -->
    @php
        $totalHarga = 0; // Inisialisasi variabel totalHarga
    @endphp
    <section class="bg-light my-5">
        <div class="container">
            <div class="row">
                <!-- cart -->
                @php
                    $statsFalse = false;
                    $productIds = [];

                @endphp
                <div class="col-lg-9">
                    <div class="card border shadow-0">
                        <div class="m-4">
                            <h4 class="card-title mb-4">Your shopping cart</h4>
                            @foreach ($cart as $items)
                                {{-- {{ $items['status'] }} --}}
                                @if (!$items['status'])
                                    @php
                                        $statsFalse = true;
                                        $productIds[] = $items['_id'];
                                    @endphp
                                    <div class="row gy-3 mb-4">
                                        <div class="col-lg-5">
                                            <div class="me-lg-5">
                                                <div class="d-flex">
                                                    <img src="storage/images/{{ $items['produk_detail']['gambar_barang'] }}"
                                                        class="border rounded me-3" style="width: 96px; height: 96px;" />
                                                    <div class="col">
                                                        <a href="#" class="">{{ $items['produk_detail']['nama_barang'] }}</a>
                                                        <p class="text-muted">{{ $items['produk_detail']['kategori'] }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="col-lg-2 col-sm-6 col-6 d-flex flex-row flex-lg-column flex-xl-row text-nowrap">
                                            <div class="">
                                                <label for="">Qty</label>
                                                <p>{{ $items['jumlah_barang'] }}</p>
                                            </div>
                                        </div>
                                        <div
                                            class="col-lg-2 col-sm-6 col-6 d-flex flex-row flex-lg-column flex-xl-row text-nowrap">
                                            <div class="">
                                                @php
                                                    $totalHarga += $items['produk_detail']['harga'] * $items['jumlah_barang']
                                                @endphp

                                                <text class="h6">@currency($items['produk_detail']['harga'] * $items['jumlah_barang'])</text> <br />
                                                <small class="text-muted text-nowrap"> @currency($items['produk_detail']['harga']) / per satuan </small>
                                            </div>
                                        </div>
                                        <div
                                            class="col-lg col-sm-6 d-flex justify-content-sm-center justify-content-md-start justify-content-lg-center justify-content-xl-end mb-2">
                                            <div class="float-md-end">
                                                <form action="/delete-cart/{{ $items['_id'] }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-light border text-danger icon-hover-danger" type="submit">Remove</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="border-top pt-4 mx-4 mb-4">
                            <p><i class="fas fa-truck text-muted fa-lg"></i> Pengiriman Gratis dalam 1-2 minggu</p>
                            <p class="text-muted">
                                Baca lebih teliti, agar tidak salah saat pembelian
                            </p>
                        </div>
                    </div>
                </div>
                <!-- cart -->
                <!-- summary -->
                <div class="col-lg-3">
                    <div class="card mb-3 border shadow-0">
                        <div class="card-body">
                            <form>
                                <div class="form-group">
                                    <label class="form-label">Have coupon?</label>
                                    <select id="voucher" name="voucher" class="form-select" aria-label="Default select example" required>
                                        <option value="0" selected disabled hidden>Pilih Voucher</option>
                                    @foreach ($voucher as $items)
                                        <option value="{{ $items->potongan_diskon }}">{{ $items->nama_voucher }}</option>
                                    @endforeach
                                    </select>
                                    <span class="fs-6 text-danger">Perhatikan, Voucher tidak bisa dipilih ke default (0) kembali jika sudah memilih</span>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card shadow-0 border">
                        <div class="card-body">
                            <form action="/cart/transaction" method="POST">
                                @csrf
                                <input type="hidden" name="idpembeli" value="{{ auth()->user()->_id }}">
                                <div class="d-flex justify-content-between">
                                    <p class="mb-2">Total price:</p>
                                    <p class="mb-2">@currency($totalHarga)</p>
                                </div>
                                <div id="discountSection" class="d-flex justify-content-between">
                                    <p class="mb-2">Discount:</p>
                                    <p id="discountValue" class="mb-2 text-success">0 %</p>
                                </div>
                                <hr />
                                <div id="totalPriceSection" class="d-flex justify-content-between">
                                    <p class="mb-2">Total price:</p>
                                    <p id="totalPriceDisplay" class="mb-2 fw-bold" data-total-price="{{ $totalHarga }}">@currency($totalHarga)</p>
                                    <input type="hidden" id="totalPriceInput" class="fw-bold hiddens" name="totalPrice" value="{{ $totalHarga }}">
                                </div>
                                <label class="form-label mt-2">Pilih Jenis Pembayaran</label>
                                <div id="totalPriceSection" class="d-flex justify-content-between">
                                    <select class="form-select" id="jenispembayaran" name="jenispembayaran" required>
                                        <option value="" selected disabled hidden>Pilih Pembayaran</option>
                                        @foreach ($jenisPembayaran as $items)
                                            <option value="{{ $items->_id }}" data-no-va="{{ $items->no_va }}">{{ $items->nama_pembayaran }}</option>
                                            {{-- <input type="hidden" value="{{ $items->no_va }}" name="no_va" id="no_va"> --}}
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Hidden input untuk menyimpan no_va -->
                                <input type="hidden" name="no_va" id="no_va">
                                <input type="hidden" name="productIds" value="{{ json_encode($productIds) }}">
    
                                <label class="form-label mt-2">Pilih Jenis Kurir</label>
                                <div id="totalPriceSection" class="d-flex justify-content-between">
                                    <select class="form-select" id="kurir" name="kurir" required>
                                        <option value="" selected disabled hidden>Pilih Kurir</option>
                                        <option value="JNE">JNE</option>
                                        <option value="JNT">JNT</option>
                                        <option value="SICEPAT">SICEPAT</option>
                                    </select>
                                </div>

                                <label class="mb-0">Alamat</label>
                                <div id="" class="d-flex justify-content-between">
                                    <input type="text" id="alamat" name="alamat" placeholder="Masukkan Alamat" class="form-control" required/>
                                </div>
    
                                <div class="mt-3">
                                    @php
                                        // Logika untuk menentukan apakah tombol dan link harus dinonaktifkan
                                        $disableButton = $statsFalse ? '' : 'disabled';
                                    @endphp

                                    <button class="btn btn-primary w-100 shadow-0 mb-2" type="submit" {{ $disableButton }}>Beli</button>
                                    <a href="/" class="btn btn-danger w-100 border mt-2">Back to shop</a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <!-- summary -->
            </div>
        </div>
    </section>

    <!-- cart + summary -->
    
    <!-- Recommended -->

    <!-- info section -->
    @include('layouts.Footer')
    <!-- footer section -->

    <!-- jQery -->
    <script src="storage/js/jquery-3.4.1.min.js"></script>
    <!-- bootstrap js -->
    <script src="storage/js/bootstrap.js"></script>
    <!-- custom js -->
    <script src="storage/js/custom.js"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script>
        // Menangani perubahan pada elemen select
        $('#jenispembayaran').change(function () {
            // Mengambil nilai data-no-va dari opsi yang dipilih
            var selectedNoVa = $(this).find(':selected').data('no-va');
    
            // Mengatur nilai hidden input no_va
            $('#no_va').val(selectedNoVa);
        });
    </script>
    
    <script>
        $(document).ready(function () {
            // Menangkap perubahan pada elemen select dengan id 'voucher'
            $('#voucher').change(function () {
                var selectedDiscount = $(this).val(); // Mendapatkan potongan diskon yang dipilih
                var totalHarga = {{ $totalHarga }}; // Mendapatkan total harga dari PHP

                // // Menghitung total harga setelah diskon
                // var discountedPrice = totalHarga - (totalHarga * selectedDiscount / 100);

                // // Mengupdate elemen Discount
                // $('.text-success').text(selectedDiscount + ' %');

                // // Mengupdate elemen Total price setelah diskon
                // $('.fw-bold').text('Rp ' + discountedPrice.toLocaleString('id-ID'));
                // var totalHarga = $('#totalPriceDisplay').data('total-price'); // Mengambil total harga dari atribut data

                // Menghitung total harga setelah diskon
                var discountedPrice = totalHarga - (totalHarga * selectedDiscount / 100);

                // Mengupdate elemen Discount
                $('.text-success').text(selectedDiscount + ' %');

                // Mengupdate elemen Total price setelah diskon
                $('#totalPriceDisplay').text('Rp ' + discountedPrice.toLocaleString('id-ID'));

                // Update nilai pada input hidden
                $('#totalPriceInput').val(discountedPrice);
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>


</body>

</html>
