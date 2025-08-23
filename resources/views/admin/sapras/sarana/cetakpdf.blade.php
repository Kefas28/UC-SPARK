<body onload="javascript:window.print()" style="margin:0 auto; width: 1000px">
    <div style="margin-left: 20px"></div>

    <!-- Watermark for the document -->
    <div
        style="margin: auto; top:20%; left: 20%; display:block; position:absolute;
        opacity: 0.05; font-size: 200pt; filter: alpha(opacity=20);">
        <label>ASLI</label>
    </div>

    <p>&nbsp;</p>

    <!-- Logo and Header Information -->
    <img src="{{ asset('assets_cetak/logo.png') }}" style="width: 10%; float:left;">
    <table width="90%" cellpadding="0" cellspacing="0">
        <tr>
            <td>
                <div align="center">
                    <font size="8"><b>Universitas Catur Insan Cendekia</b></font>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div align="center">
                    <font size="5"><b>Jl. Kesambi No.202, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat
                            45133</b></font>
                </div>
            </td>
        </tr>
    </table>
    <br>
    <hr>

    <!-- Judul Laporan -->
    <br>
    <div style="font-size: 32px; text-align: center; text-decoration: underline; margin-bottom: 10px;">
        Laporan Sarana
    </div>

    <!-- Info Lokasi -->
    <div style="text-align: center; font-size: 16px; margin-bottom: 20px;">
        {{ $selectedKampus ? 'Kampus: ' . $selectedKampus->lokasi : 'Kampus: -' }} |
        {{ $selectedGedung ? 'Gedung: ' . $selectedGedung->nama : 'Gedung: -' }} |
        {{ $selectedRuang ? 'Ruang: ' . $selectedRuang->nama : 'Ruang: -' }}
        <!-- Info Periode dan Tanggal Cetak -->
        <div style="text-align: center; font-size: 14px; margin-bottom: 20px;">
            @if ($periode)
                Periode: {{ $periode }} |
            @endif
            Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d F Y') }}
        </div>
    </div>


    <p>&nbsp;</p>

    <!-- Table of Sarana Data -->
    <table style="border: 1px solid gray;" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <th style="border-right: 1px solid gray;">No.</th>
            <th style="border-right: 1px solid gray;">Kode Sarana</th>
            <th style="border-right: 1px solid gray;">Nama Sarana</th>
            <th style="border-right: 1px solid gray;">Merk/Tipe Detil</th>
            <th style="border-right: 1px solid gray;">Satuan</th>
            <th style="border-right: 1px solid gray;">Tanggal Perolehan</th>
            <th style="border-right: 1px solid gray;">Kondisi</th>
            <th style="border-right: 1px solid gray;">Gambar</th>
        </tr>

        <!-- Loop through sarana data -->
        @foreach ($saranas as $index => $sarana)
            <tr align="center">
                <td align="center" style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $index + 1 }}
                </td>
                <td align="center" style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ optional($sarana->ruang->gedung->kampus)->kode .
                        '.' .
                        optional($sarana->ruang->gedung)->kode .
                        '.' .
                        optional($sarana->ruang)->kode .
                        '.' .
                        \Carbon\Carbon::parse($sarana->tanggal_perolehan)->format('y') .
                        '.' .
                        optional($sarana->jenissarana->kategorisarana)->kode .
                        optional($sarana->jenissarana)->kode .
                        '.' .
                        $sarana->kode }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $sarana->jenisSarana->nama }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $sarana->merk_tipe_detil }}
                </td>
                <td align="center" style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $sarana->satuan }}
                </td>
                <td align="center" style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ \Carbon\Carbon::parse($sarana->tanggal_perolehan)->format('d-m-Y') }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $sarana->kondisi }}
                </td>
                <!-- Check if there is an image for the sarana -->
                <td align="center" style="border-top: 1px solid gray; padding: 3px 5px;">
                    @if ($sarana->img)
                        <img src="{{ $sarana->img ? asset($sarana->img) : asset('images/default-building.png') }}"
                            alt="Gambar Ruang"
                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;" />
                    @else
                        <span>Tidak Ada Gambar</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>

    <p>&nbsp;</p>

    <!-- Signature Section -->
    <table style="float: right; text-align: right;" cellpadding="0" cellspacing="0">
        <tr>
            <td>
                Cirebon, {{ \Carbon\Carbon::now()->format('d F Y') }}
            </td>
        </tr>
        <tr>
            <td>
                Bagian Sarana dan Prasarana,
                <div style="margin: 10px 0;">
                    <img src="{{ asset('assets_cetak/ttd.png') }}" style="width: 120px; height: auto;">
                </div>
                <u>Willy Eka Septian, S.Kom., M.Kom</u>
            </td>
        </tr>
    </table>

</body>
