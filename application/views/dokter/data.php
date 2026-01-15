<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Dokter</h3>
        <div class="card-tools">
            <a href="<?= base_url('dokter/add'); ?>" class="btn btn-info bg-gradient-info">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped table-sm datatable">
            <thead>
                <tr>
                    <th style="width: 10px">No</th>
                    <th>Nama Dokter</th>
                    <th>Spesialis</th>
                    <th>No Telp</th>
                    <th>Alamat</th>
                    <th>Biaya Dokter</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (!empty($dokter)) : ?>
                    <?php foreach ($dokter as $row) : ?>
                        <tr>
                            <td><?= $no++ ?>.</td>
                            <td><?= htmlspecialchars($row->namaDokter) ?></td>
                            <td><?= htmlspecialchars($row->nama_spesialis) ?></td> <!-- Menampilkan nama spesialis -->
                            <td><?= htmlspecialchars($row->noTelp) ?></td>
                            <td><?= htmlspecialchars($row->alamat) ?></td>
                            <td>Rp. <?= number_format($row->biayaDokter, 0, ',', '.') ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= base_url('dokter/edit/') . htmlspecialchars($row->nip); ?>" class="btn btn-default btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('dokter/delete/') . htmlspecialchars($row->nip); ?>" class="btn btn-default btn-sm" onclick="return confirm('Yakin ingin hapus?');">
                                        <i class="fas fa-trash-alt text-danger"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="text-center">Data Kosong</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
