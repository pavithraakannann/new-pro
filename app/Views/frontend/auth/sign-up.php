 <?= $this->extend('layout/frontend/main') ?>
 <?= $this->section('header') ?>
 <style>
    label{
        color: #000;
    }
     .input-group-text {
         padding: 0.595rem 9.52px 0.75rem !important;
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

     input::placeholder {
         color: #ffffffa3 !important;
         /* Replace with your desired color */
         opacity: 1;
         /* Optional: ensures color is not faded in some browsers */
     }
 </style>

 <?= $this->endSection() ?>
 <?= $this->section('content') ?>


 <section>
     <div class="str">
         <div class="ban-inn ab-ban pg-cont">
             <div class="banner-image">
                 <img src="<?= base_url('frontend/assets/images/ban-bg.jpg') ?>" alt="Contact Banner" class="w-100">
             </div>
             <div class="overlay"></div>
             <div class="container">
                 <div class="row">
                     <div class="hom-ban">
                         <div class="ban-tit">
                             <h1>Register</h1>
                             <p>Most Trusted and premium Matrimony Service in the World.</p>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>

 <section>
     <div class="login pt-0">
         <div class="container">
             <div class="row">
                 <div class="inn">
                     <div class="lhs">
                         <div class="tit">
                             <h2 class="text-dark">Create your profile and <b>take the first step</b> toward love.</h2>
                         </div>
                         <div class="im">
                             <img src="images/login-couple.png" alt="">
                         </div>
                         <div class="log-bg">&nbsp;</div>
                     </div>
                     <div class="rhs">
                         <div>
                             <div class="form-tit">
                                 <h4>Start for free</h4>
                             </div>
                             <div class="form-login">
                                 <?php if (session()->getFlashdata('warn')): ?>
                                     <div class="alert alert-danger">
                                         <?= session()->getFlashdata('warn'); ?>
                                     </div>
                                 <?php endif; ?>

                                 <form action="<?= base_url('forms/public/register') ?>" method="post">
                                     <?= csrf_field() ?>

                                     <div class="form-group">
                                         <label>Full Name <span class="text-danger">*</span></label>
                                         <input type="text" class="form-control" name="fname" value="<?= old('fname') ?>" placeholder="Enter your name"
                                             required>
                                         <small
                                             class="text-danger"><?= session('validation') ? session('validation')->getError('fname') : '' ?></small>
                                     </div>

                                     <div class="form-group">
                                         <label>Email <span class="text-danger">*</span></label>
                                         <input type="email" class="form-control" name="email"
                                             value="<?= old('email') ?>" placeholder="Enter your email ID" required>
                                         <small
                                             class="text-danger"><?= session('validation') ? session('validation')->getError('email') : '' ?></small>
                                     </div>

                                     <div class="form-group">
                                         <label>Phone <span class="text-danger">*</span></label>
                                         <input type="text" class="form-control" name="telephone"
                                             value="<?= old('telephone') ?>" placeholder="Enter your phone number" required>
                                         <small
                                             class="text-danger"><?= session('validation') ? session('validation')->getError('telephone') : '' ?></small>
                                     </div>

                                     <div class="form-group position-relative">
                                         <label>Password <span class="text-danger">*</span></label>
                                         <div class="input-group">
                                             <input type="password" class="form-control" id="password" name="password" placeholder="Enter your new password" required>
                                             <div class="input-group-append">
                                                 <span class="input-group-text" onclick="togglePassword('password', 'eyeIcon1')" style="cursor: pointer;">
                                                     <i id="eyeIcon1" class="fa fa-eye"></i>
                                                 </span>
                                             </div>
                                         </div>
                                         <small class="text-danger"><?= session('validation') ? session('validation')->getError('password') : '' ?></small>
                                     </div>

                                     <div class="form-group position-relative">
                                         <label>Confirm Password <span class="text-danger">*</span></label>
                                         <div class="input-group">
                                             <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Re-enter your password" required>
                                             <div class="input-group-append">
                                                 <span class="input-group-text" onclick="togglePassword('confirmpassword', 'eyeIcon2')" style="cursor: pointer;">
                                                     <i id="eyeIcon2" class="fa fa-eye"></i>
                                                 </span>
                                             </div>
                                         </div>
                                         <small class="text-danger"><?= session('validation') ? session('validation')->getError('confirmpassword') : '' ?></small>
                                     </div>

                                     <div class="form-group form-check">
                                         <input type="checkbox" class="form-check-input" name="agree" <?= old('agree') ? 'checked' : '' ?> required>
                                         <label class="form-check-label">
                                             I agree to the <a href="<?= base_url('/terms-and-condition') ?>" target="_blank" class="text-danger">Terms & conditions</a> and <a href="<?= base_url('/privacy-policy') ?>" target="_blank" class="text-danger">Privacy
                                                 Policy</a>.
                                         </label>
                                         <small
                                             class="text-danger"><?= session('validation') ? session('validation')->getError('agree') : '' ?></small>
                                     </div>

                                     <button type="submit" class="btn btn-primary">Register</button>
                                 </form>
                             </div>

                            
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