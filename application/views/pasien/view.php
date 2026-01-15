<div class="container">
    <h2>Detail Pasien</h2>
    <table class="table">
        <tr>
            <th>Nama</th>
            <td><?= $pasien->nama ?></td>
        </tr>
        <tr>
            <th>NIK</th>
            <td><?= !empty($pasien->NIK) ? $pasien->NIK : 'NIK tidak tersedia' ?></td>
        </tr>
        <!-- Data lainnya -->
    </table>
</div>
