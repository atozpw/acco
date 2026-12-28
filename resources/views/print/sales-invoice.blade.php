<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Invoice Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <style type="text/css">
        .main-content {
            width: 800px;
            font-size: 14px;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            min-height: calc(100vh - 55px);
        }

        @media (max-width: 992px) {
            .main-content {
                width: 100% !important;
            }
        }

        .cetak-footer {
            position: fixed;
            bottom: 0px;
        }
    </style>
    <style type="text/css">
        @media print {
            body {
                font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            }

            .main-content {
                min-height: 100vh;
            }

            .hide {
                display: none;
            }

            .new-page {
                page-break-before: always;
            }
        }
    </style>
</head>

<body>
    <nav class="hide">
        <div class="container-fluid px-0">
            <div class="shadow-sm d-flex justify-content-end pe-4 py-2">
                <button type="button" onclick="libPrint()" class="btn btn-success btn-sm"
                    style="padding: 0.5rem 1rem !important; border-radius: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-printer" viewBox="0 0 16 16">
                        <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1" />
                        <path
                            d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1" />
                    </svg> Cetak
                </button>
            </div>
        </div>
    </nav>
    <div class="container-fluid px-0">
        <div class="main-content d-flex flex-column mx-auto py-2 px-3">
            {{-- Kop Surat --}}
            <div class="d-flex align-items-center mb-3 pb-3" style="border-bottom: 1px solid #ccc;">
                <div>
                    <img src="{{ asset('logo.png') }}" alt="Logo" style="max-height: 70px; max-width: 150px; object-fit: contain;">
                </div>
                <div class="flex-grow-1 ps-3">
                    <h2 class="mb-1" style="font-weight: bold; font-size: 14px;">PT. ARDANA BALAKOSA PRATAMA</h2>
                    <p class="mb-0" style="font-size: 11px;">Jl. Raya Hankam No. 10A RT. 005 RW.008, Kel. Jatimurni, Kec. Pondok Melati, Kota Bekasi</p>
                    <p class="mb-0" style="font-size: 11px;">Phone: 0851 2116 9627 | Email: info@ardanabalakosapratama.co.id | Web: ardanabalakosapratama.co.id</p>
                </div>
                <div style="width: 70px;"></div>
            </div>

            {{-- Header --}}
            <div class="text-center my-4">
                <h3 class="mb-0" style="font-weight: 600; font-size: 18px;">INVOICE PENJUALAN</h3>
            </div>

            {{-- General Information --}}
            <div class="row mb-4">
                <div class="col-7">
                    <table class="table table-borderless table-sm"
                        style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 0;">
                        <tr>
                            <td>Kepada :</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600;">{{ $payload['contact']['name'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>{{ $payload['contact']['address'] ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-5">
                    <table class="table table-borderless table-sm"
                        style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 0;">
                        <tr>
                            <td style="width: 120px;">Nomor Invoice</td>
                            <td style="width: 16px;">:</td>
                            <td>{{ $payload['reference_no'] }}</td>
                        </tr>
                        <tr>
                            <td style="width: 120px;">Tanggal Invoice</td>
                            <td style="width: 16px;">:</td>
                            <td>{{ $payload['formatted_date'] ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-12">
                    <table class="table table-borderless table-sm"
                        style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 0; margin-top: 20px">
                        <tr>
                            <td style="width: 60px;">Uraian</td>
                            <td style="width: 16px;">:</td>
                            <td>{{ $payload['description'] && trim($payload['description']) ? $payload['description'] : '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Details Table --}}
            <div class="mb-4">
                <table class="table table-bordered table-sm" style="margin-bottom: 0;">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start" style="width: 100px">Kode Produk</th>
                            <th class="text-start" style="min-width: 180px">Nama Produk</th>
                            <th class="text-end" style="width: 70px">Quantity</th>
                            <th class="text-end" style="width: 120px">Harga Satuan</th>
                            @if ($payload['discount_amount'])
                            <th class="text-end" style="width: 60px">Diskon</th>
                            @endif
                            <th class="text-end" style="width: 120px">Jumlah Harga</th>
                            <th class="text-end" style="width: 60px">Pajak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payload['details'] as $detail)
                            <tr>
                                <td class="text-start">{{ $detail['product']['code'] ?? '-' }}</td>
                                <td class="text-start">{{ $detail['product']['name'] ?? '-' }}</td>
                                <td class="text-end">
                                    {{ number_format($detail['qty'], 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    Rp {{ number_format($detail['price'], 0, ',', '.') }}
                                </td>
                                @if ($payload['discount_amount'])
                                <td class="text-end">
                                    {{ number_format($detail['discount_percent'], 2, ',', '.') }}%
                                </td>
                                @endif
                                <td class="text-end">
                                    Rp {{ number_format($detail['amount'], 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    @if($detail['tax_rate'])
                                        {{ number_format($detail['tax_rate'], 2, ',', '.') }}%
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada detail invoice.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Summary --}}
            <div class="mb-4" style="margin-left: auto; width: 400px;">
                <table class="table table-borderless table-sm"
                    style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 0;">
                    <tr>
                        <td style="padding: 6px 0; width: 250px;">Jumlah</td>
                        <td style="padding: 6px 0; width: 30px; text-align: center;">:</td>
                        <td style="padding: 6px 0; text-align: right;">
                            Rp {{ number_format((float) $payload['amount'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @if ($payload['discount_amount'])
                    <tr>
                        <td style="padding: 6px 0;">Diskon ({{ number_format((float) $payload['discount_percent'], 2, ',', '.') }}%)</td>
                        <td style="padding: 6px 0; text-align: center;">:</td>
                        <td style="padding: 6px 0; text-align: right;">
                            Rp {{ number_format((float) $payload['discount_amount'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 6px 0;">Dasar Pengenaan Pajak</td>
                        <td style="padding: 6px 0; text-align: center;">:</td>
                        <td style="padding: 6px 0; text-align: right;">
                            Rp {{ number_format((float) $payload['amount'] * 11 / 12, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0;">Pajak</td>
                        <td style="padding: 6px 0; text-align: center;">:</td>
                        <td style="padding: 6px 0; text-align: right;">
                            Rp {{ number_format((float) $payload['tax_amount'], 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr style="font-weight: 600; border-top: 1px solid #ccc; border-bottom: 1px solid #ccc;">
                        <td style="padding: 6px 0;">Total</td>
                        <td style="padding: 6px 0; text-align: center;">:</td>
                        <td style="padding: 6px 0; text-align: right;">
                            Rp {{ number_format((float) $payload['total'], 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>

            <div class="my-4" style="margin-left: auto; width: 200px;">
                Hormat Kami,<br>
                PT. Ardana Balakosa Pratama<br><br><br><br>
                <u>( Nabila Nur Afifah Supardi, SE )</u><br>
                Direktur
            </div>

            <div class="my-4" style="font-family: 'Courier New', monospace;">
                Transfer by :<br>
                <table class="table table-borderless table-sm">
                    <tr>
                        <td class="p-0" style="width: 100px">No. Rek</td>
                        <td class="p-0" style="width: 16px;">:</td>
                        <td class="p-0">...</td>
                    </tr>
                    <tr>
                        <td class="p-0" style="width: 100px">Bank</td>
                        <td class="p-0" style="width: 16px;">:</td>
                        <td class="p-0">Bank Mandiri</td>
                    </tr>
                    <tr>
                        <td class="p-0" style="width: 100px">A.n.</td>
                        <td class="p-0" style="width: 16px;">:</td>
                        <td class="p-0">PT. Ardana Balakosa Pratama</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <script>
        function libPrint() { window.print(); }
    </script>
</body>

</html>
