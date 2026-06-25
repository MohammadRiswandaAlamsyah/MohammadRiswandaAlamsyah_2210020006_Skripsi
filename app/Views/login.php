<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    SITAKDIS
                </h4>
            </div>

            <div class="card-body">

                <?php if(session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('/login/auth') ?>" method="post">

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               required>
                    </div>

                    <br>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <br>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa fa-sign-in"></i> Login
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>