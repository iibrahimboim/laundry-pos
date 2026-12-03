@extends('layouts.app')

@section('title', 'Daftar Pengguna - Laundry POS')

@section('content')
<div class="card">
    <div class="flex-between">
        <div>
            <h2>Daftar Pengguna</h2>
            <p class="text-muted" style="margin-top:-10px;">Kelola akun Admin dan Kasir yang terdaftar dalam sistem.</p>
        </div>
        <button type="button" class="btn btn-primary" id="btn-add-user">+ Pengguna Baru</button>
    </div>

    <form method="GET" action="{{ route('register') }}" class="search-bar">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau email pengguna...">
        <button type="submit" class="btn btn-primary">Cari</button>
        @if(!empty($search))
            <a href="{{ route('register') }}" class="btn btn-warning">Reset</a>
        @endif
    </form>

    @if($users->count())
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 48px;">#</th>
                        <th>Nama / Username</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Terdaftar</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="user-tbody">
                    @foreach($users as $i => $user)
                        <tr id="row-user-{{ $user->id }}">
                            <td class="row-num">{{ $users->firstItem() + $i }}</td>
                            <td class="col-name">
                                <strong>{{ $user->name }}</strong>
                                @if($user->id === Auth::id())
                                    <span class="badge" style="background:#f1f5f9; color:#475569; margin-left:4px;">Anda</span>
                                @endif
                            </td>
                            <td class="col-email">{{ $user->email }}</td>
                            <td class="col-role">
                                @if($user->role === 'admin')
                                    <span class="badge" style="background:#e0e7ff; color:#3730a3;">Admin</span>
                                @else
                                    <span class="badge" style="background:#e0f2fe; color:#0369a1;">Kasir</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at?->format('d M Y H:i') ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <button type="button" class="btn btn-warning btn-sm btn-edit-user" data-id="{{ $user->id }}">Edit</button>
                                    @if($user->id !== Auth::id())
                                        <button type="button" class="btn btn-danger btn-sm btn-delete-user" data-id="{{ $user->id }}">Hapus</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px;">{{ $users->links() }}</div>
    @else
        <div class="empty-state" id="empty-state-users">
            <p>{{ !empty($search) ? 'Tidak ada pengguna ditemukan untuk pencarian "' . $search . '".' : 'Belum ada akun pengguna terdaftar.' }}</p>
        </div>
    @endif
</div>

<!-- Modal Tambah / Edit Pengguna -->
<div class="modal-overlay" id="user-modal" aria-hidden="true">
    <div class="modal-box">
        <h3 id="user-modal-title">Tambah Pengguna Baru</h3>
        <form id="user-form">
            <div class="form-group">
                <label for="user-name">Nama / Username <span style="color:#dc2626">*</span></label>
                <input type="text" id="user-name" name="name" placeholder="Masukkan nama pengguna">
                <p class="error" id="err-user-name" style="display:none;"></p>
            </div>

            <div class="form-group">
                <label for="user-email">Email <span style="color:#dc2626">*</span></label>
                <input type="email" id="user-email" name="email" placeholder="contoh: kasir@laundry.com">
                <p class="error" id="err-user-email" style="display:none;"></p>
            </div>

            <div class="form-group">
                <label for="user-password">
                    Kata Sandi <span id="password-required-mark" style="color:#dc2626">*</span>
                </label>
                <input type="password" id="user-password" name="password" placeholder="Minimal 8 karakter">
                <small id="password-hint" class="text-muted" style="display:block; margin-top:4px;">Minimal 8 karakter.</small>
                <p class="error" id="err-user-password" style="display:none;"></p>
            </div>

            <div class="form-group">
                <label for="user-password-confirmation">
                    Konfirmasi Kata Sandi <span id="password-confirm-required-mark" style="color:#dc2626">*</span>
                </label>
                <input type="password" id="user-password-confirmation" name="password_confirmation" placeholder="Ulangi kata sandi">
            </div>

            <div class="form-group">
                <label for="user-role">Peran <span style="color:#dc2626">*</span></label>
                <select id="user-role" name="role">
                    <option value="">-- Pilih Peran --</option>
                    <option value="cashier">Kasir</option>
                    <option value="admin">Admin</option>
                </select>
                <p class="error" id="err-user-role" style="display:none;"></p>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn btn-primary" id="btn-save-user">Buat Akun</button>
                <button type="button" class="btn btn-warning" id="btn-cancel-user">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function($) {
    var editingUserId = null;
    var storeUrl = "{{ route('register') }}";
    var editUrlTemplate = "{{ route('users.edit', ['user' => 0]) }}";
    var updateUrlTemplate = "{{ route('users.update', ['user' => 0]) }}";
    var destroyUrlTemplate = "{{ route('users.destroy', ['user' => 0]) }}";

    function buildUserUrl(template, id) {
        return template.replace(/\/0(\/edit)?$/, '/' + encodeURIComponent(Number(id)) + '$1');
    }

    function clearErrors() {
        $('#user-form .error').hide().text('');
    }

    function openCreateModal() {
        editingUserId = null;
        $('#user-form')[0].reset();
        clearErrors();
        $('#user-modal-title').text('Tambah Pengguna Baru');
        $('#password-required-mark, #password-confirm-required-mark').show();
        $('#user-password').attr('placeholder', 'Minimal 8 karakter');
        $('#user-password-confirmation').attr('placeholder', 'Ulangi kata sandi');
        $('#password-hint').text('Minimal 8 karakter.');
        $('#btn-save-user').text('Buat Akun');
        $('#user-modal').addClass('active').attr('aria-hidden', 'false');
    }

    function openEditModal(user) {
        editingUserId = user.id;
        $('#user-form')[0].reset();
        clearErrors();
        $('#user-modal-title').text('Edit Pengguna');
        $('#user-name').val(user.name);
        $('#user-email').val(user.email);
        $('#user-role').val(user.role);
        $('#password-required-mark, #password-confirm-required-mark').hide();
        $('#user-password').val('').attr('placeholder', 'Kosongkan jika tidak diubah');
        $('#user-password-confirmation').val('').attr('placeholder', 'Kosongkan jika tidak diubah');
        $('#password-hint').text('Kosongkan jika tidak ingin mengganti kata sandi (jika diisi, min. 8 karakter).');
        $('#btn-save-user').text('Simpan Perubahan');
        $('#user-modal').addClass('active').attr('aria-hidden', 'false');
    }

    function closeModal() {
        $('#user-modal').removeClass('active').attr('aria-hidden', 'true');
        editingUserId = null;
        $('#user-form')[0].reset();
        clearErrors();
    }

    $('#btn-add-user').on('click', openCreateModal);
    $('#btn-cancel-user').on('click', closeModal);
    $('#user-modal').on('click', function(e) {
        if (e.target === this) closeModal();
    });
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $('#user-modal').hasClass('active')) closeModal();
    });

    $(document).on('click', '.btn-edit-user', function() {
        var id = $(this).data('id');
        $.ajax({
            url: buildUserUrl(editUrlTemplate, id),
            type: 'GET',
            headers: { 'Accept': 'application/json' },
            success: function(res) {
                if (res && res.success && res.data) {
                    openEditModal(res.data);
                }
            },
            error: handleAjaxError
        });
    });

    $('#user-form').on('submit', function(e) {
        e.preventDefault();
        clearErrors();

        var isEdit = editingUserId !== null;
        var payload = {
            name: $('#user-name').val(),
            email: $('#user-email').val(),
            role: $('#user-role').val()
        };

        var passwordVal = $('#user-password').val();
        var passwordConfirmVal = $('#user-password-confirmation').val();
        if (!isEdit || passwordVal !== '' || passwordConfirmVal !== '') {
            payload.password = passwordVal;
            payload.password_confirmation = passwordConfirmVal;
        }

        if (isEdit) {
            payload._method = 'PUT';
        }

        var $btn = $('#btn-save-user');
        $btn.prop('disabled', true).text(isEdit ? 'Menyimpan...' : 'Membuat Akun...');

        $.ajax({
            url: isEdit ? buildUserUrl(updateUrlTemplate, editingUserId) : storeUrl,
            type: 'POST',
            data: payload,
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res) {
                showToast('success', res.message || 'Data pengguna tersimpan.');
                closeModal();
                setTimeout(function() { location.reload(); }, 400);
            },
            error: function(xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(field, msgs) {
                        $('#err-user-' + field).text(msgs[0]).show();
                    });
                } else {
                    handleAjaxError(xhr);
                }
            },
            complete: function() {
                $btn.prop('disabled', false).text(isEdit ? 'Simpan Perubahan' : 'Buat Akun');
            }
        });
    });

    $(document).on('click', '.btn-delete-user', function() {
        var id = $(this).data('id');
        if (!confirm('Hapus akun pengguna ini?')) return;

        $.ajax({
            url: buildUserUrl(destroyUrlTemplate, id),
            type: 'POST',
            data: { _method: 'DELETE' },
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            success: function(res) {
                $('#row-user-' + id).fadeOut(200, function() { $(this).remove(); });
                showToast('success', res.message || 'Akun pengguna berhasil dihapus.');
            },
            error: handleAjaxError
        });
    });
})(jQuery);
</script>
@endpush
