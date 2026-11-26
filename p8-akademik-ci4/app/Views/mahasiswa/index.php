<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #263238;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.07);
        }

        h2 {
            margin-top: 0;
        }

        .description {
            color: #64748b;
            margin-bottom: 24px;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .button:hover {
            opacity: 0.88;
        }

        .edit {
            background: #e5a000;
        }

        .delete {
            background: #dc3545;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin: 18px 0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .table-wrapper {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            border-bottom: 1px solid #e5e7eb;
            padding: 13px 12px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        tr:hover {
            background: #f8fafc;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Mahasiswa</h2>
    <p class="description">
        Modul pengelolaan data mahasiswa menggunakan CodeIgniter 4.
    </p>

    <a href="<?= site_url('mahasiswa/tambah'); ?>" class="button">
        + Tambah Mahasiswa
    </a>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success">
            <?= esc(session()->getFlashdata('success')); ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>IPK</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($mahasiswa)): ?>

                    <?php foreach ($mahasiswa as $mhs): ?>
                        <tr>
                            <td><?= esc($mhs['id']); ?></td>
                            <td><?= esc($mhs['nim']); ?></td>
                            <td><?= esc($mhs['nama']); ?></td>
                            <td><?= esc($mhs['prodi']); ?></td>
                            <td><?= esc($mhs['ipk']); ?></td>

                            <td>
                                <div class="actions">
                                    <a
                                        href="<?= site_url('mahasiswa/edit/' . $mhs['id']); ?>"
                                        class="button edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="<?= site_url('mahasiswa/hapus/' . $mhs['id']); ?>"
                                        method="post"
                                        onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?');"
                                    >
                                        <?= csrf_field(); ?>

                                        <button type="submit" class="button delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>