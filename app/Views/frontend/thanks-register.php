<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

<?= $this->endSection() ?>
<?= $this->section('content') ?>
<!-- LOGIN -->
<section>
    <div class="login ">
        <div class="container">
            <div class="row">
                <div class="inn forgot">
                    <div class=" text-center">
                        <div>
                            <div class="form-tit py-5">
                                <h4>Your registeration successfully</h4>
                                <h1>Thank you for your registeration in skymatrimony.</h1>
                                <p class="text-dark">Now you can login with your password! <a href="<?= base_url('/login') ?>"> Login In</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>