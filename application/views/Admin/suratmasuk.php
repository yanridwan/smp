<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>XYZ | Surat Masuk</title>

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
                            <h1>Surat Masuk</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Surat Masuk</li>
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
                                    <h3 class="card-title">Tabel Surat Masuk</h3>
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
                                                <th style="width:10% ;">Surat No</th>
                                                <!-- <th>Brand</th> -->
                                                <th>Instansi</th>
                                                <th>Agenda</th>
                                                <th>Status</th>
                                                <th>Tanggal</th>
                                                <th>Diterima</th>
                                                <th style="width: 15%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1;
                                            foreach ($surat as $su) : ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td><?= $su->surat_masuk_no ?></td>
                                                <td><?= $su->surat_masuk_instansi ?></td>
                                                <td><?= $su->surat_masuk_agenda ?></td>
                                                <td><?= $su->surat_masuk_status ?></td>
                                                <td><?= $su->surat_masuk_tanggal_surat ?></td>
                                                <td><?= $su->surat_masuk_diterima ?></td>
                                                <td style="text-align: center;">
                                                    <button type="button" class="btn bg-gradient-warning"
                                                        data-toggle="modal"
                                                        data-target="#edit_data<?= $su->surat_masuk_id ?>"
                                                        style="margin-top:5px;"><i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn bg-gradient-primary"
                                                        data-toggle="modal"
                                                        data-target="#edit_data<?= $su->surat_masuk_id ?>"
                                                        style="margin-top:5px;"><i class="fas fa-info"></i>
                                                    </button>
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
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Tambah Data</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form class="form-horizontal" method="post" action="<?= site_url('Admin/tambahSurat') ?>"
                            enctype="multipart/form-data">
                            <div class="modal-body">
                                <!-- form start -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nomor Surat</label>
                                                <input type="text" class="form-control" placeholder="Nomor Surat"
                                                    name="suratNomor" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Instansi</label>
                                                <input type="text" class="form-control" placeholder="Instansi"
                                                    name="suratInstansi" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Perihal</label>
                                                <input type="text" class="form-control" placeholder="Perihal"
                                                    name="suratPerihal" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Tanggal Surat</label>
                                                <input type="date" class="form-control" placeholder="Tanggal Surat"
                                                    name="suratTanggal" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal Diterima</label>
                                                <input type="date" class="form-control" placeholder="Tanggal Diterima"
                                                    name="suratDiterima" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Klasifikasi</label>
                                                <input type="text" class="form-control" placeholder="Klasifikasi"
                                                    name="suratKlasifikasi" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <input type="text" class="form-control" placeholder="Status"
                                                    name="suratStatus" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Sifat</label>
                                                <input type="text" class="form-control" placeholder="Sifat"
                                                    name="suratSifat" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Agenda</label>
                                                <input type="text" class="form-control" placeholder="Agenda"
                                                    name="suratAgenda" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Lampiran</label>
                                                <input type="text" class="form-control" placeholder="Lampiran"
                                                    name="suratLampiran" required>
                                            </div>
                                            <div class="form-group">
                                                <label>File</label>
                                                <input type="file" class="form-control" placeholder="File"
                                                    name="suratFile" required>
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