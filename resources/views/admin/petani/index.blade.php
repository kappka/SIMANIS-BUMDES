@extends('layouts.admin')
@section('title', 'Data Petani')
@section('page-title', 'Petani & Lahan')
@section('content')

<div style="display:flex; align-items:center; gap:8px; margin-bottom:20px; flex-wrap:wrap;">
    <a href="{{ route('admin.petani.index') }}" class="btn {{ request()->routeIs('admin.petani.*') ? 'btn-primary' : 'btn-ghost' }} btn-sm">Data Petani</a>
    <a href="{{ route('admin.lahan.index') }}" class="btn btn-ghost btn-sm">Data Lahan</a>
    <a href="{{ route('admin.petani.create') }}" class="btn btn-accent btn-sm" style="margin-left:auto;">+ Tambah Petani</a>
</div>

<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Petani</th>
                    <th>NIK</th>
                    <th>No. HP</th>
                    <th>Dusun</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petanis as $p)
                    <tr>
                        <td style="font-weight:600;">{{ $p->nama }}</td>
                        <td style="color: var(--p-muted);">{{ $p->nik ?? '—' }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td>{{ $p->alamat_dusun }}</td>
                        <td>
                            @if($p->user)
                                <span class="badge badge-green">{{ $p->user->username }}</span>
                            @else
                                <span style="font-size:12px; color: var(--p-muted);">Belum ada akun</span>
                            @endif
                        </td>
                        <td>
                            @if($p->user && $p->user->plain_password)
                                <div x-data="{ show: false }" style="display:inline-flex; align-items:center; gap:6px;">
                                    <code x-text="show ? @js($p->user->plain_password) : '••••••••'"
                                          style="font-family: 'SF Mono', 'Fira Code', ui-monospace, monospace; font-size:12px; background:var(--p-bg); padding:2px 7px; border-radius:5px; border:1px solid rgba(13,42,28,.08);"></code>
                                    <button type="button" @click="show = !show"
                                            :title="show ? 'Sembunyikan password' : 'Lihat password'"
                                            style="background:none; border:none; cursor:pointer; color:var(--p-muted); display:grid; place-items:center; padding:2px;">
                                        <svg x-show="!show" width="15" height="15" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <svg x-show="show" x-cloak width="15" height="15" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd"/>
                                            <path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z"/>
                                        </svg>
                                    </button>
                                </div>
                            @elseif($p->user)
                                <span style="font-size:12px; color: var(--p-muted);">Belum tercatat</span>
                            @else
                                <span style="font-size:12px; color: var(--p-muted);">—</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <a href="{{ route('admin.petani.edit', $p) }}" class="btn btn-info btn-xs">Edit / Kelola Akun</a>
                                <form method="POST" action="{{ route('admin.petani.reset-akun', $p) }}" class="inline"
                                      onsubmit="return confirm('Reset username & password ke No. HP petani?')">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-xs">Reset ke No. HP</button>
                                </form>
                                <form method="POST" action="{{ route('admin.petani.destroy', $p) }}" class="inline"
                                      onsubmit="return confirm('Hapus data petani ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:24px; color: var(--p-muted); font-size:13px;">Belum ada data petani.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
