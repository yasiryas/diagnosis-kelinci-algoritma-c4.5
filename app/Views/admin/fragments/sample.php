<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">No.</th>
                <th scope="col">Gejala</th>
                <th scope="col">Penyakit</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1 + ($page * ($currentPage - 1));
            foreach ($sample as $s) : ?>
                <tr>
                    <th scope="row"><?= $i++; ?></th>
                    <td><?= esc($s['kategori']) ?> <?= esc($s['gejala']) ?></td>
                    <td><?= esc($s['penyakit']) ?></td>
                    <td>
                        <a href="#" class="btn btn-info btn-sm btn-edit-sample" data-id_sample="<?= esc((string) $s['id_sample'], 'attr'); ?>" data-id_gejala="<?= esc((string) $s['id_gejala'], 'attr'); ?>" data-id_penyakit="<?= esc((string) $s['id_penyakit'], 'attr'); ?>">
                            Ubah
                        </a>
                        <a href="#" class="btn btn-danger btn-sm btn-delete-sample" data-sample="<?= esc((string) $s['id_sample'], 'attr'); ?>" data-penyakit="<?= esc($s['penyakit'], 'attr'); ?>" data-gejala="<?= esc($s['gejala'], 'attr'); ?>" data-kategori="<?= esc($s['kategori'], 'attr'); ?>">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($sample)) : ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Tidak ada data sample.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $pager->links('sample', 'user_pagination') ?>
