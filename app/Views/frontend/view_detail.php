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
    <div class="profi-pg profi-ban">
        <div class="">
            <div class="">
                <div class="profile">
                    <div class="pg-pro-big-im">
                        <div class="s1">
                            <img src="<?= base_url("uploads/profiles/$profile->image") ?>" alt="<?= esc($profile->name) ?>" class="pro" />
                        </div>
                        <div class="s3">
                        </div>
                    </div>
                </div>
                <div class="profi-pg profi-bio">
                    <div class="lhs">
                        <div class="pro-pg-intro">
                            <h1 class="pb-3"><?= esc($profile->first_name); ?> <?= esc($profile->last_name); ?></h1>
                            <ul>
                                <li>
                                    <div>
                                        <img src="<?= base_url('images/icon/pro-city.png') ?>" loading="lazy" alt="">
                                        <span>Religion: <strong><?= esc($profile->religion); ?></strong></span>
                                    </div>
                                </li>
                                <li>
                                    <div>
                                        <img src="<?= base_url('images/icon/pro-age.png') ?>" loading="lazy" alt="">
                                        <span>Age: <strong><?= esc($profile->age); ?></strong></span>
                                    </div>
                                </li>
                                <li>
                                    <div>
                                        <img src="<?= base_url('images/icon/pro-city.png') ?>" loading="lazy" alt="">
                                        <span>Height: <strong><?= esc($profile->cm); ?> cm</strong></span>
                                    </div>
                                </li>
                                <li>
                                    <div>
                                        <img src="<?= base_url('images/icon/pro-city.png') ?>" loading="lazy" alt="">
                                        <span>Weight: <strong><?= esc($profile->weight); ?> kg</strong></span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="pr-bio-c pr-bio-info">
                            <h3 style="color:#ff5ec4">Personal Deatils</h3>
                            <ul>
                                <?php if (!empty($profile->first_name)): ?>
                                    <li><b>Father Name:</b> <?= esc($profile->first_name); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->last_name)): ?>
                                    <li><b>Last Name:</b> <?= esc($profile->last_name); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->physical_status)): ?>
                                    <li><b>Physical Status:</b> <?= esc($profile->physical_status); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->number_of_brothers)): ?>
                                    <li><b>Number of Brothers:</b> <?= esc($profile->number_of_brothers); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->number_of_sisters)): ?>
                                    <li><b>Number of Sisters:</b> <?= esc($profile->number_of_sisters); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->nachatiram)): ?>
                                    <li><b>Nachatiram:</b> <?= esc($profile->nachatiram); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->rasi)): ?>
                                    <li><b>Rasi:</b> <?= esc($profile->rasi); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->cast)): ?>
                                    <li><b>Cast:</b> <?= esc($profile->cast); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->namaz_frequency)): ?>
                                    <li><b>Namaz Frequency:</b> <?= esc($profile->namaz_frequency); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->church_attendance)): ?>
                                    <li><b>Church Attendance:</b> <?= esc($profile->church_attendance); ?></li>
                                <?php endif; ?>


                                <?php if (!empty($profile->occupation)): ?>
                                    <li><b>Occupation:</b> <?= esc($profile->occupation); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->company_business)): ?>
                                    <li><b>Company Business:</b> <?= esc($profile->company_business); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->annual_income)): ?>
                                    <li><b>Annual Income:</b> <?= esc($profile->annual_income); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->namaz_frequency)): ?>
                                    <li><b>Namaz Frequency:</b> <?= esc($profile->namaz_frequency); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->church_attendance)): ?>
                                    <li><b>Church Attendance:</b> <?= esc($profile->church_attendance); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->willing)): ?>
                                    <li><b>Willing to Work:</b> <?= esc($profile->willing); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->sub_caste)): ?>
                                    <li><b>Sub Caste:</b> <?= esc($profile->sub_caste); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="pr-bio-c pr-bio-info">
                            <h3 style="color:#ff5ec4">Education & Occupation</h3>
                            <ul>
                                <?php if (!empty($profile->education)): ?>
                                    <li><b>Education:</b> <?= esc($profile->education); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->education_detail)): ?>
                                    <li><b>Education Detail:</b> <?= esc($profile->education_detail); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->employed_in)): ?>
                                    <li><b>Employed In:</b> <?= esc($profile->employed_in); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->occupation)): ?>
                                    <li><b>Occupation:</b> <?= esc($profile->occupation); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->company_business)): ?>
                                    <li><b>Company Business:</b> <?= esc($profile->company_business); ?></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->annual_income)): ?>
                                    <li><b>Annual Income:</b> <?= esc($profile->annual_income); ?></li>
                                <?php endif; ?>
                                <?php if (!empty($profile->upload_jadhagam)): ?>
                                    <li><b>Upload Jadhagam:</b> <a href="<?= base_url('public/uploads/' . $profile->upload_jadhagam); ?>" target="_blank">View</a></li>
                                <?php endif; ?>

                                <?php if (!empty($profile->upload_navamsam_kattam)): ?>
                                    <li><b>Upload Navamsam Kattam:</b> <a href="<?= base_url('public/uploads/' . $profile->upload_navamsam_kattam); ?>" target="_blank">View</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="pr-bio-c pr-bio-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <?php if (!empty($profile->upload_jadhagam)): ?>
                                        <h3 style="color:#ff5ec4">Jadhagam Photo</h3>
                                        <img src="<?= base_url("uploads/jadhagam/" . esc($profile->upload_jadhagam)) ?>" alt="Jadhagam" class="pro" />
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <?php if (!empty($profile->upload_navamsam_kattam)): ?>
                                        <h3 style="color:#ff5ec4">Navamsam kattam Photo</h3>
                                        <img src="<?= base_url("uploads/navamsam/" . esc($profile->upload_navamsam_kattam)) ?>" alt="navamsam_kattam" class="pro" />
                                    <?php endif; ?>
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