<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

<?= $this->endSection() ?>
<?= $this->section('content') ?>
<!-- LOGIN -->
<section>
    <div class="login">
        <div class="container">
            <div class="row">

                <div class="inn forgot">

                    <div class=" text-center">
                        <div>
                            <div class="form-tit p-5">
                                <h4>Password Reset Sucessfully!</h4>
                                <h1>You password has been sucessfully updated and the password send to your mail.</h1>
                                <p class="text-dark pb-0 mb-0">Now you can login with your new password! <a href="<?= base_url('/login') ?>"> Login In</a></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>