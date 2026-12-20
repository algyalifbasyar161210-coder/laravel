@extends('templates.layout')

@push('style')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Products</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="#">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Products
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="card">

                        <!-- HEADER -->
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">

                            <button type="button"
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#createProductModal">

                                <i class="bi bi-plus-circle me-1"></i>
                                PRODUCT

                            </button>

                            <div style="min-width: 240px;">
                                <input type="search"
                                    id="product-search"
                                    class="form-control form-control-sm"
                                    placeholder="Cari nama atau deskripsi produk...">
                            </div>

                        </div>

                        <!-- BODY -->
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <!-- EXPORT BUTTON -->
                            <div class="d-flex flex-wrap gap-2 mb-3">

                                <button id="export-csv"
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary">

                                    <i class="bi bi-filetype-csv me-1"></i>
                                    Export CSV

                                </button>

                                <button id="export-json"
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary">

                                    <i class="bi bi-filetype-json me-1"></i>
                                    Export JSON

                                </button>

                                <button id="print-table"
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary">

                                    <i class="bi bi-printer me-1"></i>
                                    Print

                                </button>

                            </div>

                            <!-- PRODUCT TABLE -->
                            <div id="product-table"
                                aria-label="Products"
                                data-validation-errors="{{ $errors->any() ? '1' : '0' }}">
                            </div>

                            <!-- PAGINATION -->
                            <div id="table-pagination"
                                class="d-flex flex-wrap gap-2 justify-content-end mt-2">
                            </div>

                        </div>

                        <!-- FOOTER -->
                        <div class="card-footer">
                            Copyright &copy; 2026
                            <strong>ZieMarket</strong>. All rights reserved.
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection


<!-- MODAL TAMBAH PRODUCT -->
@section('modal')
    @include('products.modal')
@endsection


@push('script')

<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
    crossorigin="anonymous"></script>

<script>
    const storageBaseUrl = "{{ rtrim(asset('storage'), '/') }}";
    const productsBaseUrl = "{{ url('products') }}";
    const csrfToken = "{{ csrf_token() }}";

    const rupiahFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    });

    function createPlaceholderElement() {
        const span = document.createElement('span');
        span.className = 'badge text-bg-secondary';
        span.textContent = 'No Image';
        return span;
    }

    document.addEventListener('DOMContentLoaded', () => {

        // PRODUCT TABLE
        const table = new Tabulator('#product-table', {

            ajaxURL: "{{ route('products.api') }}",

            layout: 'fitColumns',

            filterMode: 'local',

            pagination: 'local',

            paginationElement: document.getElementById('table-pagination'),

            paginationSize: 10,

            paginationSizeSelector: [10, 25, 50, 100],

            movableColumns: true,

            placeholder: 'Belum ada data produk.',

            columns: [

                {
                    title: 'ID',
                    field: 'id',
                    width: 70,
                    headerSort: true,
                    hozAlign: 'center',
                },

                {
                    title: 'Foto',
                    field: 'image',
                    width: 95,
                    hozAlign: 'center',
                    vertAlign: 'middle',
                    headerSort: false,
                    formatter: function (cell) {
                        const imagePath = cell.getValue();
                        const rowData = cell.getRow().getData();

                        if (!imagePath) {
                            return createPlaceholderElement();
                        }

                        const wrapper = document.createElement('div');
                        const img = document.createElement('img');
                        img.src = `${storageBaseUrl}/${String(imagePath).replace(/^\/+/, '')}`;
                        img.alt = rowData.name || 'Product Image';
                        img.width = 56;
                        img.height = 56;
                        img.className = 'rounded border';
                        img.style.objectFit = 'cover';
                        img.onerror = function () {
                            wrapper.replaceChildren(createPlaceholderElement());
                        };

                        wrapper.appendChild(img);
                        return wrapper;
                    },
                },

                {
                    title: 'Product Name',
                    field: 'name',
                    minWidth: 160,
                    vertAlign: 'middle',
                },

                {
                    title: 'Description',
                    field: 'description',
                    minWidth: 180,
                    vertAlign: 'middle',
                    formatter: function (cell) {
                        const text = cell.getValue() || '-';
                        const span = document.createElement('span');
                        span.textContent = text;
                        span.title = text;
                        return span;
                    },
                },

                {
                    title: 'Price',
                    field: 'price',
                    width: 150,
                    vertAlign: 'middle',
                    sorter: 'number',
                    formatter: function (cell) {
                        const value = Number(cell.getValue() ?? 0);
                        return Number.isFinite(value) ? rupiahFormatter.format(value) : 'Rp 0';
                    },
                },

                {
                    title: 'Stock',
                    field: 'stock',
                    width: 95,
                    vertAlign: 'middle',
                    hozAlign: 'center',
                    sorter: 'number',
                },

                // EDIT DAN HAPUS
                {
                    title: 'Aksi',
                    field: 'id',
                    headerSort: false,
                    width: 180,
                    hozAlign: 'center',
                    vertAlign: 'middle',
                    download: false,
                    print: false,
                    formatter: function (cell) {
                        const id = cell.getValue();
                        const container = document.createElement('div');
                        container.className = 'd-flex justify-content-center gap-1';

                        const editLink = document.createElement('a');
                        editLink.href = `${productsBaseUrl}/${encodeURIComponent(id)}/edit`;
                        editLink.className = 'btn btn-success btn-sm';
                        editLink.innerHTML = '<i class="bi bi-pencil-square"></i> Edit';

                        const deleteBtn = document.createElement('button');
                        deleteBtn.type = 'button';
                        deleteBtn.className = 'btn btn-danger btn-sm';
                        deleteBtn.innerHTML = '<i class="bi bi-trash"></i> Hapus';
                        deleteBtn.addEventListener('click', () => deleteProduct(id));

                        container.appendChild(editLink);
                        container.appendChild(deleteBtn);
                        return container;
                    },
                },

            ],

        });

        // SEARCH FILTER
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.addEventListener('input', (event) => {
                const keyword = event.target.value.trim();
                if (!keyword) {
                    table.clearFilter();
                    return;
                }
                table.setFilter([
                    [
                        { field: 'name', type: 'like', value: keyword },
                        { field: 'description', type: 'like', value: keyword },
                    ]
                ]);
            });
        }

        // PAGINATION STYLE
        table.on('renderComplete', () => {
            document.querySelectorAll('#table-pagination button').forEach((button) => {
                button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
            });
        });

        // EXPORT CSV
        document.getElementById('export-csv')
            .addEventListener('click', () => {
                table.download('csv', 'products.csv');
            });

        // EXPORT JSON
        document.getElementById('export-json')
            .addEventListener('click', () => {
                table.download('json', 'products.json');
            });

        // PRINT
        document.getElementById('print-table')
            .addEventListener('click', () => {
                table.print(false, true);
            });

        // LIVE PREVIEW FOR CREATE MODAL IMAGE
        const createImageInput = document.getElementById('image');
        const createPreviewWrapper = document.getElementById('create-image-preview-wrapper');
        const createPreviewImg = document.getElementById('create-image-preview');
        if (createImageInput && createPreviewWrapper && createPreviewImg) {
            let objectUrl = null;
            createImageInput.addEventListener('change', (event) => {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                const file = event.target.files?.[0];
                if (!file) {
                    createPreviewWrapper.classList.add('d-none');
                    createPreviewImg.removeAttribute('src');
                    return;
                }
                objectUrl = URL.createObjectURL(file);
                createPreviewImg.src = objectUrl;
                createPreviewWrapper.classList.remove('d-none');
            });
        }

        // SHOW MODAL IF VALIDATION ERROR
        const hasValidationErrors =
            document.getElementById('product-table')
                .dataset.validationErrors === '1';

        if (hasValidationErrors) {
            const modalElement = document.getElementById('createProductModal');
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }

    });

    // DELETE PRODUCT
    function deleteProduct(id) {
        const confirmation = confirm(
            'Apakah kamu yakin ingin menghapus produk ini?'
        );

        if (!confirmation) {
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `${productsBaseUrl}/${encodeURIComponent(id)}`;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = csrfToken;
        form.appendChild(csrf);

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';
        form.appendChild(method);

        document.body.appendChild(form);
        form.submit();
    }
</script>

@endpush
