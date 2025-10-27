<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    
    <!-- HEADER -->
    <header class="bg-primary text-white py-3 shadow">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0"><i class="bi bi-mortarboard-fill"></i> Sistem Informasi Mahasiswa</h1>
                <nav>
                    <a href="#" class="text-white text-decoration-none me-3">Home</a>
                    <a href="#" class="text-white text-decoration-none me-3">Mahasiswa</a>
                    <a href="#" class="text-white text-decoration-none">Logout</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- BODY/CONTENT -->
    <main class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Mahasiswa</h5>
                        <button class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Mahasiswa
                        </button>
                    </div>
                    <div class="card-body">
                        
                        <?php
                        // Data mahasiswa (contoh data statis)
                        $mahasiswa = array(
                            array(
                                'nim' => '2021001',
                                'nama' => 'Damar Arif Ghifari',
                                'jurusan' => 'Teknik Informatika',
                                'semester' => 6,
                                'ipk' => 3.75
                            ),
                            array(
                                'nim' => '2021002',
                                'nama' => 'Siti Nurhaliza',
                                'jurusan' => 'Sistem Informasi',
                                'semester' => 6,
                                'ipk' => 3.85
                            ),
                            array(
                                'nim' => '2021003',
                                'nama' => 'Ahmad Fauzi',
                                'jurusan' => 'Teknik Informatika',
                                'semester' => 5,
                                'ipk' => 3.50
                            ),
                            array(
                                'nim' => '2021004',
                                'nama' => 'Dewi Lestari',
                                'jurusan' => 'Manajemen Informatika',
                                'semester' => 4,
                                'ipk' => 3.90
                            ),
                            array(
                                'nim' => '2021005',
                                'nama' => 'Rudi Hermawan',
                                'jurusan' => 'Sistem Informasi',
                                'semester' => 6,
                                'ipk' => 3.65
                            )
                        );
                        ?>

                        <!-- Tabel Data Mahasiswa -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>No</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>Semester</th>
                                        <th>IPK</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    foreach($mahasiswa as $mhs): 
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $mhs['nim']; ?></td>
                                        <td><?php echo $mhs['nama']; ?></td>
                                        <td><?php echo $mhs['jurusan']; ?></td>
                                        <td><?php echo $mhs['semester']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $mhs['ipk'] >= 3.5 ? 'success' : 'warning'; ?>">
                                                <?php echo $mhs['ipk']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-info btn-sm" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Info Total Mahasiswa -->
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle"></i> 
                            Total Mahasiswa: <strong><?php echo count($mahasiswa); ?></strong> orang
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Sistem Informasi Mahasiswa</h5>
                    <p class="mb-0">Universitas Example</p>
                    <p>Jl. Pendidikan No. 123, Bandar Lampung</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">Email: info@university.ac.id</p>
                    <p class="mb-0">Telp: (0721) 123456</p>
                    <p class="mt-3 mb-0">&copy; <?php echo date('Y'); ?> - All Rights Reserved</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>