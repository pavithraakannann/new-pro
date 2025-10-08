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
                            <h2 class="db-tit">Interest request</h2>
                            <div class="db-pro-stat">
                                <div class="db-inte-main">
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#home"> My Request </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#menu1">New requests</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <div id="home" class="container tab-pane active"><br>
                                            <div class="db-inte-prof-list">
                                                <ul class="shadow p-md-3 p-2 ">
                                                    <?php if (!empty($requestedToProfiles)): ?>
                                                        <?php foreach ($requestedToProfiles as $data): ?>
                                                            <?php $profile = $data['profile']; ?>
                                                            <?php $request = $data['request']; ?> <!-- Access request object -->

                                                            <li>
                                                                <div class="db-int-pro-1">
                                                                    <img src="<?= !empty($profile->image) ? base_url('uploads/profiles/' . esc($profile->image)) : base_url('assets/images/default-profile.png'); ?>" alt="Profile Image">
                                                                    <span class="badge bg-success user-pla-pat"><?= esc($request->status) ?></span>
                                                                </div>
                                                                <div class="db-int-pro-2">
                                                                    <h5><?= esc($profile->name) ?></h5>
                                                                    <ol class="poi">
                                                                        <?php if (!empty($profile->businesstype)): ?>
                                                                            <li>Business: <strong><?= esc($profile->businesstype) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->jobform)): ?>
                                                                            <li>Job: <strong><?= esc($profile->jobform) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->age)): ?>
                                                                            <li>Age: <strong><?= esc($profile->age) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->rasi)): ?>
                                                                            <li>Rasi: <strong><?= esc($profile->rasi) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->religion)): ?>
                                                                            <li>Religion: <strong><?= esc($profile->religion) ?></strong></li>
                                                                        <?php endif; ?>
                                                                    </ol>


                                                                    <!-- Show buttons only if request status is 'Accepted' -->
                                                                    <?php if ($request->status === 'Accepted'): ?>
                                                                        <a href="<?= base_url("view_detail/" . esc($profile->id)) ?>" class="cta-5">View full profile</a>

                                                                    <?php endif; ?>

                                                                </div>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <li class="text-dark">No requests available.</li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div id="menu1" class="container tab-pane fade"><br>
                                            <div class="db-inte-prof-list">
                                                <ul class="shadow p-md-3 p-2">
                                                    <?php if (!empty($requestedFromProfiles)): ?>
                                                        <?php foreach ($requestedFromProfiles as $data): ?>
                                                            <?php $profile = $data['profile']; ?>
                                                            <?php $request = $data['request']; ?> <!-- Add this line -->
                                                            <li>
                                                                <div class="db-int-pro-1">
                                                                    <img src="<?= !empty($profile->image) ? base_url('uploads/profiles/' . esc($profile->image)) : base_url('assets/images/default-profile.png'); ?>" alt="Profile Image">
                                                                    <span class="badge bg-success user-pla-pat">Accepted</span>
                                                                </div>
                                                                <div class="db-int-pro-2 text-dark">
                                                                    <h5><?= esc($profile->name) ?></h5>
                                                                    <ol class="poi">
                                                                        <?php if (!empty($profile->businesstype)): ?>
                                                                            <li>Business: <strong><?= esc($profile->businesstype) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->jobform)): ?>
                                                                            <li>Job: <strong><?= esc($profile->jobform) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->age)): ?>
                                                                            <li>Age: <strong><?= esc($profile->age) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->rasi)): ?>
                                                                            <li>Rasi: <strong><?= esc($profile->rasi) ?></strong></li>
                                                                        <?php endif; ?>
                                                                        <?php if (!empty($profile->religion)): ?>
                                                                            <li>Religion: <strong><?= esc($profile->religion) ?></strong></li>
                                                                        <?php endif; ?>
                                                                    </ol>

                                                                    <!-- Check if request status is 'Accepted' -->
                                                                    <?php if ($request->status === 'Accepted'): ?>
                                                                        <a href="<?= base_url("view_detail/" . esc($profile->id)) ?>" class="cta-5">View full profile</a>
                                                                    <?php endif; ?>

                                                                </div>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <li class="text-dark">No new requests available.</li>
                                                    <?php endif; ?>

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
        </div>
    </div>
</section>

<?= $this->endSection() ?>