
@extends('templates.layout')

@push('style')
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css">
@endpush

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3>Member</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="#">Home</a>
                    </li>
                    <li class="breadcrumb-item active">Member</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalMember">
                    <i class="bi bi-plus-circle"></i> MEMBER
                </button>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <button class="btn btn-outline-secondary"
                        onclick="table.download('csv', 'data-member.csv')">
                        Export CSV
                    </button>

                    <button class="btn btn-outline-secondary"
                        onclick="table.download('json', 'data-member.json')">
                        Export JSON
                    </button>

                    <button class="btn btn-outline-secondary"
                        onclick="table.print(false, true)">
                        Print
                    </button>
                </div>

                <div id="tabel-member"></div>

            </div>
        </div>

    </div>
</div>

<!-- MODAL TAMBAH MEMBER -->
<div class="modal fade" id="modalMember" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('members.store') }}"
    method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Member</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama Member</label>
                        <input type="text" name="name"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Nomor Telepon</label>
                        <input type="text" name="phone"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="address"
                            class="form-control" required></textarea>
                    </div>

                    <div class="mb-3">
    <label>Foto Member</label>
    <input type="file"
        name="image"
        class="form-control"
        accept="image/*">
</div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Tutup
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"></script>

<script>
    let table = new Tabulator("#tabel-member", {
        ajaxURL: "{{ route('members.api') }}",
        layout: "fitColumns",
        pagination: true,
        paginationSize: 10,

        columns: [
            {
                title: "ID",
                field: "id",
                width: 80
            },
            {
                title: "Nama Member",
                field: "name"
            },
            {
                title: "Email",
                field: "email"
            },
            {
                title: "Nomor Telepon",
                field: "phone"
            },
            {
                title: "Alamat",
                field: "address"
            },
            {
                title: "Aksi",
                formatter: function(cell) {
                    let id = cell.getRow().getData().id;

                    return `
                        <a href="/members/${id}/edit"
                            class="btn btn-success btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <button class="btn btn-danger btn-sm"
                            onclick="hapusMember(${id})">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    `;
                }
            }
        ]
    });

    function hapusMember(id) {
        if (!confirm("Apakah Anda yakin ingin menghapus member ini?")) {
            return;
        }

        fetch(`/members/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Gagal menghapus member");
            }
            return response.json();
        })
        .then(data => {
            alert(data.message);
            table.setData();
        })
        .catch(error => {
            alert(error.message);
        });
    }
</script>
@endpush
