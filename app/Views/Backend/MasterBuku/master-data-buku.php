<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Master Data Buku</li>
        </ol>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Master Data Buku
                        <a href="<?= base_url('admin/input-data-buku'); ?>">
                            <button type="button" class="btn btn-sm btn-primary pull-right">Input Data Buku</button>
                        </a>
                    </h3>
                    <hr />
                    <table data-toggle="table" data-show-refresh="true" data-show-toggle="true" data-show-columns="true"
                        data-search="true"
                        data-select-item-name="toolbar1" data-pagination="true" data-sort-name="name"
                        data-sort-order="desc">
                        <thead>
                            <tr>
                                <th data-sortable="true">No</th>
                                <th data-sortable="true">Cover Buku</th>
                                <th data-sortable="true">Judul Buku</th>
                                <th data-sortable="true">Pengarang</th>
                                <th data-sortable="true">Penerbit</th>
                                <th data-sortable="true">Tahun</th>
                                <th data-sortable="true">Jumlah Eksemplar</th>
                                <th data-sortable="true">Kategori Buku</th>
                                <th data-sortable="true">Keterangan</th>
                                <th data-sortable="true">Rak</th>
                                <th data-sortable="true" class="text-center">E-Book</th>
                                <th data-sortable="true">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 0;
                            foreach ($data_buku as $data) {
                            ?>
                                <tr>
                                    <td data-sortable="true"><?= $no = $no + 1; ?></td>
                                    <td data-sortable="true">
                                        <img src="<?= base_url('Assets/CoverBuku/' . $data['cover_buku']); ?>"
                                            alt="Cover Buku"
                                            style="width: 60px; height: 80px; object-fit: cover;">
                                    </td>
                                    <td data-sortable="true"><?= $data['judul_buku']; ?></td>
                                    <td data-sortable="true"><?= $data['pengarang']; ?></td>
                                    <td data-sortable="true"><?= $data['penerbit']; ?></td>
                                    <td data-sortable="true"><?= $data['tahun']; ?></td>
                                    <td data-sortable="true"><?= $data['jumlah_eksemplar']; ?></td>
                                    <td data-sortable="true"><?= $data['nama_kategori']; ?></td>
                                    <td data-sortable="true"><?= $data['keterangan']; ?></td>
                                    <td data-sortable="true"><?= $data['nama_rak']; ?></td>

                                    <td data-sortable="true" style="text-align: center;">
                                        <?php if (!empty($data['e_book'])) : ?>
                                            <iframe src="<?= base_url('Assets/E-Book/' . $data['e_book']); ?>"
                                                width="120px" height="150px"
                                                style="border: 1px solid #ccc; margin-bottom: 8px; border-radius: 4px;">
                                            </iframe>
                                            <br>
                                            <a href="<?= base_url('Assets/E-Book/' . $data['e_book']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                                            <a href="<?= base_url('Assets/E-Book/' . $data['e_book']); ?>" download class="btn btn-sm btn-success">Download</a>
                                        <?php else : ?>
                                            <span class="text-danger">Tidak ada E-Book</span>
                                        <?php endif; ?>
                                    </td>

                                    <td data-sortable="true">
                                        <a href="<?= base_url('admin/edit-data-buku/' . sha1($data['id_buku'])); ?>">
                                            <button type="button" class="btn btn-sm btn-success" style="margin-bottom: 5px;">Edit</button>
                                        </a>
                                        <a href="#" onclick="doDelete('<?= sha1($data['id_buku']); ?>')">
                                            <button type="button" class="btn btn-sm btn-danger">Hapus</button>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    function doDelete(idDelete) {
        swal({
                title: "Hapus Data Buku?",
                text: "Data ini akan terhapus secara permanen!",
                icon: "warning",
                buttons: true,
                dangerMode: false,
            })
            .then(ok => {
                if (ok) {
                    window.location.href = '<?= base_url(); ?>/admin/hapus-data-buku/' + idDelete;
                } else {
                    $(this).removeAttr('disabled')
                }
            })
    }
</script>