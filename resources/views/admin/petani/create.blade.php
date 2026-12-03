@extends('layouts.admin')
@section('title', 'Tambah Petani')
@section('page-title', 'Tambah Data Petani')
@section('content')
<div class="card" style="max-width:540px;">
    <div class="card-header">Formulir Petani &amp; Akun Login</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.petani.store') }}" style="display:flex; flex-direction:column; gap:16px;">
            @csrf
            <div>
                <label class="form-label">Nama Lengkap <span style="color:#b91c1c;">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" required>
            </div>
            <div>
                <label class="form-label">NIK (opsional)</label>
                <input type="text" name="nik" value="{{ old('nik') }}" class="form-control" maxlength="20">
            </div>
            <div>
                <label class="form-label">No. HP <span style="color:#b91c1c;">*</span></label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control" required>
            </div>
            <div>
                <label class="form-label">Alamat Dusun <span style="color:#b91c1c;">*</span></label>
                <input type="text" name="alamat_dusun" value="{{ old('alamat_dusun') }}" class="form-control" required>
            </div>

            <div style="border-top:1px solid rgba(13,42,28,.08); padding-top:16px; margin-top:4px; display:flex; flex-direction:column; gap:14px;">
                <div style="font-size:13px; font-weight:600; color:var(--p-ink);">Pengaturan Akun Login Petani</div>
                <div>
                    <label class="form-label">Username <span style="color:#b91c1c;">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Contoh: pak_budi atau 08123456789" required>
                </div>
                <div x-data="{ show: false }">
                    <label class="form-label">Password <span style="color:#b91c1c;">*</span></label>
                    <div style="position:relative;">
                        <input :type="show ? 'text' : 'password'" name="password" class="form-control" style="padding-right:40px;" minlength="4" placeholder="Minimal 4 karakter" required>
                        <button type="button" @click="show = !show"
                                style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--p-muted); display:grid; place-items:center;"
                                :title="show ? 'Sembunyikan' : 'Tampilkan'">
                            <svg x-show="!show" width="16" height="16" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                            <svg x-show="show" x-cloak width="16" height="16" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd"/><path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:10px; align-items:center; padding-top:4px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.petani.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
