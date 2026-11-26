<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>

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
            max-width: 650px;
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
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .back {
            background: #64748b;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Mahasiswa</h2>
    <p class="description">
        Silakan isi formulir berikut untuk menambahkan data mahasiswa.
    </p>

    <?php if (isset($validation)): ?>
        <div class="alert">
            <strong>Periksa kembali input kamu:</strong>
            <?= $validation->listErrors(); ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('mahasiswa/simpan'); ?>" method="post">

        <?= csrf_field(); ?>

        <div class="form-group">
            <label for="nim">NIM</label>

            <input
                type="text"
                id="nim"
                name="nim"
                maxlength="20"
                value="<?= esc($input['nim'] ?? ''); ?>"
                placeholder="Masukkan NIM"
            >

            <?php if (isset($validation) && $validation->hasError('nim')): ?>
                <div class="error">
                    <?= esc($validation->getError('nim')); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="nama">Nama</label>

            <input
                type="text"
                id="nama"
                name="nama"
                maxlength="100"
                value="<?= esc($input['nama'] ?? ''); ?>"
                placeholder="Masukkan nama mahasiswa"
            >

            <?php if (isset($validation) && $validation->hasError('nama')): ?>
                <div class="error">
                    <?= esc($validation->getError('nama')); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="prodi">Program Studi</label>

            <input
                type="text"
                id="prodi"
                name="prodi"
                maxlength="100"
                value="<?= esc($input['prodi'] ?? ''); ?>"
                placeholder="Masukkan program studi"
            >

            <?php if (isset($validation) && $validation->hasError('prodi')): ?>
                <div class="error">
                    <?= esc($validation->getError('prodi')); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="ipk">IPK</label>

            <input
                type="number"
                id="ipk"
                name="ipk"
                step="0.01"
                min="0"
                max="4"
                value="<?= esc($input['ipk'] ?? ''); ?>"
                placeholder="Contoh: 3.75"
            >

            <?php if (isset($validation) && $validation->hasError('ipk')): ?>
                <div class="error">
                    <?= esc($validation->getError('ipk')); ?>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="button">
            Simpan Data
        </button>

        <a href="<?= site_url('mahasiswa'); ?>" class="button back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>