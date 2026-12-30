<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">No.</th>
                <th scope="col">Username</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1 + ($page * ($currentPage - 1));
            foreach ($users as $user) : ?>
                <tr>
                    <th scope="row"><?= $i++; ?></th>
                    <td><?= esc($user['username']); ?></td>
                    <td><?= esc($user['email']); ?></td>
                    <td>
                        <span class="badge badge-<?= ((string) $user['name'] === 'admin') ? 'success' : 'warning'; ?> px-3 py-2">
                            <?= esc($user['name']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/detail/' . (int) $user['userid']); ?>" class="btn btn-info">detail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($users)) : ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Tidak ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $pager->links('users', 'user_pagination') ?>
