<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>
    .input-group-text {
   padding: 0.595rem
9.52px
 0.75rem !important;
background-color: #ffffffa1 !important;
    border: var(--bs-border-width) solid var(--bs-border-color);
     border-radius: 0px 5px 5px 0px !important; 
}
/* Hide browser's native password reveal icon (Chrome, Edge, etc.) */
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
    display: none;
}

input[type="password"]::-webkit-credentials-auto-fill-button,
input[type="password"]::-webkit-contacts-auto-fill-button {
    display: none !important;
}

</style>

<?= $this->endSection() ?>
<?= $this->section('content') ?>
<!-- LOGIN -->
<section>
    <div class="login">
        <div class="container">
            <div class="row">
                <div class="inn forget ">
                    <div class="p-md-5 p-3">
                        <div class="form-tit text-center">
                            <h1>Set Your New Password!</h1>
                            <p class="text-dark">Remember Your Password! <a href="<?= base_url('/login') ?>" class="text-danger"> Login Here</a>
                            </p>
                        </div>
                        <div class="form-login">
                            <form action="<?= base_url('forms/public/reset') ?>" method="POST">
                                <?= csrf_field(); ?>
                                <div class="form-group">
                                    <label class="lb text-dark">Enter Your Email <span class="text-danger">*</span></label>
                                    <input type="email"
                                        class="form-control <?= session('email_error') ? 'is-invalid' : '' ?>"
                                        name="email" placeholder="Enter your email here" value="<?= old('email') ?>"
                                        required>

                                    <?php if (session('email_error')): ?>
                                        <div class="invalid-feedback"><?= session('email_error') ?></div>
                                    <?php endif; ?>
                                </div>
                                <!-- New Password Field -->
<div class="form-group position-relative">
    <label for="new_password" class="text-dark">New Password <span class="text-danger">*</span></label>
    <div class="input-group">
        <input type="password" name="new_password" id="new_password" class="form-control " placeholder="Enter your new password" required>
        <div class="input-group-append">
            <span class="input-group-text" onclick="togglePassword('new_password', 'eye1')" style="cursor: pointer;">
                <i id="eye1" class="fa fa-eye"></i>
            </span>
        </div>
    </div>
</div>

<!-- Confirm Password Field -->
<div class="form-group position-relative">
    <label class="text-dark">Confirm Password <span class="text-danger">*</span></label>
    <div class="input-group">
        <input type="password"
            id="confirmpassword"
            class="form-control <?= session('password_error') ? 'is-invalid' : '' ?>"
            name="confirmpassword" placeholder="Re-enter your password" required>
        <div class="input-group-append">
            <span class="input-group-text" onclick="togglePassword('confirmpassword', 'eye2')" style="cursor: pointer;">
                <i id="eye2" class="fa fa-eye"></i>
            </span>
        </div>
    </div>

    <?php if (session('password_error')): ?>
        <div class="invalid-feedback"><?= session('password_error') ?></div>
    <?php endif; ?>
</div>


                                <!--<div class="form-group">-->
                                <!--    <label for="new_password">New Password <span class="text-danger">*</span></label>-->
                                <!--    <input type="password" name="new_password" class="form-control" placeholder="Enter your new password" required>-->
                                <!--</div>-->

                                <!--<div class="form-group">-->
                                <!--    <label>Confirm Password <span class="text-danger">*</span></label>-->
                                <!--    <input type="password"-->
                                <!--        class="form-control <?= session('password_error') ? 'is-invalid' : '' ?>"-->
                                <!--        name="confirmpassword" placeholder="Re-enter your password" required>-->

                                <!--    <?php if (session('password_error')): ?>-->
                                <!--        <div class="invalid-feedback"><?= session('password_error') ?></div>-->
                                <!--    <?php endif; ?>-->
                                <!--</div>-->

                                <button type="submit" class="button btn btn-primary">Reset Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>


<?= $this->endSection() ?>