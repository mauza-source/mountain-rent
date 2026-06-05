<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Booking | M.A OUTDOOR</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { 
            background-color: #f8fafc; 
            color: #1e293b; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .navbar-custom { 
            background-color: #0c1f16; 
            border-bottom: 1px solid rgba(82, 183, 136, 0.15); 
        }
        .card-custom { 
            border: 1px solid #e2e8f0; 
            border-radius: 16px; 
            background: #ffffff; 
        }
        .form-booking-custom {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.9rem;
        }
        .form-booking-custom:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #5cf772;
            color: #ffffff;
            box-shadow: none;
        }
    </style>
</head>
<body class="py-5">

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-ma.png') }}" alt="M.A Outdoor Logo" style="height: 35px; width: auto;">
                <span><span style="color: #5cf772;">M.A</span> OUTDOOR</span>
            </a>
            <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Tambah Alat Lagi
            </a>
        </div>
    </nav>

    <div class="container mt-5 pt-4">
        
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert" style="background-color: #1b4332; color: #ffffff;">
            <i class="fa-solid fa-circle-check text-warning me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <h3 class="fw-bold text-dark mb-4"><i class="fa-solid fa-basket-shopping text-success me-2"></i>Daftar Sewa Alat Lu</h3>

        @if(session('cart') && count(session('cart')) > 0)
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card card-custom p-4 shadow-sm">
                        <div class="table-responsive">
                            <table class="table align-middle border-0">
                                <thead>
                                    <tr class="text-muted small border-bottom">
                                        <th class="pb-3">Nama Alat Camping</th>
                                        <th class="pb-3">Harga/Hari</th>
                                        <th class="pb-3 text-center">Jumlah</th>
                                        <th class="pb-3 text-end">Subtotal</th>
                                        <th class="pb-3 text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php 
                                        $total = 0; 
                                        $waText = "Halo M.A Outdoor, Saya mau booking sewa alat camping berikut:\n\n"; 
                                    @endphp
                                    
                                    @foreach(session('cart') as $id => $details)
                                        @php 
                                            $name = $details['name'] ?? 'Alat Camping';
                                            $price = $details['price'] ?? 0;
                                            $quantity = $details['quantity'] ?? 1;
                                            
                                            $subtotal = $price * $quantity; 
                                            $total += $subtotal;
                                            $waText .= "⛺ *" . $name . "*\n   Jumlah: " . $quantity . " Unit\n   Tarif: Rp " . number_format($subtotal, 0, ',', '.') . "/hari\n\n";
                                        @endphp
                                        <tr class="border-bottom">
                                            <td class="py-3">
                                                <span class="fw-bold text-dark d-block" style="font-size: 1rem;">{{ $name }}</span>
                                                <span class="text-muted small">Kondisi: Bersih & Steril</span>
                                            </td>
                                            <td class="py-3 text-muted">Rp {{ number_format($price, 0, ',', '.') }}</td>
                                            <td class="py-3 text-center fw-bold">{{ $quantity }}x</td>
                                            <td class="py-3 text-success fw-bold text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                            
                                            <td class="text-end">
                                                <a href="{{ route('remove.from.cart', $id) }}" class="btn btn-sm btn-outline-danger border-0 rounded-circle p-2" title="Hapus Barang">
                                                    <i class="fa-regular fa-trash-can fs-5"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @php 
                                        $waTextBase = $waText . "*Total Estimasi Sewa:* Rp " . number_format($total, 0, ',', '.') . "/hari\n\n"; 
                                    @endphp
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 p-4 shadow-sm text-white rounded-4" style="background-color: #0c1f16;">
                        <h5 class="fw-bold mb-3" style="color: #5cf772;">Ringkasan Sewa</h5>
                        <div class="d-flex justify-content-between mb-3 border-bottom border-secondary pb-3">
                            <span class="text-secondary">Total / Hari</span>
                            <span class="fw-bold fs-4 text-warning">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <!-- TAMBAHAN FORM INPUT DINAMIS BIAYA & DETAIL TRIP -->
                        <div class="mb-3">
                            <label class="form-label small text-secondary fw-bold">Nama Penyewa</label>
                            <input type="text" id="nama_penyewa" class="form-control form-booking-custom" placeholder="Masukkan nama lu...">
                        </div>
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="form-label small text-secondary fw-bold">Mulai Sewa</label>
                                <input type="date" id="tgl_mulai" class="form-control form-booking-custom">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-secondary fw-bold">Selesai Sewa</label>
                                <input type="date" id="tgl_selesai" class="form-control form-booking-custom">
                            </div>
                        </div>
                        
                        <p class="small text-muted mb-4">Nota otomatis di-generate rapi. Klik tombol di bawah untuk mengirim langsung ke WhatsApp Admin M.A Outdoor.</p>
                        
                        <!-- JAVASCRIPT TRIGGER UNTUK UPDATE TEXT WA SECARA REALTIME -->
                        <a href="#" id="btn-checkout-wa" target="_blank" class="btn btn-success w-100 fw-bold py-3 rounded-3 d-flex align-items-center justify-content-center gap-2" style="background-color: #2d6a4f; border: none;">
                            <i class="fa-brands fa-whatsapp fs-5"></i> Kirim Format Sewa ke WA
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="card card-custom text-center py-5 shadow-sm">
                <div class="card-body">
                    <i class="fa-regular fa-folder-open display-2 text-muted mb-3"></i>
                    <h5 class="fw-bold text-secondary">Keranjang Lu Masih Kosong, Cok!</h5>
                    <p class="text-muted small mb-4">Yuk, balik ke katalog depan dan pilih alat muncak andalan lu terlebih dahulu.</p>
                    <a href="{{ url('/') }}" class="btn btn-success rounded-pill px-4" style="background-color: #1b4332; border: none;">Lihat Koleksi Alat</a>
                </div>
            </div>
        @endif
    </div>

    <!-- SCRIPT BOOTSTRAP + JAVASCRIPT SAKTI FORM WA -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btnWa = document.getElementById('btn-checkout-wa');
            if (btnWa) {
                // Teks dasar dari laravel loop
                const baseText = `{!! rawurlencode($waTextBase) !!}`;
                
                function updateWaLink() {
                    const nama = encodeURIComponent(document.getElementById('nama_penyewa').value || '-');
                    const mulai = encodeURIComponent(document.getElementById('tgl_mulai').value || '-');
                    const selesai = encodeURIComponent(document.getElementById('tgl_selesai').value || '-');
                    
                    let tambahanText = encodeURIComponent(`👤 *Detail Penyewa:*\n- Nama: `) + nama + 
                                       encodeURIComponent(`\n- Rentang Trip: `) + mulai + encodeURIComponent(` s/d `) + selesai +
                                       encodeURIComponent(`\n\nApakah unit di atas tersedia untuk tanggal tersebut, Min?`);
                    
                    btnWa.href = "https://wa.me/6289606981787?text=" + baseText + tambahanText;
                }

                // Jalankan fungsi setiap kali user mengetik atau memilih tanggal
                document.getElementById('nama_penyewa').addEventListener('input', updateWaLink);
                document.getElementById('tgl_mulai').addEventListener('change', updateWaLink);
                document.getElementById('tgl_selesai').addEventListener('change', updateWaLink);
                
                // Inisialisasi link awal
                updateWaLink();
            }
        });
    </script>
</body>
</html>