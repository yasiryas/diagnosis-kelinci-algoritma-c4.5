<?= $this->extend('templates/index'); ?>


<?= $this->section('page-content'); ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">User Detail</h1>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img class="img-fluid img-thumbnail rounded-circle" src="<?= base_url('/img/profile/' . esc($user->user_image ?? 'default.svg', 'attr')); ?>" alt="<?= esc($user->username ?? '', 'attr'); ?>">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <h4>
                                        <?= esc($user->username ?? ''); ?>
                                    </h4>
                                </li>
                                <?php if (! empty($user->fullname)) : ?>
                                    <li class="list-group-item"><?= esc($user->fullname); ?></li>
                                <?php endif; ?>
                                <li class="list-group-item"><?= esc($user->email ?? ''); ?></li>
                                <li class="list-group-item">
                                    <span class="badge badge-<?= ((string) ($user->name ?? '') === 'admin') ? 'success' : 'warning'; ?>">
                                        <?= esc($user->name ?? ''); ?>
                                    </span>
                                </li>
                                <li class="list-group-item">
                                    <small>
                                        <input class="btn btn-link btn-sm" type="button" value="&laquo; back to user list" onclick="history.back()">
                                    </small>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>