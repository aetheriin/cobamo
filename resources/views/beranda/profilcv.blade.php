@extends('layouts.app')

@section('content')
<style>
    /* warna & shape mengikuti screenshot */
    .pill-header      { background:#7a858a; color:#fff; border-radius:10px; }
    .section-title    { background:#7a858a; color:#fff; border-radius:10px; }
    .card-shell       { border-radius:14px; }
    .table thead th   { background:#6d7a80; color:#fff; border-color:#6d7a80; }
    .btn-plus         { background:#6d7a80; color:#fff; border-radius:8px; }
    .btn-plus:hover   { filter: brightness(1.05); color:#fff; }
    .btn-back         { background:#6d7a80; color:#fff; border-radius:8px; }
    .btn-back:hover   { filter: brightness(1.05); color:#fff; }
    .btn-edit         { background:#28a745; color:#fff; border-radius:8px; }
    .btn-edit:hover   { filter: brightness(1.05); color:#fff; }
    .btn-delete       { border-radius:8px; }

    /* sentuhan halus */
    .table tbody tr   { transition: background-color .15s ease; }
    .table tbody tr:hover { background:#fafafa; }
    /* tombol Edit hijau stabil (tidak "hilang" saat hover) */
.btn-edit{
  background-color:#28a745 !important;
  border-color:#28a745 !important;
  color:#fff !important;
  border-radius:8px;
}
.btn-edit:hover,
.btn-edit:focus,
.btn-edit:active,
.btn-edit:disabled{
  background-color:#218838 !important; /* sedikit lebih gelap saat hover */
  border-color:#1e7e34 !important;
  color:#fff !important;
}

/* opsional: samakan juga tombol lain biar konsisten */
.btn-plus, .btn-back{
  background-color:#6d7a80 !important;
  border-color:#6d7a80 !important;
  color:#fff !important;
  border-radius:8px;
}
.btn-plus:hover, .btn-back:hover{
  background-color:#5e6a70 !important;
  border-color:#5a656a !important;
  color:#fff !important;
}

</style>

<div class="container">

    {{-- Pill "Beranda" --}}
    <div class="mb-4">
        <div class="card shadow-sm border-0 p-3 pill-header">
            <h6 class="m-0">
                <i class="bi bi-house-door-fill"></i>
                <strong>Beranda</strong>
            </h6>
        </div>
    </div>

    {{-- Shell utama --}}
    <div class="card border-0 shadow-sm p-4 card-shell">
        {{-- Judul tengah + tombol tambah --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="flex-grow-1 d-flex justify-content-center">
                <div class="px-4 py-2 section-title text-center" style="min-width:320px;">
                    <strong>Daftar Profil CV</strong>
                </div>
            </div>
            <button class="btn btn-plus ms-3" data-bs-toggle="modal" data-bs-target="#modalCreate">
                <i class="bi bi-plus-lg"></i> Tambah
            </button>
        </div>

        {{-- flash message --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Tabel data --}}
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width:70px;">No</th>
                        <th>Nama CV</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>Fax</th>
                        <th style="width:130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $row)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{!! nl2br(e($row->address)) !!}</td>
                            <td>{{ $row->email ?? '-' }}</td>
                            <td>{{ $row->fax ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button
                                        class="btn btn-edit btn-sm"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        data-id="{{ $row->id }}"
                                        data-name="{{ $row->name }}"
                                        data-address="{{ $row->address }}"
                                        data-email="{{ $row->email }}"
                                        data-fax="{{ $row->fax }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <!-- <button
                                        class="btn btn-outline-danger btn-sm btn-delete"
                                        data-bs-toggle="modal" data-bs-target="#modalDelete"
                                        data-id="{{ $row->id }}"
                                        data-name="{{ $row->name }}">
                                        <i class="bi bi-trash"></i>
                                    </button> -->
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- tombol kembali bawah kiri --}}
        <div class="mt-3">
            <a href="{{ route('home') }}" class="btn btn-back">
                <i class="bi bi-arrow-left-short"></i> Kembali
            </a>
        </div>
    </div>
</div>

{{-- ================= MODALS ================= --}}

{{-- CREATE --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form action="{{ route('profilcv.store') }}" method="POST">
        @csrf
        <input type="hidden" name="modal_source" value="create">
        <div class="modal-header" style="background:#7a858a;color:#fff;">
          <h6 class="modal-title">Tambah Profil CV</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3 p-4">
          <div class="col-md-6">
            <label class="form-label">CV Name</label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan Nama CV" value="{{ old('name') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan Email CV" value="{{ old('email') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" placeholder="Masukkan Address CV" value="{{ old('address') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Fax</label>
            <input type="text" name="fax" class="form-control" placeholder="Masukkan Fax CV" value="{{ old('fax') }}">
          </div>

          @if($errors->any() && old('modal_source') === 'create')
            <div class="col-12">
              <div class="alert alert-danger mb-0">
                <div class="fw-bold">Periksa kembali:</div>
                <ul class="mb-0">
                  @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                </ul>
              </div>
            </div>
          @endif
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- EDIT --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formEdit" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="modal_source" value="edit">
        <div class="modal-header" style="background:#7a858a;color:#fff;">
          <h6 class="modal-title">Edit Profil CV</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3 p-4">
          <div class="col-md-6">
            <label class="form-label">CV Name</label>
            <input type="text" name="name" id="edit_name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="edit_email" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Address</label>
            <input type="text" name="address" id="edit_address" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Fax</label>
            <input type="text" name="fax" id="edit_fax" class="form-control">
          </div>

          @if($errors->any() && old('modal_source') === 'edit')
            <div class="col-12">
              <div class="alert alert-danger mb-0">
                <div class="fw-bold">Periksa kembali:</div>
                <ul class="mb-0">
                  @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                </ul>
              </div>
            </div>
          @endif
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- DELETE --}}
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formDelete" method="POST">
        @csrf @method('DELETE')
        <div class="modal-header" style="background:#7a858a;color:#fff;">
          <h6 class="modal-title">Hapus Profil CV</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <p class="mb-0">Yakin ingin menghapus: <strong id="del_name">-</strong> ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS isi modal edit & delete + reopen modal saat error --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.btn-edit');
    const deleteButtons = document.querySelectorAll('.btn-delete');
    const formEdit   = document.getElementById('formEdit');
    const formDelete = document.getElementById('formDelete');

    editButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const id      = btn.dataset.id;
            const name    = btn.dataset.name || '';
            const address = btn.dataset.address || '';
            const email   = btn.dataset.email || '';
            const fax     = btn.dataset.fax || '';

            formEdit.action = "{{ url('profilcv') }}/" + id;
            document.getElementById('edit_name').value    = name;
            document.getElementById('edit_address').value = address;
            document.getElementById('edit_email').value   = email;
            document.getElementById('edit_fax').value     = fax;
        });
    });

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const id   = btn.dataset.id;
            const name = btn.dataset.name || '';
            formDelete.action = "{{ url('profilcv') }}/" + id;
            document.getElementById('del_name').textContent = name;
        });
    });

    @if ($errors->any())
        @if (old('modal_source') === 'create')
            new bootstrap.Modal(document.getElementById('modalCreate')).show();
        @elseif (old('modal_source') === 'edit')
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        @endif
    @endif
});
</script>
@endsection
