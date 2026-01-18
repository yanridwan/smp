<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>XYZ | Data Pegawai</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/') ?>plugins/fontawesome-free/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet"
        href="<?= base_url('assets/admin/') ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="<?= base_url('assets/admin/') ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet"
        href="<?= base_url('assets/admin/') ?>plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/') ?>dist/css/adminlte.min.css">



    <link rel="icon" href="<?= base_url('assets/user/') ?>img/logo.png">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/') ?>plugins/select2/css/select2.min.css">
    <link rel="stylesheet"
        href="<?= base_url('assets/admin/') ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <?php $this->load->view('admin/partials/navbar') ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php $this->load->view('admin/partials/sidebar') ?>
        <!-- /.sidebar -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Data Pegawai</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Data Pegawai</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Tabel Pegawai</h3>
                                    <div class="card-tools">
                                        <ul class="nav nav-pills ml-auto">
                                            <li class="nav-item">
                                                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal"
                                                    data-target="#tambah_data" style="width: 120px;"><i
                                                        class="fa fa-plus-square" style="margin-right: 6px;"></i>Tambah
                                                    Data</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead style="text-align:center">
                                            <tr>
                                                <th style="width:5% ;">No</th>
                                                <th style="width:10% ;">Nama Pegawai</th>
                                                <th>NIP</th>
                                                <th>Jabatan</th>
                                                <th style="width:15%">Status</th>
                                                <th style="width: 10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1;
                                            foreach ($pegawai as $cust) : ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td><?= $cust->pegawai_nama ?></td>
                                                <td><?= $cust->pegawai_nip ?></td>
                                                <td><?= $cust->pegawai_jabatan ?></td>
                                                <td><?= $cust->pegawai_status ?></td>
                                                <td style="text-align: center;">
                                                    <button type="button" class="btn bg-gradient-primary"
                                                        data-toggle="modal"
                                                        data-target="#edit_data<?= $cust->pegawai_id ?>"
                                                        style="margin-top:5px;"><i class="fas fa-edit"></i>
                                                        Edit</button>
                                                </td>
                                            </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->
            </section>
            <!-- /.content -->




            <!-- /.modal -->
            <div class="modal fade" id="tambah_data">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Tambah Pegawai</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form class="form-horizontal" method="post" action="<?= site_url('Admin/tambahPegawai') ?>">
                            <div class="modal-body">
                                <!-- form start -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Nama Pegawai</label>
                                                <input type="text" class="form-control" placeholder="Nama Pegawai"
                                                    name="pegawaiNama" required>
                                            </div>
                                            <div class="form-group">
                                                <label>NIP Pegawai</label>
                                                <input type="text" class="form-control" placeholder="NIP Pegawai"
                                                    name="pegawaiNIP" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Jabatan Pegawai</label>
                                                <select class="form-control" style="width: 100%;" name="pegawaiJabatan">
                                                    <option value="Kepala Prodi">Kepala Prodi
                                                    </option>
                                                    <option value="Staff">Staff
                                                    </option>
                                                    <option value="Tata Usaha">Tata Usaha
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select class="form-control" style="width: 100%;" name="pegawaiStatus">
                                                    <option value="Tidak Aktif">Tidak Aktif
                                                    </option>
                                                    <option value="Aktif">Aktif
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <!-- /.modal -->




            <!-- /.modal -->
            <?php $no = 0;
            foreach ($pegawai as $cust) : $no++ ?>
            <div class="modal fade" id="edit_data<?= $cust->pegawai_id ?>">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Ubah Data Pegawai</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form class="form-horizontal" method="post" action="<?= site_url('Admin/ubahPegawai') ?>">
                            <div class="modal-body">
                                <!-- form start -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <input type="hidden" value="<?= $cust->pegawai_id; ?>" name="pegawaiID"
                                                class="form-control">
                                            <div class="form-group">
                                                <label>Nama Pegawai</label>
                                                <input type="text" class="form-control" placeholder="Nama Pegawai"
                                                    name="pegawaiNama" value="<?= $cust->pegawai_nama ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>NIP Pegawai</label>
                                                <input type="text" class="form-control" placeholder="NIP Pegawai"
                                                    name="pegawaiNIP" value="<?= $cust->pegawai_nip ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Jabatan Pegawai</label>
                                                <select class="form-control" style="width: 100%;" name="pegawaiJabatan"
                                                    value="<?= $cust->pegawai_jabatan ?>">
                                                    <option value="Kepala Prodi"
                                                        <?= ($cust->pegawai_jabatan == 'Kepala Prodi') ? 'selected' : '' ?>>
                                                        Kepala Prodi
                                                    </option>
                                                    <option value="Staff"
                                                        <?= ($cust->pegawai_jabatan == 'Staff') ? 'selected' : '' ?>>
                                                        Staff
                                                    </option>
                                                    <option value="Tata Usaha"
                                                        <?= ($cust->pegawai_jabatan == 'Tata Usaha') ? 'selected' : '' ?>>
                                                        Tata Usaha
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select class="form-control" style="width: 100%;" name="pegawaiStatus">
                                                    <option value="Tidak Aktif"
                                                        <?= ($cust->pegawai_status == 'Tidak Aktif') ? 'selected' : '' ?>>
                                                        Tidak Aktif</option>
                                                    <option value="Aktif"
                                                        <?= ($cust->pegawai_status == 'Aktif') ? 'selected' : '' ?>>
                                                        Aktif</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <?php endforeach ?>
            <!-- /.modal -->


        </div>
        <!-- /.content-wrapper -->
        <?php $this->load->view('admin/partials/footer') ?>
    </div>
    <!-- ./wrapper -->

    <script type="text/javascript">
    // 1 detik = 1000
    window.setTimeout("jam()", 1000);

    function jam() {
        var tanggal = new Date();
        setTimeout("jam()", 1000);
        document.getElementById("waktu").innerHTML = tanggal.getHours() + ":" + tanggal.getMinutes() + ":" + tanggal
            .getSeconds();
    }
    </script>

    <!-- jQuery -->
    <script src="<?= base_url('assets/admin/') ?>plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url('assets/admin/') ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-responsive/js/dataTables.responsive.min.js">
    </script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js">
    </script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/jszip/jszip.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/admin/') ?>dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="<?= base_url('assets/admin/') ?>dist/js/demo.js"></script>
    <!-- Select2 -->
    <script src="<?= base_url('assets/admin/') ?>plugins/select2/js/select2.full.min.js"></script>
    <!-- Page specific script -->
    <script>
    $(function() {
        $('.select2').select2({
            theme: 'bootstrap4'
        });
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
    </script>
</body>

</html>