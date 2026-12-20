
@extends('templates.layout')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3>Edit Member</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('members.index') }}">Member</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Member</h3>
            </div>

           <form action="{{ route('members.update', $member->id) }}"
    method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Member</label>
                        <input type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $member->name) }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $member->email) }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', $member->phone) }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address"
                            class="form-control"
                            rows="3"
                            required>{{ old('address', $member->address) }}</textarea>
                    </div>

                    <div class="mb-3">
    <label class="form-label">Foto Member</label>

    @if($member->image)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $member->image) }}"
                width="100" height="100"
                style="object-fit:cover;border-radius:8px;">
        </div>
    @endif

    <input type="file"
        name="image"
        class="form-control"
        accept="image/*">

    <small class="text-muted">
        Kosongkan jika tidak ingin mengganti foto.
    </small>
</div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>

                    <a href="{{ route('members.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection
