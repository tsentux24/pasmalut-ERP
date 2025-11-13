<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasmalut Tools - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
    <style>
        .btn-add-outlet {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-add-outlet:hover {
            background-color: #0b5ed7;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        .btn-edit, .btn-delete {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #000;
            border: none;
        }
        .btn-edit:hover {
            background-color: #e0a800;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
        .status-active {
            color: #198754;
            font-weight: 500;
        }
        .status-inactive {
            color: #6c757d;
            font-weight: 500;
        }
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        .required::after {
            content: " *";
            color: #dc3545;
        }
        .was-validated .form-control:invalid {
            border-color: #dc3545;
        }
        .was-validated .form-control:valid {
            border-color: #198754;
        }
    </style>
</head>
<body>
    @include('navbar')
    @include('header')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Recent Activity and Files -->
        <div class="grid-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title">Daftar Outlet</div>
                    <button class="btn-add-outlet" data-bs-toggle="modal" data-bs-target="#outletModal" id="btnTambahOutlet">
                        <i class="bi bi-plus-circle"></i> Tambah Data Outlet
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="outletTable" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Outlet</th>
                                    <th>Nama Outlet</th>
                                    <th>Alamat</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Nama Manager</th>
                                    <th>Phone Manager</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($branches)&&$branches->count()>0)


                                @foreach ($branches as $itembranches)


                                <tr>
                                    <td>{{ ($branches->currentPage() -1) * $branches->perPage()+$loop->iteration }}</td>
                                    <td>{{ $itembranches->branch_code }}</td>
                                    <td>{{ $itembranches->branch_name }}</td>
                                    <td>{{ $itembranches->address }},{{ $itembranches->regency_id }},{{ $itembranches->province_id }}</td>
                                    <td>{{ $itembranches->phone }}</td>
                                    <td>{{ $itembranches->email }}</td>
                                    <td>{{ $itembranches->manager_name}}</td>
                                    <td>{{ $itembranches->manager_contact }}</td>
                                    <td><span class="status-active">Active</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-edit"
                                            data-id="{{ $itembranches->id }}"
                                            data-branch_code="{{ $itembranches->branch_code }}"
                                            data-branch_name="{{ $itembranches->branch_name }}"
                                            data-branch_address="{{ $itembranches->address }}"
                                            data-branch_city="{{ $itembranches->regency_id }}"
                                            data-branch_province="{{ $itembranches->province_id }}"
                                            data-branch_phone="{{ $itembranches->phone }}"
                                            data-branch_email="{{ $itembranches->email }}"
                                            data-branch_manager_name="{{ $itembranches->manager_name }}"
                                            data-branch_manager_contact="{{ $itembranches->manager_contact }}"
                                            data-status="{{ $itembranches->status }}">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <button class="btn-delete" data-id="1" data-nama="Aquafrost">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="13" align="center">Tidak Ada Data Cabang</td>
                                </tr>

                                 @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Outlet -->
    <div class="modal fade" id="outletModal" tabindex="-1" aria-labelledby="outletModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="outletModalLabel">Tambah Data Outlet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="outletForm" class="needs-validation" novalidate>
                        <input type="hidden" id="outletId" name="id">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="branch_name" class="form-label required">Nama Outlet</label>
                                <input type="text" class="form-control" id="branch_name" name="branch_name" required>
                                <div class="invalid-feedback">Nama outlet harus diisi</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="alamatOutlet" class="form-label required">Alamat</label>
                            <textarea class="form-control" id="branch_address" name="branch_address" rows="3" required></textarea>
                            <div class="invalid-feedback">Alamat outlet harus diisi</div>
                        </div>
                         <div class="mb-3">
                            <label for="Provinsi" class="form-label required">Provinsi</label>
                            <select class="form-control" id="provinsi" name="provinsi" required>
                                <option value="">Pilih Provinsi</option>

                            </select>
                            <div class="invalid-feedback">provinsi harus diisi</div>
                        </div>
                        <div class="mb-3">
                            <label for="branch_city" class="form-label required">Kota</label>
                            <select class="form-control" id="branch_city" name="branch_city" rows="3" required>
                                <option value="">Pilih Kota</option>

                            </select>
                            <div class="invalid-feedback">Alamat Kota harus diisi</div>
                        </div>
                         <div class="mb-3">
                            <label for="branch_city" class="form-label required">Kelurahan</label>
                            <select class="form-control" id="kelurahan" name="kelurahan"  required>
                                <option value="">Pilih Kelurahan</option>

                            </select>
                            <div class="invalid-feedback">Alamat kelurahan harus diisi</div>
                        </div>
                         <div class="mb-3">
                            <label for="managername" class="form-label required">Nama Manager</label>
                            <textarea class="form-control" id="managername" name="managername" rows="3" required></textarea>
                            <div class="invalid-feedback">Nama Manager harus diisi</div>
                        </div>
                         <div class="mb-3">
                            <label for="managername" class="form-label required">Nama Manager</label>
                            <textarea class="form-control" id="managername" name="managername" rows="3" required></textarea>
                            <div class="invalid-feedback">Nama Manager harus diisi</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required">Status</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="statusActive" value="Active" checked>
                                    <label class="form-check-label" for="statusActive">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="statusInactive" value="Inactive">
                                    <label class="form-check-label" for="statusInactive">Inactive</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnSimpanOutlet">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable
            const table = $('#outletTable').DataTable({
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Tidak ada data yang ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data tersedia",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "responsive": true,
                "pageLength": 10,
                "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]]
            });

            // Variabel untuk mode (tambah/edit)
            let isEditMode = false;
            let outletModal = new bootstrap.Modal(document.getElementById('outletModal'));

            // Event handler untuk tombol Tambah Data Outlet
            $('#btnTambahOutlet').click(function() {
                isEditMode = false;
                $('#outletModalLabel').text('Tambah Data Outlet');
                $('#outletForm')[0].reset();
                $('#outletId').val('');
                // Reset validasi
                $('#outletForm').removeClass('was-validated');
            });

            // Event handler untuk tombol Edit
            $(document).on('click', '.btn-edit', function() {
                isEditMode = true;
                $('#outletModalLabel').text('Edit Data Outlet');

                // Ambil data dari atribut data-*
                const outletData={
                    id:$(this).data('id'),
                    branch_code:$(this).data('branch_code'),
                    branch_name:$(this).data('branch_name'),
                    branch_address:$(this).data('branch_address')

                };

                // Isi form dengan data yang akan diedit
                $('#outletId').val(outletData.id);
                $('#branch_code').val(outletData.branch_code);
                $('#branch_name').val(outletData.branch_name);
                $('#branch_address').val(outletData.branch_address);

                // Set status
                if (status === 'Active') {
                    $('#statusActive').prop('checked', true);
                } else {
                    $('#statusInactive').prop('checked', true);
                }

                // Reset validasi
                $('#outletForm').removeClass('was-validated');

                // Tampilkan modal
                outletModal.show();
            });

            // Event handler untuk tombol Simpan
            $('#btnSimpanOutlet').click(function() {
                const form = $('#outletForm')[0];

                // Validasi form
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    return;
                }

                // Ambil data dari form
                const formData = {
                    id: $('#outletId').val(),
                    branch_code: $('#kodeOutlet').val(),
                    branch_name: $('#branch_name').val(),
                    alamat: $('#alamatOutlet').val(),
                    status: $('input[name="status"]:checked').val()

                };

                // Simulasi penyimpanan data
                if (isEditMode) {
                    // Update data yang ada
                    Swal.fire({
                        title: 'Berhasil!',
                        text: `Data outlet ${formData.nama_outlet} berhasil diperbarui`,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Di sini biasanya akan ada update data di tabel
                        outletModal.hide();
                    });
                } else {
                    // Tambah data baru
                    Swal.fire({
                        title: 'Berhasil!',
                        text: `Data outlet ${formData.nama_outlet} berhasil ditambahkan`,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Di sini biasanya akan ada penambahan data di tabel
                        outletModal.hide();
                    });
                }

                // Di sini biasanya akan ada AJAX request untuk menyimpan data ke server
                console.log('Data yang disimpan:', formData);
            });

            // Event handler untuk tombol Hapus
            $(document).on('click', '.btn-delete', function() {
                const id = $(this).data('id');
                const nama = $(this).data('nama');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: `Data outlet "${nama}" akan dihapus secara permanen!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Simulasi penghapusan data
                        Swal.fire(
                            'Terhapus!',
                            `Data outlet "${nama}" telah berhasil dihapus.`,
                            'success'
                        );

                        // Di sini biasanya akan ada AJAX request untuk menghapus data dari server
                        console.log(`Menghapus outlet dengan ID: ${id}`);
                    }
                });
            });

            // Event handler untuk menutup modal dan reset form
            $('#outletModal').on('hidden.bs.modal', function () {
                $('#outletForm')[0].reset();
                $('#outletForm').removeClass('was-validated');
            });
        });
    </script>
</body>
</html>
