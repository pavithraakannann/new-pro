<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>
    input::placeholder {
        
        color: #ffff !important;
        /* Replace with your desired color */
        opacity: 1;
        /* Optional: ensures color is not faded in some browsers */
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="db">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-lg-3">
                    <div class="db-nav">
                        <div class="db-nav-pro text-center ">
                            <?php if (!empty($profileImage)): ?>
                                <img src="<?= base_url("uploads/profiles/" . $profileImage) ?>" class="w-75"
                                    alt="Profile Image" loading="lazy">
                            <?php else: ?>
                                <img src="<?= base_url('uploads/profiles/default_profile.png') ?>" class="w-75"
                                    alt="Profile Image" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="db-nav-list">
                            <ul>
                                <li class="<?= (url_is('/dashboard')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('/dashboard') ?>">
                                        <i class="fa fa-tachometer" aria-hidden="true"></i>Dashboard
                                    </a>
                                </li>
                                <li class="<?= (url_is('/profile/my-profile')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('/profile/my-profile') ?>">
                                        <i class="fa fa-male" aria-hidden="true"></i> My Profile
                                    </a>
                                </li>
                                <li class="<?= (url_is('/search_profile')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('/search_profile') ?>">
                                        <i class="fa fa-handshake-o" aria-hidden="true"></i>Search Profiles
                                    </a>
                                </li>
                                <li class="<?= (url_is('/interest')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('/interest') ?>">
                                        <i class="fa fa-heart" aria-hidden="true"></i>Interests
                                    </a>
                                </li>
                                <li class="<?= (url_is('/settings')) ? 'active' : '' ?>">
                                    <a href="<?= base_url('/settings') ?>">
                                        <i class="fa fa-cog" aria-hidden="true"></i>Setting
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= base_url('/logout') ?>">
                                        <i class="fa fa-sign-out" aria-hidden="true"></i>Log out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 col-lg-9">
                    <div class="row">
                        <div class="col-md-12 db-sec-com">
                            <h2 class="db-tit">Account settings</h2>
                            <div class="col7 fol-set-rhs">
                                <a href="<?= base_url("auth/edit-signup") ?>" class="sett-edit-btn sett-acc-edit-eve fs-6"><i
                                        class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                                <div class="ms-write-post fol-sett-sec sett-rhs-acc">
                                    <div class="fol-sett-box sett-acc-view sett-two-tab">
                                        <ul>
                                            <li>
                                                <div class="w-100 fs-6">Full name</div>
                                                <div class="w-100 fs-6"><?= $user['fname'] ?></div>
                                            </li>
                                            <li>
                                                <div class="w-100 fs-6">Mobile</div>
                                                <div class="w-100 fs-6"><?= $user['telephone'] ?></div>
                                            </li>
                                            <li>
                                                <div class="w-100 fs-6">Email ID</div>
                                                <div class="w-100 fs-6"><?= $user['email'] ?></div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>