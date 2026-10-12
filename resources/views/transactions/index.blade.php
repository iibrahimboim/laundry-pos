@extends('layouts.app')
@section('title', 'Transaksi Laundry - Laundry POS')

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/datatables/jquery.dataTables.min.css') }}">
<style>
    .dt-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        margin-bottom: 20px;
        background: #f8fafc;
        padding: 16px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .dt-filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .dt-filter-group label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0;
        white-space: nowrap;
    }
    .dt-filter-group select {
        padding: 7px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        background: #fff;
        color: #1e293b;
        cursor: pointer;
        min-width: 160px;
    }
    .dt-filter-group select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,.15);
    }
    /* Clean modern DataTables overrides */
    #transactions-table {
        width: 100% !important;
        border-collapse: collapse;
        margin-top: 8px !important;
        margin-bottom: 16px !important;
    }
    #transactions-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 12px 14px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }
    #transactions-table td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 13px;
        border-bottom: 1px solid #edf2f7;
        color: #1e293b;
    }
    #transactions-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 14px;
        color: #475569;
        font-size: 13px;
    }
    .dataTables_wrapper .dataTables_length select {
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        margin: 0 4px;
        background: #fff;
    }
    .dataTables_wrapper .dataTables_filter input {
        padding: 7px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        margin-left: 6px;
        background: #fff;
        min-width: 220px;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,.15);
    }
    .dataTables_wrapper .dataTables_info {
        font-size: 13px;
        color: #64748b;
        padding-top: 12px;
    }
    .dataTables_wrapper .dataTables_paginate {
        padding-top: 10px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 5px 11px !important;
        margin: 0 2px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        border: 1px solid #e2e8f0 !important;
        background: #fff !important;
        color: #334155 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #2563eb !important;
        color: #fff !important;
        border-color: #2563eb !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f1f5f9 !important;
        color: #1e293b !important;
        border-color: #cbd5e1 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #f8fafc !important;
        color: #94a3b8 !important;
        border-color: #f1f5f9 !important;
    }
    .dataTables_processing {
        background: rgba(255,255,255,.9) !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,.1) !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #2563eb !important;
    }
</style>
@endpush

@section('content')
<div class="card">
    <div class="flex-between" style="margin-bottom: 20px;">
        <div>
            <h2>Transaksi Laundry</h2>
            <p class="text-muted" style="margin-top: -8px;">Kelola dan pantau seluruh transaksi laundry pelanggan</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Transaksi Baru</a>
    </div>

    <!-- Filter Bar -->
    <div class="dt-filter-bar">
        <div class="dt-filter-group">
            <label for="filter-status">Filter Status:</label>
            <select id="filter-status">
                <option value="">Semua Status</option>
                <option value="Received">Diterima</option>
                <option value="Processing">Sedang Diproses</option>
                <option value="Ready for Pickup">Siap Diambil</option>
                <option value="Picked Up">Sudah Diambil</option>
            </select>
        </div>

        <div class="dt-filter-group">
            <label for="filter-payment">Filter Pembayaran:</label>
            <select id="filter-payment">
                <option value="">Semua Pembayaran</option>
                <option value="paid">Sudah Dibayar</option>
                <option value="unpaid">Belum Dibayar</option>
            </select>
        </div>

        <div style="margin-left: auto;">
            <button type="button" id="btn-reset-filters" class="btn btn-warning btn-sm" style="padding: 6px 12px; font-size: 12px;">Reset Filter</button>
        </div>
    </div>

    <!-- Table Responsive Wrapper -->
    <div class="table-responsive">
        <table id="transactions-table" class="table">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">No</th>
                    <th>Nomor Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Perkiraan Selesai</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Tanggal</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script>
$(document).ready(function() {
    var table = $('#transactions-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('transactions.data') }}",
            data: function(d) {
                d.status = $('#filter-status').val();
                d.payment_status = $('#filter-payment').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
            { data: 'transaction_number', name: 'transaction_number' },
            { data: 'customer_name', name: 'customer.name' },
            { data: 'weight', name: 'weight' },
            { data: 'grand_total', name: 'grand_total' },
            { data: 'estimated_ready_at', name: 'estimated_ready_at' },
            { data: 'status_badge', name: 'status' },
            { data: 'payment_badge', name: 'payment_badge', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[8, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            processing: "Memuat data...",
            search: "Cari:",
            searchPlaceholder: "Cari transaksi / pelanggan...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            zeroRecords: "Tidak ada data transaksi yang cocok.",
            emptyTable: "Belum ada transaksi laundry.",
            paginate: {
                first: "Pertama",
                previous: "Sebelumnya",
                next: "Berikutnya",
                last: "Terakhir"
            }
        }
    });

    $('#filter-status, #filter-payment').on('change', function() {
        table.draw();
    });

    $('#btn-reset-filters').on('click', function() {
        $('#filter-status').val('');
        $('#filter-payment').val('');
        table.search('').draw();
    });
});
</script>
@endpush
