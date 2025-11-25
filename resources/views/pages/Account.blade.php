<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Account</title>
    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="/css/bootstrap.css" />

    <!-- fonts style -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <!-- range slider -->

    <!-- font awesome style -->
    <link href="storage/css/font-awesome.min.css" rel="stylesheet" />

    <!-- Custom styles for this template -->
    <link href="storage/css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="storage/css/responsive.css" rel="stylesheet" />
    <link href="storage/css/rating.css" rel="stylesheet" />

    <link href="storage/css/cart.css" rel="stylesheet" />
    <link href="storage/css/review.css" rel="stylesheet" />

    <link rel="stylesheet" media="all" href="storage/css/styles.css" />
    <link rel="stylesheet" media="all" href="storage/css/bootstrap.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css" />
</head>

<body class="sub_page">

    <header>
        <div class="hero_area">
            <!-- header section strats -->
            @include('layouts.Header')
            <!-- end header section -->
        </div>
        <!-- Heading -->
    </header>

    <div class="container my-5">
        <div class="card border-secondary mx-auto" style="max-width: 400px;">
            <div class="card-header bg-white">
                <h5 class="card-title text-center">Informasi Akun</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <strong class="mb-2">Nama</strong>
                            <p class="mb-2">{{ $users->name }}</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <strong class="mb-2">Tanggal Lahir</strong>
                            <p class="mb-2">{{ $users->tanggal_lahir }}</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <strong class="mb-2">Kelamin</strong>
                            <p class="mb-2">{{ $users->gender }}</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <strong class="mb-2">Email</strong>
                            <p class="mb-2">{{ $users->email }}</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <strong class="mb-2">Nomor HP</strong>
                            <p class="mb-2">{{ $users->no_hp }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-center">
                <button type="button" class="btn btn-outline-secondary" data-toggle="modal"
                    data-target="#editModal">Edit</button>
            </div>
        </div>
    </div>

    <section style="background-color: #eee;">
        <div class="container py-5">
            <h5 class="mb--20 text-center">Riwayat Pembelian</h5>
            <div class="row justify-content-center mb-3">
                <div class="col-md-12 col-xl-10">
                    @foreach ($checkoutsF as $itemsFalse)
                        {{-- {{ $itemsFalse }} --}}
                        <div class="card shadow-0 border mb-4" style="border-radius: 15px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-lg-3 col-xl-3 mb-4 mb-lg-0">
                                        <div class="bg-image hover-zoom ripple rounded ripple-surface">
                                            <!-- <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/E-commerce/Products/img%20(4).webp" class="w-100" /> -->
                                            <img src="storage/images/belomdibayar.png"
                                                style="height: 125px; width: 125px;" class="w-100 h-100" />
                                            <a href="#!">
                                                <div class="hover-overlay">
                                                    <div class="mask"
                                                        style="background-color: rgba(253, 253, 253, 0.15);"></div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-xl-6">
                                        <h5>Pembelian {{ $loop->iteration }}</h5>
                                        <div class="mt-1 mb-0 text-muted small">
                                            <span>Nomor VA:</span>
                                        </div>
                                        <div class="mb-2 text-muted small">
                                            <span>{{ $itemsFalse->no_va }}</span>
                                        </div>
                                        <p class="text-truncate mb-4 mb-md-0">
                                            Status:
                                        <p class="text-danger">Belum Dibayar</p>
                                        </p>
                                    </div>
                                    <div
                                        class="col-md-6 col-lg-3 col-xl-3 border-sm-start-none border-start d-flex flex-column justify-content-between">
                                        <div class="mb-1">
                                            <h7>Total Belanja</h7>
                                            <h4 class="mb-1 me-1">@currency($itemsFalse->total_harga)</h4>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <form action="/va-check" method="POST">
                                                @csrf
                                                <input type="text" id="payva" name="payva"
                                                    placeholder="Masukan Nomor VA Sesuai yang telah ditentukan"
                                                    class="form-control mb-2 border-primary" />
                                                <input type="hidden" id="idco" name="idco"
                                                    value="{{ $itemsFalse->_id }}">
                                                <button class="btn btn-success btn-lg" type="submit">Bayar</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @php
                        $idProduk = null;
                        $idCart = null;
                    @endphp
                    @foreach ($record as $items)
                        @php
                            $idProduk = $items['produk_detail']['_id'];
                            $idCart = $items['_id'];
                        @endphp
                        <div class="card shadow-0 border mb-4" style="border-radius: 15px;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-lg-3 col-xl-3 mb-4 mb-lg-0">
                                        <div class="bg-image hover-zoom ripple rounded ripple-surface">
                                            <img src="storage/images/udahdibayar.png"
                                                style="height: 125px; width: 125px;" class="w-100 h-100" />
                                            <a href="#!">
                                                <div class="hover-overlay">
                                                    <div class="mask"
                                                        style="background-color: rgba(253, 253, 253, 0.15);"></div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-xl-6">
                                        <h5>Pembelian {{ $loop->iteration }}</h5>
                                        <div class="mt-1 mb-0 text-muted small">
                                            <span>Barang :</span>
                                        </div>
                                        <div class="mb-2 text-muted small">
                                            <span><strong>{{ $items['produk_detail']['nama_barang'] }}</strong></span>
                                        </div>
                                        <p class="text-truncate mb-4 mb-md-0">
                                            Status:
                                        <p class="text-success">
                                            @if ($items['status'])
                                                Lunas
                                            @endif
                                        </p>
                                        </p>
                                    </div>
                                    <div
                                        class="col-md-6 col-lg-3 col-xl-3 border-sm-start-none border-start d-flex flex-column justify-content-between">
                                        <div class="mb-1">
                                            <h7>Total Belanja</h7>
                                            <h4 class="mb-1 me-1">@currency($items['jumlah_barang'] * $items['produk_detail']['harga'])</h4>
                                        </div>
                                        <div class="mb-1">
                                            <h7>Jumlah Barang Dibeli</h7>
                                            <h4 class="mb-1 me-1">{{ $items['jumlah_barang'] }}</h4>
                                        </div>
                                        <div class="d-flex flex-column">
                                            @php
                                                $statsBtn = false;
                                            @endphp
                                            @if($items['statusReview'])
                                                <button type="button" class="btn btn-success" disabled>Review sudah diberikan</button>
                                            @else
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal_{{ $loop->index }}">
                                                    Berikan Review
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Pop-up Review -->
                        <div class="modal fade" id="reviewModal_{{ $loop->index }}" tabindex="-1" aria-labelledby="reviewModalLabel_{{ $loop->index }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="reviewModalLabel">Beri Ulasan</h5>
                                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Form Review -->
                                        <form id="reviewForm" action="/ulasan-store" method="POST">
                                            @csrf
                                            <input type="hidden" name="idProduk" value="{{ $idProduk }}">
                                            <input type="hidden" name="idCart" value="{{ $idCart }}">
                                            <input type="hidden" id="idPembeli" name="idPembeli" value="{{ auth()->user()->_id }}">
                                            <div class="col">
                                                <div style="font-size: 5px; display: flex; justify-content: center;"
                                                    class="text-secondary">
                                                    <span onclick="gfg(1, {{ $loop->index }})" class="star">★</span>
                                                    <span onclick="gfg(2, {{ $loop->index }})" class="star">★</span>
                                                    <span onclick="gfg(3, {{ $loop->index }})" class="star">★</span>
                                                    <span onclick="gfg(4, {{ $loop->index }})" class="star">★</span>
                                                    <span onclick="gfg(5, {{ $loop->index }})" class="star">★</span>
                                                </div>
                                                <h3 id="output_{{ $loop->index }}" class="text-center mb-5">___</h3>
                                            </div>

                                            <div class="mb-3">
                                                <label for="reviewDescription" class="form-label">Berikan ulasan untuk produk ini</label>
                                                <!-- Input deskripsi review menggunakan textarea -->
                                                <textarea class="form-control" name="reviewDescription" id="reviewDescription" rows="3"
                                                    placeholder="Tulis deskripsi Anda mengenai produk ini" required></textarea>
                                            </div>
                                            <input type="hidden" id="ratingValue_{{ $loop->index }}" name="ratingValue" value="">
                                            <button type="submit" class="btn btn-primary">Kirim Review</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {{-- @endforeach --}}

                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Informasi Akun</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="/myaccount-edit/{{ $users->_id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="editNama">Nama</label>
                            <input type="text" class="form-control" id="editNama" name="editNama"
                                placeholder="Masukkan Nama" value="{{ $users->name }}">
                        </div>
                        <div class="form-group">
                            <label for="editTanggalLahir">Tanggal Lahir</label>
                            <input class="input--style-4 js-datepicker form-control" type="date"
                                name="tanggal_lahir" value="{{ $users->tanggal_lahir }}">
                            <i class="zmdi zmdi-calendar-note input-icon js-btn-calendar"></i>
                        </div>
                        <div class="form-group">
                            <label for="editKelamin">Kelamin</label>
                            <select name="editKelamin" id="editKelamin" class="form-control">
                                <option value="Pria" {{ $users->gender == 'Pria' ? 'selected' : '' }}>Pria</option>
                                <option value="Wanita" {{ $users->gender == 'Wanita' ? 'selected' : '' }}>Wanita
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editEmail">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="editEmail"
                                placeholder="Masukkan Email" value="{{ $users->email }}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="editNomorHP">Nomor HP</label>
                            <input type="tel" class="form-control" id="editNomorHP"
                                placeholder="Masukkan Nomor HP" name="editNomorHP" value="{{ $users->no_hp }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // script.js

        // To access the stars
        let stars = document.getElementsByClassName("star");
        let output = document.getElementById("output");

        // Function to update rating
        function gfg(n, index) {
            remove(index);
            let ratingText = "";

            for (let i = 0; i < n; i++) {
                let cls = "star";
                if (n == 1) cls += " one";
                else if (n == 2) cls += " two";
                else if (n == 3) cls += " three";
                else if (n == 4) cls += " four";
                else if (n == 5) cls += " five";
                document.querySelector(`#reviewModal_${index} .star:nth-child(${i + 1})`).className = cls;
            }

            

            // Update output for the current loop
            let output = document.getElementById(`output_${index}`);
            switch (n) {
                case 1:
                    ratingText = "Sangat Buruk";
                    break;
                case 2:
                    ratingText = "Buruk";
                    break;
                case 3:
                    ratingText = "Biasa";
                    break;
                case 4:
                    ratingText = "Bagus";
                    break;
                case 5:
                    ratingText = "Sangat Bagus";
                    break;
                default:
                    ratingText = "";
                    break;
            }

            output.innerText = ratingText;

            // Set the correct rating input
            document.querySelector(`#reviewModal_${index} #ratingValue_${index}`).value = n;

            // Menyimpan nilai rating ke dalam input tersembunyi
            // document.getElementById("ratingValue").value = n;
            document.getElementById(`output_${index}`).innerText = ratingText;

            // Set the correct rating input
            document.querySelector(`#reviewModal_${index} #ratingValue_${index}`).value = n;
        }


        // To remove the pre-applied styling
        function remove(index) {
            let stars = document.querySelectorAll(`#reviewModal_${index} .star`);
            stars.forEach(star => {
                star.className = "star";
            });
        }

    </script>



</body>

</html>
