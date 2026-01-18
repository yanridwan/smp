        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <!-- <li class="nav-item d-none d-sm-inline-block">
                    <a href="index3.html" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link">Contact</a>
                </li> -->
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link">Level : <?php if ($this->session->userdata('level_id') == "1") {
                                                        echo "Super Admin";
                                                    } elseif ($this->session->userdata('level_id') == "2") {
                                                        echo "Marketing";
                                                    } elseif ($this->session->userdata('level_id') == "3") {
                                                        echo "Designer";
                                                    } elseif ($this->session->userdata('level_id') == "4") {
                                                        echo "PIC";
                                                    } elseif ($this->session->userdata('level_id') == "5") {
                                                        echo "Produksi";
                                                    } elseif ($this->session->userdata('level_id') == "6") {
                                                        echo "Finance";
                                                    } ?> |<span> <?= date('D, d M Y') ?></span> | <span
                            id="waktu"></span></a>
                    <!-- <div id="waktu">COBA</div> -->
                </li>
                <!-- <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li> -->
                <?php if($this->session->userdata() != 0){ ?>
                <li class="nav-item">
                    <a href="<?= site_url('login/logout') ?>"><button type="button" class="btn btn-danger"
                            style="width: 120px;"><i class="fas fa-sign-out-alt"
                                style="margin-right: 6px;"></i>LOGOUT</button></a>
                </li>
                <?php } ?>
            </ul>
        </nav>
        <!-- /.navbar -->