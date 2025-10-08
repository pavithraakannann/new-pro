<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<!-- <section>
    <div class="str">
        <div class="ban-inn ab-ban pg-cont">
            <div class="container">
                <div class="row">
                    <div class="hom-ban">
                        <div class="ban-tit text-center">
                            <span>We are here to assist you.</span>
                            <h1>Contact us</h1>
                            <p>Most Trusted and premium Matrimony Service in the World.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="ab-sec2 pg-cont ">
        <div class="container">
            <div class="row">
                <ul>
                    <li>
                        <div class="we-here">
                            <p>For any queries or support, please contact:</p>
                            <span class="mt-5"><i class="fa fa-phone" aria-hidden="true"></i> <a href="tel:+91 88258 17917"><strong>+91 88258 17917</strong></a></span>
                             <span class="mt-1"><i class="fa fa-envelope-o" aria-hidden="true"></i> <a href="mailto:offmadhavan@gmail.com" style="color: rgba(var(--bs-link-color-rgb), var(--bs-link-opacity, 1));text-decoration: underline;"><strong>support@sky<br>matrimony.com</strong></a></span>  
                        </div>
                    </li>
                    <li>
                        <div class="we-cont">
                           
                            <h4 class="text-white">Join US Today</h4>
                            
                           <p class="mb-0 mt-4"> By becoming a Member of sky Matrimony Service, you agree to receive certain specific emails from sky Matrimony</p>
                    
                        </div>
                    </li>
                    <li>
                        <div class="we-cont">
                            
                            <h4 class="text-white">WhatsApp Support</h4>
                             <p class="text-center mb-0 mt-4" >By registering on <strong>sky Matrimony</strong>, you confirm that you have read, understood, and agreed to the above specific terms and conditions.
                           </p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section> -->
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
                            <h1>Contact Us</h1>
                            <p>Connect with our experienced matchmakers and learn more about our personalized matchmaking services</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section>
    <div class="login pg-cont py-5">
        <div class="container pb-md-5">
            <div class="row pb-md-5 gy-3">
                <div class="col-md-6">
                    <div class="ban-wedd">
                        <h2 class="text-dark">Have questions? Let’s talk about your match.</h2>
                        <div class="wedd-deco">
                            <div class="pho-frame pho-frame2">
                                <img src="<?= base_url('frontend/assets/images/couples/1.jpg') ?>" alt="">
                            </div>
                            <div class="pho-frame pho-frame1">
                                <img src="<?= base_url('frontend/assets/images/couples/2.jpg') ?>" alt="">
                            </div>
                        </div>
                        <div class="wedd-frame">
                            <img src="<?= base_url('frontend/assets/images/couples/15.jpg') ?>" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-white p-4 rounded shadow-sm">
                        <div class="form-login">
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="col-md-12 mb-3">
                                    <div class="alert alert-success p-2" role="alert">
                                        <?= session()->getFlashdata('success') ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <form class="cform fvali needs-validation" method="POST" novalidate
                                action="<?= base_url('forms/public/contact-us') ?>">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label class="lb text-dark" for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" class="form-control" name="name"
                                        value="<?= old('name') ?>" placeholder="Enter Your Name" required />
                                    <?php if (session('errors.name')): ?>
                                        <div class="text-danger"><?= session('errors.name') ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label class="lb text-dark" for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        value="<?= old('email') ?>" placeholder="Enter Your Email Address"
                                        required />
                                    <?php if (session('errors.email')): ?>
                                        <div class="text-danger"><?= session('errors.email') ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label class="lb text-dark" for="telephone">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" id="telephone" name="telephone" class="form-control"
                                        value="<?= old('telephone') ?>" placeholder="Your Phone Number" required />
                                    <?php if (session('errors.telephone')): ?>
                                        <div class="text-danger"><?= session('errors.telephone') ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label class="lb text-dark" for="message">Message <span class="text-danger">*</span></label>
                                    <textarea rows="3" id="message" name="message" class="form-control"
                                        placeholder="Additional Comments" required><?= old('message') ?></textarea>
                                    <?php if (session('errors.message')): ?>
                                        <div class="text-danger"><?= session('errors.message') ?></div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" class="btn btn-primary">Send Enquiry</button>

                                <?php if (session()->getFlashdata('error')): ?>
                                    <div class="col-md-12">
                                        <p class="d-block invalid-feedback">
                                            <?= session()->getFlashdata('error') ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form.needs-validation');
        if (form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        }
    });
</script>

<?= $this->endSection() ?>