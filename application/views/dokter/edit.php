<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Dokter</h3>
                <div class="card-tools">
                    <a href="<?= base_url('dokter') ?>" class="btn btn-tool">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?= form_open_multipart(); ?>
                <input type="hidden" name="updated_at" value="<?= date('Y-m-d H:i:s'); ?>">
                
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">NIP</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" value="<?= htmlspecialchars($dokter->nip); ?>" readonly>
                    </div>
                </div>
                
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Nama Dokter</label>
                    <div class="col-sm-10">
                        <input type="text" name="namaDokter" class="form-control" value="<?= set_value('namaDokter', htmlspecialchars($dokter->namaDokter)); ?>" required>
                        <?= form_error('namaDokter'); ?>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Spesialis</label>
                    <div class="col-sm-10">
                        <select name="id_spesialis" class="form-control" required>
                            <option value="">Pilih Spesialis</option>
                            <?php foreach($spesialis as $s): ?>
                                <option value="<?= $s->id_spesialis; ?>" <?= (set_value('id_spesialis', $dokter->id_spesialis) == $s->id_spesialis) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($s->nama_spesialis); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= form_error('id_spesialis'); ?>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-10">
                        <input type="email" name="email" class="form-control" value="<?= set_value('email', htmlspecialchars($dokter->email)); ?>" required>
                        <?= form_error('email'); ?>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">No. Telepon</label>
                    <div class="col-sm-10">
                        <input type="text" name="noTelp" class="form-control" value="<?= set_value('noTelp', htmlspecialchars($dokter->noTelp)); ?>" required>
                        <?= form_error('noTelp'); ?>
                    </div>
                </div>
                
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Alamat</label>
                    <div class="col-sm-10">
                        <textarea name="alamat" class="form-control" rows="3" required><?= set_value('alamat', htmlspecialchars($dokter->alamat)); ?></textarea>
                        <?= form_error('alamat'); ?>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Biaya Dokter</label>
                    <div class="col-sm-10">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input type="text" name="biayaDokter" class="form-control" value="<?= set_value('biayaDokter', htmlspecialchars($dokter->biayaDokter)); ?>" required>
                        </div>
                        <?= form_error('biayaDokter'); ?>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Foto Dokter</label>
                    <div class="col-sm-10">
                        <?php if ($dokter->fotoDokter): ?>
                            <img src="<?= base_url($dokter->fotoDokter); ?>" alt="Foto Dokter" class="img-thumbnail mb-2" style="max-width: 150px;">
                        <?php endif; ?>
                        <label class="file-upload btn btn-outline-secondary d-block">
                            Ubah Berkas... <input type="file" name="file_path">
                        </label>
                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-sm-10 offset-sm-2">
                        <button type="submit" class="btn btn-info bg-gradient-info">Simpan Perubahan</button>
                        <a href="<?= base_url('dokter') ?>" class="btn btn-default bg-gradient-light">Batal</a>
                    </div>
                </div>
                
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
