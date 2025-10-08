<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="db">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-lg-3">
                    <div class="db-nav">
                        <div class="db-nav-pro text-center ">
                            <?php if (!empty($userProfileImage)): ?>
                                <img src="<?= base_url("uploads/profiles/$userProfileImage") ?>" class="w-75"
                                alt="Profile Image" loading="lazy">
                            <?php else: ?>
                                <img src="<?= base_url('uploads/profiles/default_profile.png'); ?>"
                                class="w-75"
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
                    <div class="col-md-12 db-sec-com db-new-pro-main">
                        <h2 class="db-tit">New Profiles Matches
                            <span class="db-tit float-end search">
                                <a href="<?= base_url('/search_profile') ?>">
                                    <h2 class="db-tit">Search Profiles</h2>
                                </a>
                            </span>
                        </h2>
                       <ul class="slider">
                            <?php if (!empty($profile)): ?>
                                <?php foreach ($profile as $profiles): ?>
                                    <li>
                                        <div class="db-new-pro">
                                            <img src="<?= base_url("uploads/profiles/$profiles->image") ?>"
                                                alt="<?= isset($profiles->name) ? esc($profiles->name) : 'Profile Image' ?>"
                                                class="profile" loading="lazy">
                                            <div>
                                                <h5><?= isset($profiles->name) ? esc($profiles->name) : 'No Name' ?>
                                                    <?= isset($profiles->fathername) ? esc($profiles->fathername) : 'No Name' ?>
                                                </h5>
                                                <h6>Age <?= isset($profiles->age) ? esc($profiles->age) : 'No Name' ?></h6>
                                            </div>
                                            <?php if (isset($profiles->available) && $profiles->available): ?>
                                                <div class="pro-ave" title="User currently available">
                                                    <span class="pro-ave-yes"></span>
                                                </div>
                                            <?php endif; ?>
                                            <a href="<?= base_url("view_profile/$profiles->id") ?>" class="fclick">&nbsp;</a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li>No profiles found.</li>
                            <?php endif; ?>

                        </ul>

                    </div>
                    <div class="row">
    <div class="col-md-12 db-sec-com">
        <h2 class="db-tit">Interest request</h2>
        <div class="db-pro-stat">
            <div class="db-inte-main">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#home">My Request </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#menu1">New requests</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="home" class="container tab-pane active"><br>
                        <div class="db-inte-prof-list">
                            <ul class="shadow p-md-3 p-2">
                                <?php if (!empty($requestedToProfiles)): ?>
                                    <?php foreach ($requestedToProfiles as $data): ?>
                                        <?php $profile = $data['profile']; ?>
                                        <?php $request = $data['request']; ?>

                                        <li>
                                            <div class="db-int-pro-1">
                                                <img src="<?= !empty($profile->image) ? base_url('uploads/profiles/' . esc($profile->image)) : base_url('assets/images/default-profile.png'); ?>" alt="Profile Image">
                                                <span class="badge bg-success user-pla-pat"><?= esc($request->status) ?></span>
                                            </div>
                                            <div class="db-int-pro-2">
                                                <h5><?= esc($profile->first_name) ?> <?= esc($profile->last_name) ?></h5>
                                                <ol class="poi">
                                                    <?php if (!empty($profile->education)): ?>
                                                        <li>Education: <strong><?= esc($profile->education) ?></strong></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($profile->dob)): ?>
                                                        <li>DOB: <strong><?= esc($profile->dob) ?></strong></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($profile->age)): ?>
                                                        <li>Age: <strong><?= esc($profile->age) ?></strong></li>
                                                    <?php endif; ?>
                                                      <?php if (!empty($profile->education)): ?>
                                                        <li>Education: <strong><?= esc($profile->education) ?></strong></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($profile->physical_status)): ?>
                                                        <li>Physical Status: <strong><?= esc($profile->physical_status) ?></strong></li>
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

                                                <?php if ($request->status == 'Accepted'): ?>
                                                    <a href="<?= base_url("view_detail/" . (isset($profile->id) ? esc($profile->id) : '')) ?>" class="cta-5">View full profile</a>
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
                                        <?php $request = $data['request']; ?>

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

                                                <?php if ($request->status == 'Accepted'): ?>
                                                    <a href="<?= base_url("view_detail/" . (isset($profile->id) ? esc($profile->id) : '')) ?>" class="cta-5">View full profile</a>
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

<script src="<?= base_url('frontend/assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('frontend/assets/js/popper.min.js') ?>"></script>
<script src="<?= base_url('frontend/assets/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('frontend/assets/js/slick.js') ?>"></script>
<script src="<?= base_url('frontend/assets/js/select-opt.js') ?>"></script>
<script src="<?= base_url('frontend/assets/js/Chart.js') ?>"></script>
<script src="<?= base_url('frontend/assets/js/custom.js') ?>"></script>
<?= $this->endSection() ?>