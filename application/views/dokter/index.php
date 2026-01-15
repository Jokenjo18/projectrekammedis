<!-- File: application/views/dokter/index.php -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>NIP</th>
            <th>Nama Dokter</th>
            <th>Spesialis</th>
            <!-- Kolom lainnya -->
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dokter as $d): ?>
        <tr>
            <td><?= $d->nip ?></td>
            <td><?= $d->namaDokter ?></td>
            <td><?= $d->nama_spesialis ?></td>
            <!-- Data lainnya -->
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
