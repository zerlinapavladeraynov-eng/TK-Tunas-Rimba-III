@extends('layouts.admin')

@section('title', 'Data Pengguna — Admin TK Tunas Rimba')
@section('page_title', 'Data Pengguna')
@section('breadcrumb', 'Kelola akun Administrator dan Orang Tua/Wali')

@section('content')
    <div class="tr-card p-3 p-md-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="d-flex gap-2">
            <select name="role" class="form-select" style="max-width: 210px;">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="orang_tua" @selected(request('role') === 'orang_tua')>Orang Tua</option>
            </select>
            <button type="submit" class="btn btn-tr-primary">Filter</button>
        </form>
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
        </button>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>WhatsApp</th>
                        <th>Role</th>
                        <th>Status Akun</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->nama }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->no_whatsapp ?? '-' }}</td>
                            <td>
                                <span class="badge-status {{ $u->role === 'admin' ? 'badge-diterima' : 'badge-info-soft' }}">
                                    {{ $u->role === 'admin' ? 'Admin' : 'Orang Tua' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-status {{ $u->status_akun === 'aktif' ? 'badge-diterima' : ($u->status_akun === 'nonaktif' ? 'badge-ditolak' : 'badge-menunggu') }}">
                                    {{ $u->status_akun }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id_user }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @if ($u->id_user !== auth()->id())
                                    <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                        <div class="modal fade" id="editUser{{ $u->id_user }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.pengguna.update', $u) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Pengguna</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body d-grid gap-3">
                                            <div>
                                                <label class="form-label">Nama</label>
                                                <input type="text" name="nama" class="form-control" value="{{ $u->nama }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" value="{{ $u->email }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">No. WhatsApp</label>
                                                <input type="text" name="no_whatsapp" class="form-control" value="{{ $u->no_whatsapp }}">
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label">Role</label>
                                                    <select name="role" class="form-select" required>
                                                        <option value="orang_tua" @selected($u->role === 'orang_tua')>Orang Tua</option>
                                                        <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Status Akun</label>
                                                    <select name="status_akun" class="form-select" required>
                                                        <option value="menunggu_verifikasi" @selected($u->status_akun === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
                                                        <option value="aktif" @selected($u->status_akun === 'aktif')>Aktif</option>
                                                        <option value="nonaktif" @selected($u->status_akun === 'nonaktif')>Nonaktif</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label">Password Baru (Opsional)</label>
                                                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-tr-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="p-3 border-top">{{ $users->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.pengguna.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">No. WhatsApp</label>
                            <input type="text" name="no_whatsapp" class="form-control">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="orang_tua">Orang Tua</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Status Akun</label>
                                <select name="status_akun" class="form-select" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" minlength="8" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-tr-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
