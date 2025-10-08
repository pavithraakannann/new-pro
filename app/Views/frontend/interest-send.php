<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>

input::placeholder {
  color:#ffff !important; /* Replace with your desired color */
  opacity: 1;     /* Optional: ensures color is not faded in some browsers */
}
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="login">
        <div class="container">
            <div class="row">
                <div class="inn Interest py-3">
                    <div>
                        <div class="form-tit text-center">
                            <h1>Interest Sent Successfully!</h1>
                            <h4>Your interest has been sent </h4>
                        </div>
                        <div class="text-center">
                            <h5 class="text-dark">What's Next?</h5>
                            <p class="text-dark">1.If they accept your interest, you'll be notified and can start a conversation.
                                <br>2.You can track the status of your interest in the "My Interests" section.
                            </p>
                        </div>
                        <div class="text-center">
                            <h5 class="text-dark"> Keep exploring profiles and find your perfect match!</h5>
                            <a href="<?= base_url('/interest') ?>" class="button btn btn-primary ">View My Interest</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>