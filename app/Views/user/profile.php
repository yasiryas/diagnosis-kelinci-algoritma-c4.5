<?= $this->extend('templates/index'); ?>


<?= $this->section('page-content'); ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>
    <div class="row">
        <div class="col-lg-8">
            <div class="mb-3" style="max-width: 540px;">
                <?php if (session()->getFlashdata('pesan')) : ?>
                    <div class="alert alert-success" role="alert">
                        <?= session()->getFlashdata('pesan'); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row no-gutters">
                    <div class="col-md-4">
                        <img class="img-fluid img-thumbnail rounded-circle" src="<?= base_url('/img/profile/' . esc((string) user()->user_image, 'attr')); ?>" alt="<?= esc((string) user()->username, 'attr'); ?>">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <h4>
                                        <?= esc((string) user()->username); ?>
                                    </h4>
                                </li>
                                <?php if (user()->fullname) : ?>
                                    <li class="list-group-item"><?= esc((string) user()->fullname); ?></li>
                                <?php endif; ?>
                                <li class="list-group-item"><?= esc((string) user()->email); ?></li>
                                <li class="list-group-item">
                                    <span class="badge badge-<?= ((string) ($user->name ?? '') === 'admin') ? 'success' : 'warning'; ?>">
                                        <?= esc((string) ($user->name ?? '')); ?>
                                    </span>
                                </li>
                                <li class="list-group-item">
                                    <small>
                                        <a class="btn btn-info btn-sm" href="<?= base_url('user/edit'); ?>">
                                            Edit Profil
                                        </a>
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