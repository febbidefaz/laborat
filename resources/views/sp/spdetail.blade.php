@extends('layouts.lab-admin')

@section('title', 'Detail SP')

@section('content_header')

    <div class="detail-sp-header">

        <div class="d-flex align-items-center">

            <div class="mr-3">

                <div class="detail-sp-title">
                    Detail Surat Permintaan
                </div>

                <div class="detail-sp-subtitle">
                    No SP :
                    <strong>{{ $noSP ?? ($sp->NO ?? '-') }}</strong>
                </div>

            </div>

            {{-- CEK SP --}}
            <div class="mr-0" style="min-width:100px;">
                <button type="button" class="btn btn-cek-sp" onclick="cekSPDetail()">

                    <i class="fas fa-file-medical-alt mr-1"></i>
                    Cek SP

                </button>

            </div>

            {{-- STATUS PERMINTAAN --}}
            <div class="mr-0" style="min-width:120px;">

                <select id="ketCancel" class="form-control form-control-sm">

                    @foreach ($ketCancelList as $item)
                        <option value="{{ $item->id }}"
                            {{ (string) ($sp->KetCancel ?? '') === (string) $item->id ? 'selected' : '' }}>

                            {{ $item->nama }}

                        </option>
                    @endforeach

                </select>

            </div>




        </div>

    </div>

@stop


@section('content')

    @if (!$pasien)

        <div class="alert alert-warning">
            Data pasien tidak ditemukan.
        </div>
    @else
        {{-- ====================================================== --}}
        {{-- IDENTITAS PASIEN --}}
        {{-- ====================================================== --}}

        <div class="card shadow-sm mb-3">

            <div class="card-header pasien-header">

                <h3 class="card-title mb-0">

                    <i class="fas fa-user-injured mr-2"></i>

                    {{ $pasien->Nama }} --- {{ $pasien->Addr }}

                </h3>

            </div>

            <div class="card-body py-3">

                <div class="row align-items-start">

                    {{-- ID --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">ID</div>
                        <div class="patient-info-value font-weight-bold">
                            {{ $pasien->ID ?? '-' }}
                        </div>
                    </div>


                    {{-- NO SEP --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">No SEP</div>

                        <div class="patient-info-value font-weight-bold text-info" style="cursor:pointer;"
                            onclick="showSepDetail('{{ $pasien->NoSEP }}')">

                            {{ $pasien->NoSEP ?? '-' }}
                        </div>
                    </div>


                    {{-- NO RM --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">No RM</div>

                        <div class="patient-info-value font-weight-bold">
                            {{ $pasien->RegNum ?? '-' }}
                        </div>
                    </div>


                    {{-- LABEL --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">
                            Label
                        </div>

                        <div class="patient-info-value">
                            <div class="dropdown">

                                <a href="javascript:void(0)" class="label-link label-block dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                                    <i class="fas fa-tag mr-1"></i>
                                    Label
                                </a>

                                <div class="dropdown-menu">

                                    <a class="dropdown-item" href="javascript:void(0)"
                                        onclick="openLabelPrint(
                                            '{{ route('rawatinap.label.tengah', ['id' => $pasien->ID]) }}'
                                        )">
                                        Label Tengah
                                    </a>

                                    <a class="dropdown-item" href="javascript:void(0)"
                                        onclick="openLabelPrint(
                                            '{{ route('rawatinap.label.samping', ['id' => $pasien->ID]) }}'
                                        )">
                                        Label Samping
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- PXRS --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">
                            PxRS
                        </div>

                        <div class="patient-info-value">

                            <strong class="text-primary" style="cursor:pointer;" onclick="openUpdatePxRS()"
                                title="Klik untuk mengubah PxRS">

                                <span id="textPxRS">
                                    {{ $pasien->PxRS ?? '-' }}
                                </span>

                            </strong>

                        </div>
                    </div>


                    {{-- TANGGAL MASUK --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">
                            Tanggal Masuk
                        </div>

                        <div class="patient-info-value">
                            {{ $pasien->Tanggal ? date('d/m/Y', strtotime($pasien->Tanggal)) : '-' }}
                        </div>
                    </div>


                    {{-- JAM MASUK --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">
                            Jam Masuk
                        </div>

                        <div class="patient-info-value">
                            {{ $pasien->Jam_masuk ? date('H:i', strtotime($pasien->Jam_masuk)) : '-' }}
                        </div>
                    </div>


                    {{-- TANGGAL BAYAR --}}
                    <div class="col patient-info-item">
                        <div class="patient-info-label">
                            Tanggal Bayar
                        </div>

                        <div class="patient-info-value">
                            {{ $pasien->TglByr ? date('d/m/Y', strtotime($pasien->TglByr)) : '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>


        {{-- ====================================================== --}}
        {{-- TAB --}}
        {{-- ====================================================== --}}

        <div class="card shadow-sm">

            <div class="card-header p-0 pt-1">

                <ul class="nav nav-tabs" id="inapDetailTabs">

                    <li class="nav-item">

                        <a class="nav-link active" data-toggle="pill" href="#tab-lab">

                            <i class="fas fa-vials mr-1"></i>
                            Lab

                        </a>

                    </li>
                    {{--  
                    <li class="nav-item">

                        <a class="nav-link" data-toggle="pill" href="#tab-radiologi">

                            <i class="fas fa-x-ray"></i>
                            Radiologi

                        </a>

                    </li>

--}}
                    <li class="nav-item">

                        <a class="nav-link" data-toggle="pill" href="#tab-lain">

                            <i class="fas fa-list-alt mr-1"></i>
                            Lain-lain

                        </a>

                    </li>

                </ul>

            </div>


            <div class="card-body p-0">

                <div class="tab-content">


                    {{-- ====================================================== --}}
                    {{-- TAB LAB --}}
                    {{-- ====================================================== --}}

                    <div class="tab-pane fade show active" id="tab-lab">
                        <div class="p-2 border-bottom bg-light">

                            <button type="button" class="btn btn-success btn-sm" onclick="openInsertLab()"
                                @if (!empty($pasien->TglByr)) disabled @endif
                                title="{{ !empty($pasien->TglByr) ? 'Transaksi sudah dibayar' : 'Tambah Laboratorium' }}">

                                <i class="fas fa-plus-circle mr-1"></i>
                                Tambah Laboratorium

                            </button>

                        </div>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped mb-0 table-lab-modern">

                                <thead>
                                    <tr>
                                        <th class="lab-col-id">ID Lab</th>
                                        <th class="lab-col-tanggal">Tanggal</th>
                                        <th class="lab-col-dokter">Dokter</th>
                                        <th class="lab-col-periksa">Pemeriksaan</th>
                                        <th class="lab-col-total text-right">Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($lab as $l)
                                        @php
                                            $detail = collect($labDetail[$l->IDLab] ?? []);

                                            $totalLab = $detail->sum('Biaya');

                                            $namaLab = $detail
                                                ->pluck('Perik')
                                                ->filter()
                                                ->map(fn($nama) => trim($nama))
                                                ->filter()
                                                ->unique()
                                                ->values();

                                            $namaLengkap = $namaLab->implode(', ');

                                            $batasTampil = 6;

                                            $sisaLab = max(0, $namaLab->count() - $batasTampil);
                                        @endphp

                                        <tr class="row-click" onclick="openDetailLab({{ $l->IDLab }})">

                                            {{-- ID LAB --}}
                                            <td class="lab-col-id">
                                                {{ $l->IDLab ?? '-' }}
                                            </td>

                                            {{-- TANGGAL --}}
                                            <td class="lab-col-tanggal">
                                                {{ $l->TLab ? date('d/m/Y', strtotime($l->TLab)) : '-' }}
                                            </td>

                                            {{-- DOKTER --}}
                                            <td class="lab-col-dokter">
                                                {{ $l->Dokter ?? '-' }}
                                            </td>

                                            {{-- PEMERIKSAAN --}}
                                            <td class="lab-col-periksa" title="{{ $namaLengkap }}">

                                                <div class="lab-list-pemeriksaan">

                                                    @forelse ($namaLab->take($batasTampil) as $nama)
                                                        <span class="lab-item-badge" title="{{ $nama }}">

                                                            {{ \Illuminate\Support\Str::limit($nama, 10, '...') }}

                                                        </span>

                                                    @empty

                                                        <span class="text-muted">-</span>
                                                    @endforelse

                                                    @if ($sisaLab > 0)
                                                        <span class="lab-item-more" title="{{ $namaLengkap }}">

                                                            +{{ $sisaLab }} lainnya

                                                        </span>
                                                    @endif

                                                </div>

                                            </td>

                                            {{-- TOTAL --}}
                                            <td class="lab-col-total text-right font-weight-bold">

                                                Rp {{ number_format($totalLab, 0, ',', '.') }}

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">

                                                Tidak ada data laboratorium.

                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>

                        </div>



                    </div>

                    {{-- Tab Radiologi --}}
                    <div class="tab-pane fade" id="tab-radiologi">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped mb-0">

                                <thead class="bg-info">
                                    <tr>
                                        <th>IDRad</th>
                                        <th>Tanggal</th>
                                        <th>Dokter</th>
                                        <th>Total</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($radiologi as $r)
                                        @php
                                            $totalRadiologi = collect($radiologiDetail[$r->IDRad] ?? [])->sum('Biaya');
                                        @endphp

                                        <tr style="cursor:pointer" data-toggle="modal"
                                            data-target="#modalRadiologi{{ $r->IDRad }}">

                                            <td>
                                                {{ $r->IDRad ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $r->TGL ? date('d/m/Y', strtotime($r->TGL)) : '-' }}
                                            </td>

                                            <td>
                                                {{ $r->Dokter ?? '-' }}
                                            </td>

                                            <td>
                                                Rp {{ number_format($totalRadiologi, 0, ',', '.') }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                Data radiologi belum tersedia.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>

                        </div>

                        @foreach ($radiologi as $r)
                            @php
                                $detail = $radiologiDetail[$r->IDRad][0] ?? null;
                            @endphp
                            <div class="modal fade" id="modalRadiologi{{ $r->IDRad }}" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                    <div class="modal-content border-0 shadow-lg">

                                        <div class="modal-header bg-info text-white">
                                            <div>
                                                <h5 class="modal-title font-weight-bold mb-0">
                                                    <i class="fas fa-x-ray mr-2"></i>
                                                    Detail Radiologi
                                                </h5>
                                                <small>ID Radiologi: {{ $r->IDRad ?? '-' }}</small>
                                            </div>

                                            <button type="button" class="close text-white" data-dismiss="modal">
                                                <span>&times;</span>
                                            </button>
                                        </div>

                                        <div class="modal-body" style="background:#f4f6f9; font-size:13px;">

                                            <div class="card border-0 shadow-sm mb-4">
                                                <div class="card-body py-3">

                                                    <div class="row text-sm">

                                                        <div class="col-md-2">
                                                            <small class="text-muted d-block">IDRad</small>
                                                            <span class="font-weight-bold">
                                                                {{ $r->IDRad ?? '-' }}
                                                            </span>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <small class="text-muted d-block">Tanggal</small>
                                                            <span class="font-weight-bold">
                                                                {{ $r->TGL ? date('d/m/Y', strtotime($r->TGL)) : '-' }}
                                                            </span>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <small class="text-muted d-block">Dokter</small>
                                                            <span class="font-weight-bold">
                                                                {{ $r->Dokter ?? '-' }}
                                                            </span>
                                                        </div>



                                                    </div>

                                                    <hr>

                                                    <div class="row text-sm">

                                                        <div class="col-md-6">
                                                            <small class="text-muted d-block">Alat Radiologi</small>
                                                            <span class="font-weight-bold text">
                                                                {{ $detail->AlatName ?? '-' }}
                                                            </span>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <small class="text-muted d-block">Ruangan</small>
                                                            <span class="font-weight-bold text">
                                                                {{ $detail->RoomName ?? '-' }}
                                                            </span>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>

                                            <div class="card border-0 shadow-sm">
                                                <div class="card-header bg-white font-weight-bold">
                                                    <i class="fas fa-list text-info mr-1"></i>
                                                    Rincian Pemeriksaan
                                                </div>

                                                <div class="card-body p-0">
                                                    <table class="table table-sm table-bordered mb-0">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Pemeriksaan</th>
                                                                <th class="text-right">Biaya</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @foreach ($radiologiDetail[$r->IDRad] ?? [] as $d)
                                                                <tr>
                                                                    <td>{{ $d->Radio_ID ?? '-' }}</td>
                                                                    <td>{{ $d->Periksa ?? '-' }}</td>
                                                                    <td class="text-right font-weight-bold">
                                                                        Rp
                                                                        {{ number_format($d->Biaya ?? 0, 0, ',', '.') }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>

                                                        <tfoot>
                                                            <tr class="font-weight-bold bg-light">
                                                                <td colspan="2" class="text-right">Total Radiologi</td>
                                                                <td class="text-right text-info">
                                                                    Rp
                                                                    {{ number_format(collect($radiologiDetail[$r->IDRad] ?? [])->sum('Biaya'), 0, ',', '.') }}
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>

                                                <div class="modal-footer bg-white">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">
                                                        <i class="fas fa-times mr-1"></i>
                                                        Tutup
                                                    </button>

                                                    <button type="button" class="btn btn-info"
                                                        onclick="openRadiologiPrint(
                                                            '{{ route('rad.print', ['idRad' => $r->IDRad]) }}'
                                                        )">
                                                        <i class="fas fa-print mr-1"></i>
                                                        Print Radiologi
                                                    </button>
                                                </div>

                                                <script>
                                                    function openRadiologiPrint(url) {
                                                        const width = 1000;
                                                        const height = 750;

                                                        const left = Math.max(
                                                            0,
                                                            Math.round((window.screen.width - width) / 2)
                                                        );

                                                        const top = Math.max(
                                                            0,
                                                            Math.round((window.screen.height - height) / 2)
                                                        );

                                                        const popup = window.open(
                                                            url,
                                                            'radiologiPrintPopup',
                                                            [
                                                                `width=${width}`,
                                                                `height=${height}`,
                                                                `left=${left}`,
                                                                `top=${top}`,
                                                                'resizable=yes',
                                                                'scrollbars=yes',
                                                                'toolbar=no',
                                                                'menubar=no',
                                                                'location=no',
                                                                'status=no'
                                                            ].join(',')
                                                        );

                                                        if (!popup) {
                                                            alert('Popup diblokir browser. Izinkan popup untuk aplikasi ini.');
                                                            return;
                                                        }

                                                        popup.focus();
                                                    }
                                                </script>

                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- ====================================================== --}}
                    {{-- TAB LAIN-LAIN --}}
                    {{-- ====================================================== --}}

                    <div class="tab-pane fade" id="tab-lain">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped mb-0">

                                <thead>

                                    <tr>

                                        <th>No</th>

                                        <th>Nama</th>

                                        <th>Tanggal</th>

                                        <th class="text-right">
                                            Tarif
                                        </th>

                                        <th class="text-right">
                                            Disc (%)
                                        </th>

                                        <th class="text-right">
                                            Jml Disc
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @forelse ($lainlain as $l)
                                        <tr class="row-click"
                                            onclick="openEditLain(
                                            '{{ $l->Lain_ID }}',
                                            '{{ $l->TGL ? date('Y-m-d', strtotime($l->TGL)) : '' }}',
                                            @js($l->Lain ?? ''),
                                            '{{ $l->BiayaLain ?? 0 }}',
                                            '{{ ($l->Pot ?? 0) * 100 }}'
                                        )">

                                            <td>
                                                {{ $l->Lain_ID ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $l->Lain ?? '-' }}
                                            </td>

                                            <td>

                                                {{ $l->TGL ? date('d/m/Y', strtotime($l->TGL)) : '-' }}

                                            </td>

                                            <td class="text-right">

                                                Rp
                                                {{ number_format($l->BiayaLain ?? 0, 0, ',', '.') }}

                                            </td>

                                            <td class="text-right">

                                                {{ number_format(($l->Pot ?? 0) * 100, 2) }}%

                                            </td>

                                            <td class="text-right">

                                                Rp
                                                {{ number_format(($l->BiayaLain ?? 0) * ($l->Pot ?? 0), 0, ',', '.') }}

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="6" class="text-center text-muted py-4">

                                                Data biaya lain-lain belum tersedia.

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>


                                <tfoot>

                                    <tr class="font-weight-bold bg-light">

                                        <td colspan="2">

                                            <button type="button" class="btn btn-success btn-sm"
                                                onclick="openInsertLain()">

                                                <i class="fas fa-plus-circle mr-1"></i>

                                                Tambah Lain-lain

                                            </button>

                                        </td>


                                        <td class="text-right">
                                            Total
                                        </td>


                                        <td class="text-right">

                                            Rp
                                            {{ number_format(collect($lainlain)->sum('BiayaLain'), 0, ',', '.') }}

                                        </td>


                                        <td></td>


                                        <td class="text-right">

                                            Rp
                                            {{ number_format(
                                                collect($lainlain)->sum(function ($l) {
                                                    return ($l->BiayaLain ?? 0) * ($l->Pot ?? 0);
                                                }),
                                                0,
                                                ',',
                                                '.',
                                            ) }}

                                        </td>

                                    </tr>

                                </tfoot>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- MODALS --}}
        @include('rawatinap.modal.modal-ri-lab')
        @include('rawatinap.modal.modal-ri-pilih-lab')
        @include('rawatinap.modal.modal-ri-file-lab')
        @include('rawatinap.modal.modal-ri-lain')
        @include('rawatinap.modal.modal-ri-sep')
        @include('rawatinap.modal.modal-ri-pxrs')


    @endif




@stop

@section('css')

    <style>
        /* WARNA SAMA DENGAN RAWAT INAP */

        .pasien-header,
        #inapDetailTabs .nav-link.active,
        table thead th,
        .modal-modern {

            background: #3f66d6 !important;
            color: white !important;

        }


        table thead th {

            white-space: nowrap;
            vertical-align: middle;

        }


        table tbody td {

            vertical-align: middle;

        }


        .row-click {

            cursor: pointer;

        }


        .row-click:hover td {

            background: #eef2ff !important;

        }


        #inapDetailTabs .nav-link {

            color: #3f66d6;

        }


        #inapDetailTabs .nav-link.active {

            border-color: #3f66d6 !important;

        }


        .kategori-lab {

            background: #eef2ff;

            color: #3457c0;

            font-weight: 700;

        }


        .table-responsive::-webkit-scrollbar {

            height: 9px;

        }


        .table-responsive::-webkit-scrollbar-track {

            background: #eef2ff;

            border-radius: 10px;

        }


        .table-responsive::-webkit-scrollbar-thumb {

            background: #8fa8f2;

            border-radius: 10px;

        }


        .table-responsive::-webkit-scrollbar-thumb:hover {

            background: #3f66d6;

        }

        .sep-print-preview {
            background: #fff;
            color: #000;
            padding: 20px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        .sep-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .sep-logo img {
            width: 240px;
            height: auto;
        }

        .sep-title {
            flex: 1;
            text-align: center;
            line-height: 1.2;
            font-weight: 800;
        }

        .sep-title div {
            font-size: 28px;
        }

        .sep-title small {
            display: block;
            font-size: 22px;
            margin-top: 5px;
            font-weight: 800;
        }

        .sep-table td {
            border: none !important;
            padding: 2px 4px !important;
            vertical-align: top;
            font-size: 15px;
        }

        .sep-table td:first-child {
            width: 140px;
            white-space: nowrap;
        }

        .sep-table td:nth-child(2) {
            width: 10px;
        }

        .sep-note {
            margin-top: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        #modalFormLab .modal-dialog {
            max-width: 1500px !important;
        }

        #modalFormLab .form-group {
            margin-bottom: 7px;
        }

        #modalFormLab label {
            font-size: 14px;
            font-weight: 600;
        }

        #modalFormLab .form-control-sm {
            font-size: 14px;
        }

        #modalFormLab .modal-body {
            font-size: 15px;
        }

        .lab-info-box {
            min-height: 95px;
            padding: 8px 10px;
            border: 1px solid #dbe3f5;
            background: #f8faff;
            border-radius: 5px;
        }

        .lab-table-wrap {
            max-height: 420px;
            overflow-y: auto;
        }

        #tableInputLab thead th {
            position: sticky;
            top: 0;
            z-index: 2;

            background: #3f66d6 !important;
            color: white !important;

            vertical-align: middle;
        }

        #tableInputLab td {
            vertical-align: middle;
        }

        #labTotalBiaya,
        #labTotalPotongan {
            font-size: 18px;
        }

        .lab-info-box {
            min-height: 150px;
            max-height: 210px;
            overflow-y: auto;

            padding: 10px 12px;

            border: 1px solid #dbe3f5;
            background: #f8faff;
            border-radius: 5px;
        }

        #labInfoPemeriksaan {
            font-size: 13px;
            line-height: 1.2;
            font-weight: 400;
        }

        #modalFormLab .modal-footer {
            width: 100%;
            border-top: 1px solid #dee2e6;
            padding: 12px 20px;
            background: #fff;
        }

        #modalFormLab .modal-footer .btn {
            min-width: 100px;
        }

        .umur-modern {
            display: flex;
            gap: 6px;
            width: 100%;
        }

        .umur-box {
            flex: 1;
            min-width: 0;

            background: #f7f9ff;
            border: 1px solid #dbe3f5;
            border-radius: 8px;

            padding: 5px 4px;

            text-align: center;

            transition: all .2s ease;
        }

        .umur-box:hover {
            background: #eef2ff;
            border-color: #aebff3;
        }

        .umur-value {
            font-size: 14px;
            font-weight: 700;
            color: #3f66d6;
            line-height: 1.2;
        }

        .umur-label {
            margin-top: 1px;
            font-size: 9px;
            font-weight: 600;
            color: #8a94a6;
            text-transform: uppercase;
            letter-spacing: .2px;
        }

        /* FOTO LAB */
        .foto-lab-card {
            position: relative;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: #fff;
            padding: 6px;
            height: 100%;
        }

        .foto-lab-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
        }

        .foto-lab-name {
            font-size: 11px;
            margin-top: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .foto-lab-delete {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        #tableInputLab .checkbox-kritis {
            accent-color: #dc3545;
        }

        .detail-sp-header {
            display: flex;
            align-items: center;

            padding: 12px 16px;

            background: #ffffff;

            border-left: 5px solid #3F66D6;

            border-radius: 10px;

            box-shadow: 0 3px 12px rgba(0, 0, 0, .08);
        }

        .detail-sp-title {
            font-size: 24px;
            font-weight: 700;
            color: #2f3439;
            line-height: 1.2;
        }

        .detail-sp-subtitle {
            margin-top: 3px;
            font-size: 13px;
            color: #6c757d;
        }

        .detail-sp-subtitle strong {
            color: #3F66D6;
        }

        .btn-back-sp {
            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #eef2ff;
            color: #3F66D6;

            border: 1px solid #d5ddf8;
            border-radius: 9px;
        }

        .btn-cek-sp {
            background: #3F66D6;
            color: white;

            border: none;
            border-radius: 8px;

            padding: 8px 14px;

            font-size: 14px;
            font-weight: 600;
        }

        .btn-cek-sp:hover {
            background: #3457C0;
            color: white;
        }

        .patient-info-item {
            display: flex;
            flex-direction: column;
        }

        .patient-info-item {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .patient-info-label {
            height: 18px;
            margin: 0 0 4px 0;

            font-size: 13px;
            line-height: 18px;

            color: #6c757d;

            white-space: nowrap;
        }

        .patient-info-value {
            height: 24px;

            display: flex;
            align-items: center;

            margin: 0;
            padding: 0;

            font-size: 16px;
            line-height: 24px;

            white-space: nowrap;
        }

        .label-link {
            display: inline-flex;
            align-items: center;

            height: 24px;

            margin: 0;
            padding: 0;

            font-size: 16px;
            line-height: 24px;
            font-weight: 700;

            color: #007bff;
            text-decoration: none;
        }

        .label-link:hover,
        .label-link:focus {
            color: #0056b3;
            text-decoration: none;
        }

        .label-link.dropdown-toggle::after {
            margin-left: 6px;
            vertical-align: middle;
        }

        .label-block {
            display: inline-flex;
            align-items: center;

            height: 24px;
            padding: 0 8px;

            background: #007bff;
            color: #fff !important;

            border-radius: 4px;

            font-size: 13px;
            font-weight: 600;
            line-height: 24px;

            text-decoration: none !important;
        }

        .label-block:hover,
        .label-block:focus {
            background: #0069d9;
            color: #fff !important;
            text-decoration: none !important;
        }

        .label-block.dropdown-toggle::after {
            margin-left: 6px;
        }

        /* =========================================
                    TABEL LABORATORIUM MODERN
                    ========================================= */

        .table-lab-modern {
            width: 100%;
            font-size: 15px;
            table-layout: fixed;
            min-width: 900px;
        }

        /* Header */
        .table-lab-modern thead th {
            padding: 12px 14px;
            font-size: 14px;
            font-weight: 600;
            vertical-align: middle;
        }

        /* Body */
        .table-lab-modern tbody td {
            padding: 10px 14px;
            vertical-align: middle;
            line-height: 1.4;
        }

        /* Lebar masing-masing kolom */
        .table-lab-modern .lab-col-id {
            width: 105px;
            white-space: nowrap;
        }

        .table-lab-modern .lab-col-tanggal {
            width: 125px;
            white-space: nowrap;
        }

        .table-lab-modern .lab-col-dokter {
            width: 220px;
            overflow-wrap: anywhere;
        }

        .table-lab-modern .lab-col-periksa {
            width: auto;
        }

        .table-lab-modern .lab-col-total {
            width: 150px;
            white-space: nowrap;
        }

        /* List pemeriksaan */
        .lab-list-pemeriksaan {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
        }

        /* Badge pemeriksaan */
        .lab-item-badge {
            display: inline-block;
            padding: 4px 8px;

            background: #eef2ff;
            color: #3457c0;

            border: 1px solid #dce4fc;
            border-radius: 5px;

            font-size: 12px;
            font-weight: 500;
            line-height: 1.2;

            white-space: nowrap;
        }

        /* Jumlah pemeriksaan lainnya */
        .lab-item-more {
            display: inline-block;
            padding: 4px 8px;

            background: #e9ecef;
            color: #495057;

            border-radius: 5px;

            font-size: 12px;
            font-weight: 600;

            white-space: nowrap;
        }

        /* Hover */
        .table-lab-modern .row-click:hover td {
            background: #f0f4ff !important;
        }
    </style>

@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @include('rawatinap.js.js-ri-global')

    @include('rawatinap.js.js-ri-lab-main')

    @include('rawatinap.js.js-ri-lab-group')

    @include('rawatinap.js.js-ri-lab-sp')

    @include('rawatinap.js.js-ri-lab-lis')

    @include('rawatinap.js.js-ri-lab-file')

    @include('rawatinap.js.js-ri-lain')

    @include('rawatinap.js.js-ri-sep')

    @include('rawatinap.js.js-ri-pxrs')

    @include('rawatinap.js.js-ri-spdetail')

    @include('rawatinap.js.js-ri-label')

@stop
