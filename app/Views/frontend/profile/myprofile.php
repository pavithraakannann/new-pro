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
                            <img src="<?= base_url("uploads/profiles/$profile->image") ?>" class="w-75"
                                alt="Profile Image" loading="lazy">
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
                            <h2 class="db-tit fs-3">My Profile</h2>
                            <a href="<?= base_url("profile/edit-profile") ?>" class="sett-edit-btn sett-acc-edit-eve"><i
                                    class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                            <div class="col7 fol-set-rhs">
                                <div class="ms-write-post fol-sett-sec sett-rhs-acc">
                                    <div class="row">
                                        <!-- Profile Photo -->
                                        <div class="col-md-12 text-center mb-4">
                                            <?php if (!empty($profile->image)): ?>
                                                <img src="<?= base_url("uploads/profiles/$profile->image") ?>"
                                                    alt="<?= esc($profile->first_name ?? 'Profile') ?>"
                                                    class="img-fluid rounded w-25">
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="fol-sett-box sett-acc-view sett-two-tab">
                                                <p class="fw-bold pt-3 fs-5">Personal Details</p>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->upload_jadhagam)): ?><li>
                                                                    <div>Second image</div>
                                                                    <div>
                                                                        <img src="<?= base_url('uploads/secimage/' . $profile->upload_secimage) ?>"
                                                                            alt="upload_secimage"
                                                                            style="max-width: 200px;">
                                                                    </div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->first_name)): ?><li>
                                                                    <div>First Name</div>
                                                                    <div><?= esc($profile->first_name) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->last_name)): ?><li>
                                                                    <div>Last Name</div>
                                                                    <div><?= esc($profile->last_name) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->gender)): ?><li>
                                                                    <div>Gender</div>
                                                                    <div><?= esc($profile->gender) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->dob)): ?><li>
                                                                    <div>Date of Birth</div>
                                                                    <div><?= esc($profile->dob) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->skincolor)): ?><li>
                                                                    <div>Skin Color</div>
                                                                    <div><?= esc($profile->skincolor) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->age)): ?><li>
                                                                    <div>Age</div>
                                                                    <div><?= esc($profile->age) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->asset)): ?><li>
                                                                    <div>Assets</div>
                                                                    <div><?= esc($profile->asset) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->assetdetail)): ?><li>
                                                                    <div>Assets Detail</div>
                                                                    <div><?= esc($profile->assetdetail) ?></div>
                                                                </li><?php endif; ?>

                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->upload_jadhagam)): ?><li>
                                                                    <div>Third image</div>
                                                                    <div>
                                                                        <img src="<?= base_url('uploads/thirdimage/' . $profile->upload_thirdimage) ?>"
                                                                            alt="upload_thirdimage"
                                                                            style="max-width: 200px;">
                                                                    </div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->materialstatus)): ?><li>
                                                                    <div>Marital Status</div>
                                                                    <div><?= esc($profile->materialstatus) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->feet) || !empty($profile->cm)): ?><li>
                                                                    <div>Height</div>
                                                                    <div><?= esc($profile->feet) ?> ft <?= esc($profile->cm) ?> cm</div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->weight)): ?><li>
                                                                    <div>Weight</div>
                                                                    <div><?= esc($profile->weight) ?> kg</div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->bloodgroup)): ?><li>
                                                                    <div>Blood Group</div>
                                                                    <div><?= esc($profile->bloodgroup) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->mothertongue)): ?><li>
                                                                    <div>Mother Tongue</div>
                                                                    <div><?= esc($profile->mothertongue) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->physcial_status)): ?><li>
                                                                    <div>Physical Status</div>
                                                                    <div><?= esc($profile->physcial_status) ?></div>
                                                                </li><?php endif; ?>

                                                        </ul>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="fol-sett-box sett-acc-view sett-two-tab">
                                                <p class="fw-bold fs-5 pt-3">Family Details</p>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->fathername)): ?><li>
                                                                    <div>Father's Name</div>
                                                                    <div><?= esc($profile->fathername) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->mothername)): ?><li>
                                                                    <div>Mother's Name</div>
                                                                    <div><?= esc($profile->mothername) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->fatheroccupation)): ?><li>
                                                                    <div>Father's Occupation</div>
                                                                    <div><?= esc($profile->fatheroccupation) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->familytype)): ?><li>
                                                                    <div>Family Type</div>
                                                                    <div><?= esc($profile->familytype) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->number_of_sisters_married)): ?><li>
                                                                    <div>Number of Sisters Married</div>
                                                                    <div><?= esc($profile->number_of_sisters_married) ?></div>
                                                                </li><?php endif; ?>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul>

                                                            <?php if (!empty($profile->motheroccupation)): ?><li>
                                                                    <div>Mother's Occupation</div>
                                                                    <div><?= esc($profile->motheroccupation) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->number_of_brothers)): ?><li>
                                                                    <div>Number of Brothers</div>
                                                                    <div><?= esc($profile->number_of_brothers) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->number_of_brothers_married)): ?><li>
                                                                    <div>Number of Brothers Married</div>
                                                                    <div><?= esc($profile->number_of_brothers_married) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->number_of_sisters)): ?><li>
                                                                    <div>Number of Sisters</div>
                                                                    <div><?= esc($profile->number_of_sisters) ?></div>
                                                                </li><?php endif; ?>

                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="fol-sett-box sett-acc-view sett-two-tab">
                                                <p class="fw-bold pt-3 fs-5">Education & Occupation</p>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->education)): ?><li>
                                                                    <div>Highest Education</div>
                                                                    <div><?= esc($profile->education) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->education_detail)): ?><li>
                                                                    <div>Education Detail</div>
                                                                    <div><?= esc($profile->education_detail) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->employed_in)): ?><li>
                                                                    <div>Employed In</div>
                                                                    <div><?= esc($profile->employed_in) ?></div>
                                                                </li><?php endif; ?>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->occupation)): ?><li>
                                                                    <div>Occupation</div>
                                                                    <div><?= esc($profile->occupation) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->company_business)): ?><li>
                                                                    <div>Company / Business Name</div>
                                                                    <div><?= esc($profile->company_business) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->annual_income)): ?><li>
                                                                    <div>Annual Income</div>
                                                                    <div><?= esc($profile->annual_income) ?></div>
                                                                </li><?php endif; ?>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="fol-sett-box sett-acc-view sett-two-tab">
                                                <p class="fw-bold pt-3 fs-5">Religion Details</p>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->religion)): ?><li>
                                                                    <div>Religion</div>
                                                                    <div><?= esc($profile->religion) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->sub_caste)): ?><li>
                                                                    <div>Sub Caste</div>
                                                                    <div><?= esc($profile->sub_caste) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->nachatiram)): ?><li>
                                                                    <div>Star</div>
                                                                    <div><?= esc($profile->nachatiram) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->namaz_frequency)): ?><li>
                                                                    <div>Namaz Frequency</div>
                                                                    <div><?= esc($profile->namaz_frequency) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->upload_jadhagam)): ?><li>
                                                                    <div>Jadhagam</div>
                                                                    <div>
                                                                        <img src="<?= base_url('uploads/jadhagam/' . $profile->upload_jadhagam) ?>"
                                                                            alt="upload_jadhagam"
                                                                            style="max-width: 200px;">
                                                                    </div>

                                                                </li><?php endif; ?>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->community)): ?><li>
                                                                    <div>Community</div>
                                                                    <div><?= esc($profile->community) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->cast)): ?><li>
                                                                    <div>Caste</div>
                                                                    <div><?= esc($profile->cast) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->gowthram)): ?><li>
                                                                    <div>Gothram</div>
                                                                    <div><?= esc($profile->gowthram) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->rasi)): ?><li>
                                                                    <div>Rasi</div>
                                                                    <div><?= esc($profile->rasi) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->church_attendance)): ?><li>
                                                                    <div>Church Attendance</div>
                                                                    <div><?= esc($profile->church_attendance) ?></div>
                                                                </li><?php endif; ?>

                                                            <?php if (!empty($profile->upload_navamsam_kattam)): ?><li>
                                                                    <div>Navamsam Kattam</div>
                                                                    <div>
                                                                        <img src="<?= base_url('uploads/navamsam/' . $profile->upload_navamsam_kattam) ?>"
                                                                            alt="upload_navamsam_kattam"
                                                                            style="max-width: 200px;">
                                                                    </div>
                                                                </li><?php endif; ?>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="fol-sett-box sett-acc-view sett-two-tab">
                                                <p class="fw-bold fs-5 pt-3">Location Details</p>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->country)): ?><li>
                                                                    <div>Country</div>
                                                                    <div><?= esc($profile->country) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->state)): ?><li>
                                                                    <div>State</div>
                                                                    <div><?= esc($profile->state) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->city)): ?><li>
                                                                    <div>City</div>
                                                                    <div><?= esc($profile->city) ?></div>
                                                                </li><?php endif; ?>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <?php if (!empty($profile->citizenship)): ?><li>
                                                                    <div>Citizenship</div>
                                                                    <div><?= esc($profile->citizenship) ?></div>
                                                                </li><?php endif; ?>
                                                            <?php if (!empty($profile->address)): ?><li>
                                                                    <div>Residential Address</div>
                                                                    <div><?= esc($profile->address) ?></div>
                                                                </li><?php endif; ?>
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
        </div>
    </div>
</section>

<?= $this->endSection() ?>