<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3>Edit User</h3>
                    </div>
                    <div class="card-body">
                        <?php if(isset($data['user']) && is_array($data['user'])): ?>
                        <form action="<?= BASEURL; ?>/user/update" method="POST">
                            <input type="hidden" name="id" value="<?= $data['user']['id']; ?>">
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($data['user']['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($data['user']['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="<?= BASEURL; ?>/user" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-warning">Update</button>
                            </div>
                        </form>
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