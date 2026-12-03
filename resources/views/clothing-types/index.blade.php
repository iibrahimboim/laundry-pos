@extends('layouts.app')
@section('title', 'Jenis Pakaian')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2>Jenis Pakaian & Harga</h2>
        <button class="btn btn-primary" id="btn-add-clothing">+ Tambah Jenis Pakaian</button>
    </div>

    <div class="search-bar">
        <input type="text" id="search-input-clothing" value="{{ $search ?? '' }}" placeholder="Cari jenis pakaian...">
        <a href="{{ route('clothing-types.index') }}" class="btn btn-warning" id="btn-reset-search-clothing" style="display:none;">Reset</a>
    </div>

    @if($clothingTypes->count())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Harga / Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="clothing-tbody">
                @foreach($clothingTypes as $i => $item)
                    <tr id="row-clothing-{{ $item->id }}">
                        <td class="row-num">{{ $clothingTypes->firstItem() + $i }}</td>
                        <td class="col-name"><strong>{{ $item->name }}</strong></td>
                        <td class="col-price">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-warning btn-sm btn-edit-clothing" data-id="{{ $item->id }}">Edit</button>
                                <button class="btn btn-danger btn-sm btn-delete-clothing" data-id="{{ $item->id }}">Hapus</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 16px;">{{ $clothingTypes->links() }}</div>
    @else
        <div class="empty-state" id="empty-state-clothing">
            <p>Tidak ada jenis pakaian ditemukan.</p>
        </div>
    @endif
</div>

<!-- Modal -->
<div class="modal-overlay" id="clothing-modal">
    <div class="modal-box">
        <h3 id="modal-title-clothing">Tambah Jenis Pakaian</h3>
        <form id="clothing-form">
            <div class="form-group">
                <label for="clothing-name">Nama Jenis Pakaian <span style="color:#dc2626">*</span></label>
                <input type="text" id="clothing-name" name="name" placeholder="contoh: Kaos, Jaket, Selimut">
                <p class="error" id="err-clothing-name" style="display:none;"></p>
            </div>
            <div class="form-group">
                <label for="clothing-price">Harga (Rp) <span style="color:#dc2626">*</span></label>
                <input type="number" id="clothing-price" name="price" min="0" step="100" placeholder="contoh: 5000">
                <p class="error" id="err-clothing-price" style="display:none;"></p>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary" id="btn-save-clothing">Simpan Jenis Pakaian</button>
                <button type="button" class="btn btn-warning" id="btn-cancel-clothing">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function($){
    var editingId = null;

    function openModal(title){ $('#modal-title-clothing').text(title); $('#clothing-modal').addClass('active'); }
    function closeModal(){
        $('#clothing-modal').removeClass('active');
        editingId = null;
        $('#clothing-form')[0].reset();
        $('.error').hide().text('');
    }

    $('#btn-add-clothing').on('click', function(){ editingId = null; $('#clothing-form')[0].reset(); $('.error').hide(); openModal('Tambah Jenis Pakaian'); });
    $('#btn-cancel-clothing').on('click', closeModal);
    $('#clothing-modal').on('click', function(e){ if(e.target === this) closeModal(); });

    $(document).on('click', '.btn-edit-clothing', function(){
        var id = $(this).data('id');
        editingId = id;
        $('.error').hide();
        $.get('/clothing-types/' + id + '/edit', function(res){
            if(res.success){ $('#clothing-name').val(res.data.name); $('#clothing-price').val(Number(res.data.price)); openModal('Edit Jenis Pakaian'); }
        }, 'json').fail(handleAjaxError);
    });

    $('#clothing-form').on('submit', function(e){
        e.preventDefault();
        $('.error').hide().text('');
        var data = { name: $('#clothing-name').val(), price: $('#clothing-price').val() };
        var url = editingId ? '/clothing-types/' + editingId : '/clothing-types';
        if(editingId) data._method = 'PUT';
        var $btn = $('#btn-save-clothing');
        $btn.prop('disabled', true).text(editingId ? 'Memperbarui...' : 'Menyimpan...');
        $.ajax({
            url: url, type: 'POST', data: data, headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res){
                showToast('success', res.message);
                if(editingId){
                    var row = $('#row-clothing-' + res.data.id);
                    row.find('.col-name strong').text(res.data.name);
                    row.find('.col-price').text('Rp ' + Number(res.data.price).toLocaleString('id-ID'));
                } else {
                    if($('#empty-state-clothing').length) $('#empty-state-clothing').remove();
                    location.reload();
                }
                closeModal();
            },
            error: function(xhr){
                if(xhr.status === 422 && xhr.responseJSON.errors){
                    if(xhr.responseJSON.errors.name) $('#err-clothing-name').text(xhr.responseJSON.errors.name[0]).show();
                    if(xhr.responseJSON.errors.price) $('#err-clothing-price').text(xhr.responseJSON.errors.price[0]).show();
                } else { handleAjaxError(xhr); }
            },
            complete: function(){ $btn.prop('disabled', false).text(editingId ? 'Perbarui Jenis Pakaian' : 'Simpan Jenis Pakaian'); }
        });
    });

    $(document).on('click', '.btn-delete-clothing', function(){
        var id = $(this).data('id');
        if(!confirm('Hapus jenis pakaian ini?')) return;
        $.ajax({
            url: '/clothing-types/' + id, type: 'POST', data: { _method: 'DELETE' }, headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res){
                $('#row-clothing-' + id).fadeOut(200, function(){ $(this).remove(); });
                showToast('success', res.message);
            },
            error: handleAjaxError
        });
    });
})(jQuery);
</script>
@endpush
