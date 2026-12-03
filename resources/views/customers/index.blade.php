@extends('layouts.app')
@section('title', 'Pelanggan')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2>Pelanggan</h2>
        <button class="btn btn-primary" id="btn-add-customer">+ Tambah Pelanggan</button>
    </div>

    <form method="GET" action="{{ route('customers.index') }}" class="search-bar">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, no. telepon, atau alamat...">
        <button type="submit" class="btn btn-primary">Cari</button>
        @if(!empty($search))
            <a href="{{ route('customers.index') }}" class="btn btn-warning">Reset</a>
        @endif
    </form>

    <div id="customer-table-wrap">
    @if($customers->count())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="customer-tbody">
                @foreach($customers as $i => $customer)
                    <tr id="row-customer-{{ $customer->id }}">
                        <td class="row-num">{{ $customers->firstItem() + $i }}</td>
                        <td class="col-name">{{ $customer->name }}</td>
                        <td class="col-phone">{{ $customer->phone ?? '-' }}</td>
                        <td class="col-address">{{ Str::limit($customer->address, 40) ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-success btn-sm">Lihat</a>
                                @if(Auth::user()->isAdmin())
                                    <button class="btn btn-warning btn-sm btn-edit-customer" data-id="{{ $customer->id }}">Edit</button>
                                    <button class="btn btn-danger btn-sm btn-delete-customer" data-id="{{ $customer->id }}">Hapus</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:16px;">{{ $customers->links() }}</div>
    @else
        <div class="empty-state" id="empty-state">
            <p>{{ !empty($search) ? 'Tidak ada pelanggan ditemukan untuk pencarian "' . $search . '".' : 'Belum ada pelanggan. Tambahkan pelanggan pertama Anda!' }}</p>
        </div>
    @endif
    </div>
</div>

<div class="modal-overlay" id="customer-modal">
    <div class="modal-box">
        <h3 id="modal-title">Tambah Pelanggan</h3>
        <form id="customer-form">
            <div class="form-group">
                <label for="customer-name">Nama Pelanggan <span style="color:#dc2626">*</span></label>
                <input type="text" id="customer-name" name="name">
                <p class="error" id="err-name" style="display:none;"></p>
            </div>
            <div class="form-group">
                <label for="customer-phone">No. Telepon</label>
                <input type="text" id="customer-phone" name="phone" placeholder="contoh: 081234567890">
                <p class="error" id="err-phone" style="display:none;"></p>
            </div>
            <div class="form-group">
                <label for="customer-address">Alamat</label>
                <textarea id="customer-address" name="address"></textarea>
                <p class="error" id="err-address" style="display:none;"></p>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary" id="btn-save-customer">Simpan Pelanggan</button>
                <button type="button" class="btn btn-warning" id="btn-cancel-customer">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function($){
    var editingId = null;
    function openModal(title){ $('#modal-title').text(title); $('#customer-modal').addClass('active'); }
    function closeModal(){
        $('#customer-modal').removeClass('active');
        editingId = null;
        $('#customer-form')[0].reset();
        $('.error').hide().text('');
    }
    $('#btn-add-customer').on('click', function(){ editingId = null; $('#customer-form')[0].reset(); $('.error').hide(); openModal('Tambah Pelanggan'); });
    $('#btn-cancel-customer').on('click', closeModal);
    $('#customer-modal').on('click', function(e){ if(e.target === this) closeModal(); });
    @if(Auth::user()->isAdmin())
    $(document).on('click', '.btn-edit-customer', function(){
        var id = $(this).data('id'); editingId = id; $('.error').hide();
        $.ajax({ url: '/customers/' + id, headers: { 'Accept': 'application/json' }, success: function(res){
            if(res.success){ $('#customer-name').val(res.data.name); $('#customer-phone').val(res.data.phone||''); $('#customer-address').val(res.data.address||''); openModal('Edit Pelanggan'); }
        }, error: handleAjaxError });
    });
    @endif
    $('#customer-form').on('submit', function(e){
        e.preventDefault(); $('.error').hide().text('');
        var data = { name: $('#customer-name').val(), phone: $('#customer-phone').val(), address: $('#customer-address').val() };
        var url = editingId ? '/customers/' + editingId : '/customers';
        if(editingId) data._method = 'PUT';
        var $btn = $('#btn-save-customer'); $btn.prop('disabled', true).text(editingId ? 'Memperbarui...' : 'Menyimpan...');
        $.ajax({
            url: url, type: 'POST', data: data, headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res){
                showToast('success', res.message);
                if(editingId){
                    var row = $('#row-customer-' + res.data.id);
                    row.find('.col-name').text(res.data.name);
                    row.find('.col-phone').text(res.data.phone||'-');
                    row.find('.col-address').text(res.data.address ? res.data.address.substring(0,40) : '-');
                } else { location.reload(); }
                closeModal();
            },
            error: function(xhr){
                if(xhr.status === 422 && xhr.responseJSON.errors){
                    $.each(xhr.responseJSON.errors, function(f, msgs){ $('#err-' + f).text(msgs[0]).show(); });
                } else { handleAjaxError(xhr); }
            },
            complete: function(){ $btn.prop('disabled', false).text(editingId ? 'Perbarui Pelanggan' : 'Simpan Pelanggan'); }
        });
    });
    @if(Auth::user()->isAdmin())
    $(document).on('click', '.btn-delete-customer', function(){
        var id = $(this).data('id'); if(!confirm('Hapus pelanggan ini?')) return;
        $.ajax({ url: '/customers/' + id, type: 'POST', data: { _method: 'DELETE' }, headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res){ $('#row-customer-' + id).fadeOut(200, function(){ $(this).remove(); }); showToast('success', res.message); },
            error: handleAjaxError });
    });
    @endif
})(jQuery);
</script>
@endpush
