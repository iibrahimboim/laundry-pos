@extends('layouts.app')
@section('title', 'Riwayat Aktivitas - Laundry POS')

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/datatables/jquery.dataTables.min.css') }}">
<style>
    .dt-filter-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 12px;
        align-items: end;
        margin-bottom: 20px;
        background: #f8fafc;
        padding: 16px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .dt-filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .dt-filter-group label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0;
    }
    .dt-filter-group input,
    .dt-filter-group select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        background: #fff;
        color: #1e293b;
        font-family: inherit;
    }
    .dt-filter-group input:focus,
    .dt-filter-group select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,.15);
    }
    .dt-filter-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    /* Activity Logs DataTable */
    #activity-logs-table {
        width: 100% !important;
        border-collapse: collapse;
        margin-top: 8px !important;
        margin-bottom: 16px !important;
    }
    #activity-logs-table th {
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
    #activity-logs-table td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 13px;
        border-bottom: 1px solid #edf2f7;
        color: #1e293b;
    }
    #activity-logs-table tbody tr:hover {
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
        min-width: 240px;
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
        background: rgba(255,255,255,.95) !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,.1) !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #2563eb !important;
    }
    /* Activity Category Badges */
    .badge-activity {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-cat-auth { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
    .badge-cat-customer { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
    .badge-cat-clothing { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-cat-transaction { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-cat-payment { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .badge-cat-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .badge-cat-default { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
    .badge-system-actor {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
    }
    /* Detail Modal */
    .modal-box.modal-box-lg {
        max-width: 780px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 24px 28px;
    }
    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }
    .modal-header h3 {
        margin-bottom: 0;
        font-size: 18px;
        color: #1a1a2e;
    }
    .modal-close-x {
        background: none;
        border: none;
        font-size: 22px;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .modal-close-x:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .detail-section {
        margin-bottom: 18px;
    }
    .detail-section h4 {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }
    .detail-kv-table {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
    }
    .detail-kv-table th {
        width: 180px;
        background: #f8fafc;
        text-transform: none;
        font-size: 13px;
        letter-spacing: 0;
        color: #475569;
    }
    .detail-kv-table td {
        font-size: 13px;
        color: #0f172a;
        word-break: break-word;
    }
    .activity-code-pill {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 7px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12px;
    }
    .changes-status-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 10px;
        margin-bottom: 12px;
    }
    .changes-status-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
    }
    .changes-status-box strong {
        display: block;
        color: #334155;
        margin-bottom: 4px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }
    .changes-status-box span {
        color: #64748b;
    }
    .comparison-row-changed {
        background-color: #fffbeb;
    }
    .modal-loading {
        text-align: center;
        padding: 28px 16px;
        color: #2563eb;
        font-weight: 600;
        font-size: 14px;
    }
    @media (max-width: 768px) {
        .card { padding: 16px; }
        .dataTables_wrapper .dataTables_filter input {
            min-width: 0;
            width: 100%;
            margin-left: 0;
            margin-top: 4px;
        }
        .detail-kv-table th { width: 130px; }
        .modal-box.modal-box-lg { padding: 18px; }
    }
</style>
@endpush

@section('content')
<div class="card">
    <div class="flex-between" style="margin-bottom: 20px;">
        <div>
            <h2>Riwayat Aktivitas</h2>
            <p class="text-muted" style="margin-top: -8px;">Pantau aktivitas Admin dan Kasir dalam sistem Laundry POS.</p>
        </div>
    </div>

    <form id="activity-filter-form" method="GET" action="{{ route('admin.activity-logs.index') }}" class="dt-filter-bar">
        <div class="dt-filter-group">
            <label for="filter-date-from">Tanggal Dari</label>
            <input type="date" id="filter-date-from" name="date_from" value="{{ request('date_from') }}">
        </div>

        <div class="dt-filter-group">
            <label for="filter-date-to">Tanggal Sampai</label>
            <input type="date" id="filter-date-to" name="date_to" value="{{ request('date_to') }}">
        </div>

        <div class="dt-filter-group">
            <label for="filter-user-id">Pengguna</label>
            <select id="filter-user-id" name="user_id">
                <option value="">Semua Pengguna</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ (string) request('user_id') === (string) $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->role === 'admin' ? 'Admin' : 'Kasir' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="dt-filter-group">
            <label for="filter-activity">Jenis Aktivitas</label>
            <select id="filter-activity" name="activity">
                <option value="">Semua Aktivitas</option>
                <optgroup label="Autentikasi">
                    <option value="auth.login" {{ request('activity') === 'auth.login' ? 'selected' : '' }}>Masuk Sistem (auth.login)</option>
                    <option value="auth.logout" {{ request('activity') === 'auth.logout' ? 'selected' : '' }}>Keluar Sistem (auth.logout)</option>
                    <option value="auth.login_failed" {{ request('activity') === 'auth.login_failed' ? 'selected' : '' }}>Percobaan Masuk Gagal (auth.login_failed)</option>
                    <option value="auth.login_locked" {{ request('activity') === 'auth.login_locked' ? 'selected' : '' }}>Akses Masuk Dikunci (auth.login_locked)</option>
                </optgroup>
                <optgroup label="Pengguna">
                    <option value="user.created" {{ request('activity') === 'user.created' ? 'selected' : '' }}>Pengguna Ditambahkan (user.created)</option>
                    <option value="user.updated" {{ request('activity') === 'user.updated' ? 'selected' : '' }}>Pengguna Diperbarui (user.updated)</option>
                    <option value="user.deleted" {{ request('activity') === 'user.deleted' ? 'selected' : '' }}>Pengguna Dihapus (user.deleted)</option>
                </optgroup>
                <optgroup label="Pelanggan">
                    <option value="customer.created" {{ request('activity') === 'customer.created' ? 'selected' : '' }}>Pelanggan Ditambahkan (customer.created)</option>
                    <option value="customer.updated" {{ request('activity') === 'customer.updated' ? 'selected' : '' }}>Pelanggan Diperbarui (customer.updated)</option>
                    <option value="customer.deleted" {{ request('activity') === 'customer.deleted' ? 'selected' : '' }}>Pelanggan Dihapus (customer.deleted)</option>
                </optgroup>
                <optgroup label="Jenis Pakaian">
                    <option value="clothing_type.created" {{ request('activity') === 'clothing_type.created' ? 'selected' : '' }}>Jenis Pakaian Ditambahkan (clothing_type.created)</option>
                    <option value="clothing_type.updated" {{ request('activity') === 'clothing_type.updated' ? 'selected' : '' }}>Jenis Pakaian Diperbarui (clothing_type.updated)</option>
                    <option value="clothing_type.deleted" {{ request('activity') === 'clothing_type.deleted' ? 'selected' : '' }}>Jenis Pakaian Dihapus (clothing_type.deleted)</option>
                </optgroup>
                <optgroup label="Transaksi">
                    <option value="transaction.created" {{ request('activity') === 'transaction.created' ? 'selected' : '' }}>Transaksi Dibuat (transaction.created)</option>
                    <option value="transaction.status_changed" {{ request('activity') === 'transaction.status_changed' ? 'selected' : '' }}>Status Transaksi Diubah (transaction.status_changed)</option>
                    <option value="transaction.receipt_pdf_downloaded" {{ request('activity') === 'transaction.receipt_pdf_downloaded' ? 'selected' : '' }}>Unduh Struk PDF (transaction.receipt_pdf_downloaded)</option>
                </optgroup>
                <optgroup label="Pembayaran">
                    <option value="payment.created" {{ request('activity') === 'payment.created' ? 'selected' : '' }}>Pembayaran Dicatat (payment.created)</option>
                </optgroup>
            </select>
        </div>

        <div class="dt-filter-actions">
            <button type="submit" id="btn-apply-filters" class="btn btn-primary btn-sm" style="padding: 8px 14px;">Terapkan Filter</button>
            <button type="button" id="btn-reset-filters" class="btn btn-warning btn-sm" style="padding: 8px 14px;">Reset Filter</button>
        </div>
    </form>

    <div id="table-error-alert" class="alert alert-danger" style="display:none;" role="alert"></div>

    <div class="table-responsive">
        <table id="activity-logs-table" class="table">
            <thead>
                <tr>
                    <th style="width: 48px; text-align: center;">No</th>
                    <th>Tanggal dan Waktu</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th>Objek</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal-overlay" id="activity-detail-modal" aria-hidden="true">
    <div class="modal-box modal-box-lg" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
        <div class="modal-header">
            <h3 id="detail-modal-title">Detail Aktivitas</h3>
            <button type="button" class="modal-close-x" id="btn-close-modal-x" aria-label="Tutup">&times;</button>
        </div>

        <div id="detail-modal-loading" class="modal-loading" style="display:none;">
            Memuat detail aktivitas...
        </div>

        <div id="detail-modal-error" class="alert alert-danger" style="display:none;" role="alert"></div>

        <div id="detail-modal-body" style="display:none;">
            <div class="detail-section">
                <h4>Informasi Aktivitas</h4>
                <div class="table-responsive">
                    <table class="detail-kv-table">
                        <tr>
                            <th>ID Aktivitas</th>
                            <td id="detail-id">-</td>
                        </tr>
                        <tr>
                            <th>Pengguna</th>
                            <td id="detail-actor-name">-</td>
                        </tr>
                        <tr id="detail-email-row" style="display:none;">
                            <th>Email Pengguna</th>
                            <td id="detail-actor-email">-</td>
                        </tr>
                        <tr>
                            <th>Jenis Aktivitas</th>
                            <td>
                                <span id="detail-activity-badge" class="badge-activity badge-cat-default">-</span>
                                <code id="detail-activity-code" class="activity-code-pill">-</code>
                            </td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td id="detail-description">-</td>
                        </tr>
                        <tr>
                            <th>Tanggal dan Waktu</th>
                            <td id="detail-created-at">-</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="detail-section">
                <h4>Objek Terkait</h4>
                <div class="table-responsive">
                    <table class="detail-kv-table">
                        <tr>
                            <th>Tipe Objek</th>
                            <td id="detail-subject-type">-</td>
                        </tr>
                        <tr>
                            <th>ID Objek</th>
                            <td id="detail-subject-id">-</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="detail-section">
                <h4>Perbandingan Perubahan</h4>
                <div class="changes-status-grid">
                    <div class="changes-status-box">
                        <strong>Perubahan Sebelum</strong>
                        <span id="detail-old-status">-</span>
                    </div>
                    <div class="changes-status-box">
                        <strong>Perubahan Sesudah</strong>
                        <span id="detail-new-status">-</span>
                    </div>
                </div>

                <div class="table-responsive" id="detail-diff-wrap" style="display:none;">
                    <table class="detail-kv-table" id="detail-diff-table">
                        <thead>
                            <tr>
                                <th>Kolom</th>
                                <th>Sebelum</th>
                                <th>Sesudah</th>
                            </tr>
                        </thead>
                        <tbody id="detail-diff-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="modal-actions" style="justify-content: flex-end;">
            <button type="button" class="btn btn-primary btn-sm" id="btn-close-modal">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script>
(function($) {
    var activityDataUrl = "{{ route('admin.activity-logs.data') }}";
    var activityShowBaseUrl = "{{ route('admin.activity-logs.show', ['activityLog' => 0]) }}";

    var activityMeta = {
        'auth.login': { label: 'Masuk Sistem', cls: 'badge-cat-auth' },
        'auth.logout': { label: 'Keluar Sistem', cls: 'badge-cat-auth' },
        'auth.login_failed': { label: 'Percobaan Masuk Gagal', cls: 'badge-cat-danger' },
        'auth.login_locked': { label: 'Akses Masuk Dikunci', cls: 'badge-cat-danger' },
        'user.created': { label: 'Pengguna Ditambahkan', cls: 'badge-cat-customer' },
        'user.updated': { label: 'Pengguna Diperbarui', cls: 'badge-cat-customer' },
        'user.deleted': { label: 'Pengguna Dihapus', cls: 'badge-cat-danger' },
        'customer.created': { label: 'Pelanggan Ditambahkan', cls: 'badge-cat-customer' },
        'customer.updated': { label: 'Pelanggan Diperbarui', cls: 'badge-cat-customer' },
        'customer.deleted': { label: 'Pelanggan Dihapus', cls: 'badge-cat-danger' },
        'clothing_type.created': { label: 'Jenis Pakaian Ditambahkan', cls: 'badge-cat-clothing' },
        'clothing_type.updated': { label: 'Jenis Pakaian Diperbarui', cls: 'badge-cat-clothing' },
        'clothing_type.deleted': { label: 'Jenis Pakaian Dihapus', cls: 'badge-cat-danger' },
        'transaction.created': { label: 'Transaksi Dibuat', cls: 'badge-cat-transaction' },
        'transaction.status_changed': { label: 'Status Transaksi Diubah', cls: 'badge-cat-transaction' },
        'transaction.receipt_pdf_downloaded': { label: 'Unduh Struk PDF', cls: 'badge-cat-transaction' },
        'payment.created': { label: 'Pembayaran Dicatat', cls: 'badge-cat-payment' }
    };

    var subjectLabels = {
        'App\\Models\\User': 'Pengguna',
        'App\\Models\\Customer': 'Pelanggan',
        'App\\Models\\ClothingType': 'Jenis Pakaian',
        'App\\Models\\Transaction': 'Transaksi',
        'App\\Models\\Payment': 'Pembayaran'
    };

    var fieldLabels = {
        name: 'Nama',
        email: 'Email',
        phone: 'Nomor Telepon',
        address: 'Alamat',
        role: 'Peran',
        transaction_number: 'Nomor Transaksi',
        customer_id: 'ID Pelanggan',
        user_id: 'ID Pengguna',
        weight: 'Berat (kg)',
        price_per_kg: 'Tarif per Kg',
        laundry_cost: 'Biaya Laundry',
        clothing_cost: 'Biaya Jenis Pakaian',
        grand_total: 'Total Keseluruhan',
        status: 'Status',
        estimated_ready_at: 'Perkiraan Selesai',
        transaction_id: 'ID Transaksi',
        clothing_type_id: 'ID Jenis Pakaian',
        quantity: 'Jumlah',
        price: 'Harga',
        subtotal: 'Subtotal',
        midtrans_order_id: 'ID Order Midtrans',
        midtrans_transaction_id: 'ID Transaksi Midtrans',
        midtrans_payment_type: 'Kanal Pembayaran Midtrans',
        amount_paid: 'Jumlah Dibayar',
        change: 'Kembalian',
        payment_method: 'Metode Pembayaran',
        paid_at: 'Waktu Pembayaran'
    };

    var monetaryFields = {
        price_per_kg: true,
        laundry_cost: true,
        clothing_cost: true,
        grand_total: true,
        price: true,
        subtotal: true,
        amount_paid: true,
        change: true
    };

    var dateFields = {
        estimated_ready_at: true,
        paid_at: true,
        created_at: true
    };

    var statusValueLabels = {
        'Received': 'Diterima (Received)',
        'Processing': 'Sedang Diproses (Processing)',
        'Ready for Pickup': 'Siap Diambil (Ready for Pickup)',
        'Picked Up': 'Sudah Diambil (Picked Up)'
    };

    var paymentMethodLabels = {};

    var roleLabels = {
        'admin': 'Admin',
        'cashier': 'Kasir'
    };

    var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function buildShowUrl(id) {
        return activityShowBaseUrl.replace(/\/0$/, '/' + encodeURIComponent(Number(id)));
    }

    function getActivityMeta(code) {
        if (code && Object.prototype.hasOwnProperty.call(activityMeta, code)) {
            return activityMeta[code];
        }
        return { label: code || '-', cls: 'badge-cat-default' };
    }

    function formatSubjectDisplay(subjectType) {
        if (!subjectType) {
            return '-';
        }
        if (Object.prototype.hasOwnProperty.call(subjectLabels, subjectType)) {
            return subjectLabels[subjectType];
        }
        return subjectType;
    }

    function formatFieldLabel(key) {
        if (Object.prototype.hasOwnProperty.call(fieldLabels, key)) {
            return fieldLabels[key];
        }
        return String(key)
            .split('_')
            .filter(Boolean)
            .map(function(part) {
                return part.charAt(0).toUpperCase() + part.slice(1);
            })
            .join(' ');
    }

    function formatRupiah(value) {
        var num = Number(value);
        if (!isFinite(num)) {
            return String(value);
        }
        return 'Rp ' + num.toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    }

    function formatDateTimeValue(value) {
        var str = String(value).trim();
        var match = str.match(/^(\d{4})-(\d{2})-(\d{2})[T ](\d{2}):(\d{2}):(\d{2})/);
        if (match) {
            var monthIdx = parseInt(match[2], 10) - 1;
            var monthText = monthNames[monthIdx] || match[2];
            return parseInt(match[3], 10) + ' ' + monthText + ' ' + match[1] + ' ' + match[4] + ':' + match[5] + ':' + match[6];
        }
        return str;
    }

    function formatChangeValue(key, value) {
        if (value === null || value === undefined || value === '') {
            return '-';
        }
        if (Object.prototype.hasOwnProperty.call(monetaryFields, key)) {
            return formatRupiah(value);
        }
        if (Object.prototype.hasOwnProperty.call(dateFields, key)) {
            return formatDateTimeValue(value);
        }
        if (key === 'weight') {
            var w = Number(value);
            if (isFinite(w)) {
                return w.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 2 }) + ' kg';
            }
        }
        if (key === 'status' && Object.prototype.hasOwnProperty.call(statusValueLabels, value)) {
            return statusValueLabels[value];
        }
        if (key === 'payment_method' && Object.prototype.hasOwnProperty.call(paymentMethodLabels, value)) {
            return paymentMethodLabels[value];
        }
        if (key === 'role' && Object.prototype.hasOwnProperty.call(roleLabels, value)) {
            return roleLabels[value];
        }
        return String(value);
    }

    function extractAjaxErrorMessage(xhr, fallback) {
        if (xhr.status === 401) {
            window.location.href = "{{ route('login') }}";
            return 'Sesi Anda telah berakhir. Silakan masuk kembali.';
        }
        if (xhr.status === 403) {
            return 'Anda tidak memiliki akses untuk melihat riwayat aktivitas.';
        }
        if (xhr.status === 404) {
            return 'Data aktivitas tidak ditemukan.';
        }
        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            var msgs = [];
            Object.values(xhr.responseJSON.errors).forEach(function(arr) {
                msgs = msgs.concat(arr);
            });
            if (msgs.length > 0) {
                return msgs[0];
            }
        }
        if (xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON.message;
        }
        return fallback;
    }

    function showTableError(msg) {
        var alertEl = document.getElementById('table-error-alert');
        alertEl.textContent = msg;
        alertEl.style.display = 'block';
        showToast('error', msg);
    }

    function clearTableError() {
        var alertEl = document.getElementById('table-error-alert');
        alertEl.textContent = '';
        alertEl.style.display = 'none';
    }

    $.fn.dataTable.ext.errMode = 'none';

    var table = $('#activity-logs-table').DataTable({
        processing: true,
        serverSide: true,
        searchDelay: 350,
        ajax: {
            url: activityDataUrl,
            data: function(d) {
                clearTableError();
                d.date_from = $('#filter-date-from').val();
                d.date_to = $('#filter-date-to').val();
                d.user_id = $('#filter-user-id').val();
                d.activity = $('#filter-activity').val();
            },
            error: function(xhr) {
                var msg = extractAjaxErrorMessage(xhr, 'Gagal memuat data riwayat aktivitas.');
                showTableError(msg);
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
            { data: 'created_at', name: 'created_at', searchable: false },
            {
                data: 'actor_name',
                name: 'actor_name',
                render: function(data, type) {
                    if (type !== 'display') {
                        return data;
                    }
                    if (!data || data === 'Sistem') {
                        return '<span class="badge-system-actor">Sistem</span>';
                    }
                    return data;
                }
            },
            {
                data: 'activity',
                name: 'activity',
                render: function(data, type) {
                    if (type !== 'display') {
                        return data;
                    }
                    var meta = getActivityMeta(data);
                    return '<span class="badge-activity ' + meta.cls + '">' + meta.label + '</span>';
                }
            },
            { data: 'description', name: 'description' },
            {
                data: 'subject_type',
                name: 'subject_type',
                render: function(data, type, row) {
                    if (type !== 'display') {
                        return data;
                    }
                    if (!data || data === '-') {
                        return '<span class="text-muted">-</span>';
                    }
                    var label = Object.prototype.hasOwnProperty.call(subjectLabels, data)
                        ? subjectLabels[data]
                        : data;
                    var idText = (row.subject_id !== null && row.subject_id !== undefined && row.subject_id !== '-')
                        ? ' #' + row.subject_id
                        : '';
                    return label + idText;
                }
            },
            {
                data: null,
                name: 'action',
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function(data, type, row) {
                    if (type !== 'display') {
                        return '';
                    }
                    return '<button type="button" class="btn btn-primary btn-sm btn-detail-log" data-id="' + Number(row.id) + '">Detail</button>';
                }
            }
        ],
        order: [[1, 'desc']],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            processing: "Memuat riwayat aktivitas...",
            loadingRecords: "Memuat data...",
            search: "Cari:",
            searchPlaceholder: "Cari deskripsi, pengguna, aktivitas...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            zeroRecords: "Tidak ada riwayat aktivitas yang cocok.",
            emptyTable: "Belum ada riwayat aktivitas yang tercatat.",
            paginate: {
                first: "Pertama",
                previous: "Sebelumnya",
                next: "Berikutnya",
                last: "Terakhir"
            }
        }
    });

    $('#activity-filter-form').on('submit', function(e) {
        e.preventDefault();
        table.draw();
    });

    $('#filter-date-from, #filter-date-to, #filter-user-id, #filter-activity').on('change', function() {
        table.draw();
    });

    $('#btn-reset-filters').on('click', function() {
        $('#filter-date-from').val('');
        $('#filter-date-to').val('');
        $('#filter-user-id').val('');
        $('#filter-activity').val('');
        clearTableError();
        table.search('').draw();
    });

    var currentDetailRequest = null;

    function openDetailModal() {
        $('#activity-detail-modal').addClass('active').attr('aria-hidden', 'false');
    }

    function closeDetailModal() {
        if (currentDetailRequest) {
            currentDetailRequest.abort();
            currentDetailRequest = null;
        }
        $('#activity-detail-modal').removeClass('active').attr('aria-hidden', 'true');
        $('#detail-modal-loading').hide();
        $('#detail-modal-error').hide().text('');
        $('#detail-modal-body').hide();
        $('#detail-diff-tbody').empty();
    }

    function resetDetailModalState() {
        $('#detail-modal-loading').show();
        $('#detail-modal-error').hide().text('');
        $('#detail-modal-body').hide();
        $('#detail-diff-tbody').empty();
    }

    function populateComparisonTable(oldValues, newValues) {
        var oldObj = (oldValues && typeof oldValues === 'object' && !Array.isArray(oldValues)) ? oldValues : {};
        var newObj = (newValues && typeof newValues === 'object' && !Array.isArray(newValues)) ? newValues : {};

        var oldKeys = Object.keys(oldObj);
        var newKeys = Object.keys(newObj);

        document.getElementById('detail-old-status').textContent = oldKeys.length > 0
            ? 'Terdapat ' + oldKeys.length + ' kolom data sebelum perubahan.'
            : 'Tidak ada data perubahan sebelum.';

        document.getElementById('detail-new-status').textContent = newKeys.length > 0
            ? 'Terdapat ' + newKeys.length + ' kolom data sesudah perubahan.'
            : 'Tidak ada data perubahan sesudah.';

        var tbody = document.getElementById('detail-diff-tbody');
        tbody.replaceChildren();

        var seen = {};
        var allKeys = [];
        oldKeys.concat(newKeys).forEach(function(key) {
            if (!Object.prototype.hasOwnProperty.call(seen, key)) {
                seen[key] = true;
                allKeys.push(key);
            }
        });

        if (allKeys.length === 0) {
            $('#detail-diff-wrap').hide();
            return;
        }

        allKeys.forEach(function(key) {
            var hasOld = Object.prototype.hasOwnProperty.call(oldObj, key);
            var hasNew = Object.prototype.hasOwnProperty.call(newObj, key);

            var oldDisplay = hasOld ? formatChangeValue(key, oldObj[key]) : '-';
            var newDisplay = hasNew ? formatChangeValue(key, newObj[key]) : '-';

            var tr = document.createElement('tr');
            if (oldKeys.length > 0 && newKeys.length > 0 && oldDisplay !== newDisplay) {
                tr.className = 'comparison-row-changed';
            }

            var tdKey = document.createElement('td');
            tdKey.style.fontWeight = '600';
            tdKey.textContent = formatFieldLabel(key);

            var tdOld = document.createElement('td');
            tdOld.textContent = oldDisplay;

            var tdNew = document.createElement('td');
            tdNew.textContent = newDisplay;

            tr.appendChild(tdKey);
            tr.appendChild(tdOld);
            tr.appendChild(tdNew);
            tbody.appendChild(tr);
        });

        $('#detail-diff-wrap').show();
    }

    function renderDetailModal(log) {
        document.getElementById('detail-id').textContent = '#' + log.id;
        document.getElementById('detail-actor-name').textContent = log.actor_name ? log.actor_name : 'Sistem';

        if (log.actor_email) {
            document.getElementById('detail-actor-email').textContent = log.actor_email;
            $('#detail-email-row').show();
        } else {
            document.getElementById('detail-actor-email').textContent = '-';
            $('#detail-email-row').hide();
        }

        var meta = getActivityMeta(log.activity);
        var badgeEl = document.getElementById('detail-activity-badge');
        badgeEl.className = 'badge-activity ' + meta.cls;
        badgeEl.textContent = meta.label;

        document.getElementById('detail-activity-code').textContent = log.activity || '-';
        document.getElementById('detail-description').textContent = log.description || '-';
        document.getElementById('detail-created-at').textContent = log.created_at || '-';

        document.getElementById('detail-subject-type').textContent = formatSubjectDisplay(log.subject_type);
        document.getElementById('detail-subject-id').textContent =
            (log.subject_id !== null && log.subject_id !== undefined) ? String(log.subject_id) : '-';

        populateComparisonTable(log.old_values, log.new_values);
    }

    $(document).on('click', '.btn-detail-log', function() {
        var id = $(this).data('id');
        if (!id) {
            return;
        }

        if (currentDetailRequest) {
            currentDetailRequest.abort();
        }

        resetDetailModalState();
        openDetailModal();

        currentDetailRequest = $.ajax({
            url: buildShowUrl(id),
            type: 'GET',
            headers: { 'Accept': 'application/json' },
            success: function(res) {
                currentDetailRequest = null;
                $('#detail-modal-loading').hide();

                if (res && res.success && res.data) {
                    renderDetailModal(res.data);
                    $('#detail-modal-body').show();
                } else {
                    document.getElementById('detail-modal-error').textContent = 'Detail aktivitas tidak valid.';
                    $('#detail-modal-error').show();
                }
            },
            error: function(xhr, status) {
                currentDetailRequest = null;
                if (status === 'abort') {
                    return;
                }
                $('#detail-modal-loading').hide();
                var msg = extractAjaxErrorMessage(xhr, 'Gagal memuat detail aktivitas.');
                document.getElementById('detail-modal-error').textContent = msg;
                $('#detail-modal-error').show();
                showToast('error', msg);
            }
        });
    });

    $('#btn-close-modal, #btn-close-modal-x').on('click', closeDetailModal);

    $('#activity-detail-modal').on('click', function(e) {
        if (e.target === this) {
            closeDetailModal();
        }
    });

    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('#activity-detail-modal').hasClass('active')) {
            closeDetailModal();
        }
    });
})(jQuery);
</script>
@endpush
