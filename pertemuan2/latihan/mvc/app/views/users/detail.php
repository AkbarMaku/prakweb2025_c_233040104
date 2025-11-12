<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3>Detail User</h3>
                    </div>
                    <div class="card-body">
                        <?php if(isset($data['user']) && is_array($data['user'])): ?>
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">ID</th>
                                <td>: <?= $data['user']['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>: <?= htmlspecialchars($data['user']['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>: <?= htmlspecialchars($data['user']['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        </table>

                        <div class="mt-4">
                            <a href="<?= BASEURL; ?>/user" class="btn btn-secondary">Kembali</a>
                            <a href="<?= BASEURL; ?>/user/edit/<?= $data['user']['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="<?= BASEURL; ?>/user/delete/<?= $data['user']['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                        </div>
                        <?php else: ?>
                            <p class="text-danger">Data user tidak ditemukan</p>
                            <a href="<?= BASEURL; ?>/user" class="btn btn-secondary">Kembali</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>