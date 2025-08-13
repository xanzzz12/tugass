<div class="col-sm-12">
    <?php
        if ($this->session->flashdata('pesan')){
            echo '<div class="alert alert-success alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>';
            echo $this->session->flashdata('pesan');
            echo '</div>';    
        }
    ?>
    <table class="table table-responsive table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sekolah</th>
                <th>Alamat</th>
                <th>Status Sekolah</th>
                <th>Kepala Sekolah</th>
                <th>Keterangan</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($sekolah as $key => $value): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $value->nama_sekolah ?></td>
                <td><?= $value->alamat ?></td>
                <td><?= $value->status_sekolah ?></td>
                <td><?= $value->kepala_sekolah ?></td>
                <td><?= $value->ket ?></td>
                <td>
                    <a href="<?= base_url('sekolah/edit/'.$value->id_sekolah) ?>" class="btn btn-sm btn-warning"> Edit</a>
                    <a href="<?= base_url('sekolah/hapus/'.$value->id_sekolah) ?>" class ="btn btn-sm btn-danger" onClick="return confirm('Apakah Data Ingin Dihapus?')"> Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>