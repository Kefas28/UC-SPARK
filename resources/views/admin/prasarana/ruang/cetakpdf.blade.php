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

    <!-- Report Title -->
    <label>
        <font size="6"><u>
                <center>Laporan Ruang</center>
            </u></font>
    </label>
    <p>&nbsp;</p>

    <!-- Table of Sarana Data -->
    <table style="border: 1px solid gray;" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <th style="border-right: 1px solid gray;">No.</th>
            <th style="border-right: 1px solid gray;">Kode Ruang</th>
            <th style="border-right: 1px solid gray;">Nama Ruang</th>
            <th style="border-right: 1px solid gray;">Gedung</th>
            <th style="border-right: 1px solid gray;">Kampus</th>
            <th style="border-right: 1px solid gray;">Kapasitas</th>
            <th style="border-right: 1px solid gray;">Status Kondisi</th>
            <th style="border-right: 1px solid gray;">Status Mahasiswa</th>
            <th style="border-right: 1px solid gray;">Status Dosen</th>
            <th style="border-right: 1px solid gray;">Gambar</th>
        </tr>

        @foreach ($ruangs as $index => $ruang)
            <tr align="center">
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $index + 1 }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $ruang->kode }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $ruang->nama }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ optional($ruang->gedung)->nama }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ optional($ruang->gedung->kampus)->lokasi }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $ruang->kapasitas }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $ruang->status_kondisi }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $ruang->status_mahasiswa }}
                </td>
                <td style="border-right: 1px solid gray; border-top: 1px solid gray; padding: 3px 5px;">
                    {{ $ruang->status_dosen }}
                </td>
                <td style="border-top: 1px solid gray; padding: 3px 5px;">
                    @if ($ruang->gambar)
                        <img src="{{ $ruang->gambar ? asset($ruang->gambar) : asset('images/default-building.png') }}"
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
