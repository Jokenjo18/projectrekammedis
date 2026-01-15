<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIK</th>
            <!-- Kolom lainnya -->
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pasien as $p): ?>
        <tr>
            <td><?= $p->nama ?></td>
            <td><?= !empty($p->NIK) ? $p->NIK : '-' ?></td>
            <!-- Data lainnya -->
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
