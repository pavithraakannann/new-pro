<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

<?= $this->endSection() ?>
<?= $this->section('content') ?>
<!-- LOGIN -->
<section>
    <div class="login">
        <div class="container">
            <div class="row">

                <div class="inn forget">

                    <div>
                        <div class="">
                            <div class="form-tit text-center">
                                <h1>Forgot Password?</h1>

                                <p>Remember Your Password! <a href="<?= base_url('frontend/auth/login') ?>"> Login Here</a></p>
                            </div>
                            <div class="form-login">
                                <form action="<?= base_url('forms/public/forgot') ?>" method="POST">
                                    <div class="form-group">
                                        <label class="lb">Enter Your Email:</label>
                                        <input type="email" class="form-control" name="email" placeholder="Enter your email here" value="<?= old('email') ?>" required>
                                    </div>
                                    <button type="submit" class="button btn btn-primary">Submit</button>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>