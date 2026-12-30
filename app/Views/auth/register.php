<?php $this->setData(['title' => 'Daftar — Diagnosis Kelinci']); ?>
<?= $this->extend('auth/templates/index'); ?>

<?= $this->section('content'); ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                        <div class="col-lg-7">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4"><?= lang('Auth.register') ?></h1>
                                </div>

                                <?= view('Myth\Auth\Views\_message_block') ?>

                                <form action="<?= route_to('register') ?>" method="post" class="user">
                                    <?= csrf_field() ?>

                                    <div class="form-group">
                                        <label for="register-email"><?= lang('Auth.email') ?></label>
                                        <input type="email" id="register-email" class="form-control form-control-user <?php if (session('errors.email')) : ?>is-invalid<?php endif ?>" name="email" placeholder="<?= lang('Auth.email') ?>" value="<?= old('email') ?>" autocomplete="email" aria-describedby="emailHelp" required>
                                        <small id="emailHelp" class="form-text text-muted"><?= lang('Auth.weNeverShare') ?></small>
                                    </div>


                                    <div class="form-group">
                                        <label for="register-username"><?= lang('Auth.username') ?></label>
                                        <input type="text" id="register-username" class="form-control form-control-user <?php if (session('errors.username')) : ?>is-invalid<?php endif ?>" name="username" placeholder="<?= lang('Auth.username') ?>" value="<?= old('username') ?>" autocomplete="username" required>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <label for="register-password"><?= lang('Auth.password') ?></label>
                                            <input type="password" id="register-password" class="form-control form-control-user <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>" name="password" placeholder="<?= lang('Auth.password') ?>" autocomplete="new-password" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="register-pass-confirm"><?= lang('Auth.repeatPassword') ?></label>
                                            <input type="password" id="register-pass-confirm" class="form-control form-control-user <?php if (session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>" name="pass_confirm" placeholder="<?= lang('Auth.repeatPassword') ?>" autocomplete="new-password" required>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-user btn-block"><?= lang('Auth.register') ?></button>

                                </form>
                                <hr>
                                <div class="text-center">
                                    <?php if ($config->activeResetter) : ?>
                                        <a class="small" href="<?= route_to('forgot') ?>"><?= lang('Auth.forgotYourPassword') ?></a>
                                    <?php endif; ?>
                                </div>
                                <div class="text-center">
                                    <p><a class="small" href="<?= route_to('login') ?>"> <?= lang('Auth.alreadyRegistered') ?> <?= lang('Auth.signIn') ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>