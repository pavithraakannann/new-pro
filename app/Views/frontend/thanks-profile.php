<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="login">
        <div class="container">
            <div class="row">
                <div class="inn forgot">
                    <div class=" text-center">
                        <div>
                            <div class="form-tit pt-5">
                                <h4>Thank you for creating your profile. Your information has been submitted successfully, and it is now under review.</h4>
                                <h1>Please be patient as our admin team reviews your profile. Once approved, you will receive an update confirming your profile status.</h1>
                                <p class="text-dark">Please view your profile <a href="<?= base_url('profile/my-profile') ?>"> My profile</a></p>
                                <p class="text-dark">We appreciate your understanding and look forward to connecting with you soon!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>