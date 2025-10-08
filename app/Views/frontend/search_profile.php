<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

<?= $this->endSection() ?>
<?= $this->section('content') ?>


<section>
    <div class="all-pro-head">
        <div class="container">
            <div class="row">
                <h1 class="pt-md-5">Lakhs of Happy Marriages</h1>
                <a href="<?= base_url('/about') ?>">Know Us More <i class="fa fa-handshake-o"
                        aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
    <div class="fil-mob fil-mob-act">
        <h4>Profile filters <i class="fa fa-filter" aria-hidden="true"></i> </h4>
    </div>
</section>

<section>
    <div class="all-weddpro all-jobs all-serexp chosenini">
        <div class="container">
            <div class="row">
                <div class="col-md-3 fil-mob-view">
                    <span class="filter-clo">+</span>
                    <form method="GET" action="<?= base_url('search_profile') ?>">
                        

                        <!-- Age Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-clock-o"></i> Age</h4>
                            <div class="form-group">
                                <select class="chosen-select" name="age">
                                    <option value="">Select age</option>
                                    <?php $ages = ["18-30", "31-40", "41-50", "51-60", "61-70"]; ?>
                                    <?php foreach ($ages as $age): ?>
                                        <option value="<?= $age ?>" <?= isset($_GET['age']) && $_GET['age'] == $age ? 'selected' : '' ?>><?= $age ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Religion Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-bell-o"></i> Religion</h4>
                            <div class="form-group">
                                <select class="chosen-select" name="religion">
                                    <option value="">Any</option>
                                    <?php $religions = ["Hindu", "Muslim", "Christian", "Jain"]; ?>
                                    <?php foreach ($religions as $religion): ?>
                                        <option value="<?= $religion ?>" <?= isset($_GET['religion']) && $_GET['religion'] == $religion ? 'selected' : '' ?>><?= $religion ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Rasi Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-map-marker"></i> Rasi</h4>
                            <div class="form-group">
                                <select class="chosen-select" name="rasi">
                                    <option value="">Select Rasi</option>
                                    <?php foreach ($Options['rasi'] as $key => $value): ?>
                                        <option value="<?= esc($key) ?>" <?= isset($_GET['rasi']) && $_GET['rasi'] == $key ? 'selected' : '' ?>><?= esc($value) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Location Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-map-marker"></i> Location</h4>
                            <div class="form-group">
                                <input type="text" name="fatherlocation" class="form-control" placeholder="Enter location"
                                    value="<?= isset($_GET['fatherlocation']) ? esc($_GET['fatherlocation']) : '' ?>">
                            </div>
                        </div>

                        <!-- Weight Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-thumbs-o-up"></i> Weight</h4>
                            <div class="form-group">
                                <input type="text" name="weight" class="form-control" placeholder="Enter weight"
                                    value="<?= isset($_GET['weight']) ? esc($_GET['weight']) : '' ?>">
                            </div>
                        </div>

                        <!-- Height Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-arrows-v"></i> Height</h4>
                            <div class="form-group">
                                <input type="text" name="cm" class="form-control" placeholder="Enter height"
                                    value="<?= isset($_GET['cm']) ? esc($_GET['cm']) : '' ?>">
                            </div>
                        </div>

                        <!-- Blood Group Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-tint"></i> Blood Group</h4>
                            <div class="form-group">
                                <select class="chosen-select" name="bloodgroup">
                                    <option value="">Select Blood Group</option>
                                    <?php $bloodGroups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"]; ?>
                                    <?php foreach ($bloodGroups as $group): ?>
                                        <option value="<?= $group ?>" <?= isset($_GET['bloodgroup']) && $_GET['bloodgroup'] == $group ? 'selected' : '' ?>><?= $group ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Mother Tongue Filter -->
                        <div class="filt-com lhs-cate">
                            <h4><i class="fa fa-language"></i> Mother Tongue</h4>
                            <div class="form-group">
                                <input type="text" name="mothertongue" class="form-control"
                                    placeholder="Enter mother tongue"
                                    value="<?= isset($_GET['mothertongue']) ? esc($_GET['mothertongue']) : '' ?>">
                            </div>
                        </div>

                        <li class="mx-auto text-center mb-4">
                            <button type="submit" class="button btn cta-3 filter w-100">Filter Profile</button>
                        </li>
                        <li class="mx-auto text-center mb-4">
                            <a href="<?= base_url('search_profile') ?>" class="button btn w-100 cta-3 filter">Clear</a>
                        </li>

                    </form>

                    <div class="filt-com filt-send-query">
                        <div class="send-query">
                            <h5>What are you looking for?</h5>
                            <p>We will help you to arrage the best match to you.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="short-all">
                        <div class="short-lhs" style="color: white;" >
                            Showing <b><?= count($profile) ?></b> profiles
                        </div>
                       <div class="short-rhs">
                            <ul>
                                <li>
                                    <input type="text" id="profileSearch" placeholder="Search profiles"
                                        class="form-control">
                                </li>
                                <li>
                                    <div class="sort-grid sort-grid-1">
                                        <i class="fa fa-th-large" aria-hidden="true"></i>
                                    </div>
                                </li>
                                <li>
                                    <div class="sort-grid sort-grid-2 act">
                                        <i class="fa fa-bars" aria-hidden="true"></i>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="all-list-sh">
                        <ul>
                            <?php if ($profile): ?>
                                <?php foreach ($profile as $profiles): ?>
                                    <li>
                                        <div class="all-pro-box">
                                            <div class="pro-img">
                                                <a href="<?= base_url("view_profile/$profiles->id") ?>">
                                                    <img src="<?= base_url("uploads/profiles/$profiles->image") ?>"
                                                        alt="Profile Image" class="" loading="lazy">
                                                </a>
                                            </div>
                                            <div class="pro-detail">
                                                <h4 class="text-dark"><?= esc($profiles->first_name) ?> <?= esc($profiles->last_name) ?></h4>
                                                <div class="pro-bio">
                                                     <?php if (!empty($profiles->gender)): ?>
                                                        <span><?= esc($profiles->gender) ?></span>
                                                    <?php endif; ?>
                                                       <?php if (!empty($profiles->physical_status)): ?>
                                                        <span><?= esc($profiles->physical_status) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->education)): ?>
                                                        <span><?= esc($profiles->education) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->dob)): ?>
                                                        <span><?= esc($profiles->dob) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->materialstatus)): ?>
                                                        <span><?= esc($profiles->materialstatus) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->age)): ?>
                                                        <span><?= esc($profiles->age) ?> Years old</span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->cm)): ?>
                                                        <span>Height : <?= esc($profiles->cm) ?> cm</span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->rasi)): ?>
                                                        <span><?= esc($profiles->rasi) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->religion)): ?>
                                                        <span><?= esc($profiles->religion) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->church_attendance)): ?>
                                                        <span><?= esc($profiles->church_attendance) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->cast)): ?>
                                                        <span><?= esc($profiles->cast) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->gowthram)): ?>
                                                        <span><?= esc($profiles->gowthram) ?></span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($profiles->nachatiram)): ?>
                                                        <span><?= esc($profiles->nachatiram) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="links">
                                                    <a href="<?= base_url("view_profile/$profiles->id") ?>">More details</a>
                                                </div>
                                            </div>

                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-center">No profiles found based on the filters.</p>
                            <?php endif; ?>
                        </ul>
                    </div>
                     
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.getElementById('profileSearch').addEventListener('input', function() {
        var filter = this.value.toLowerCase();
        var profileList = document.querySelectorAll('.all-list-sh ul li');

        profileList.forEach(function(profileItem) {
            var profileName = profileItem.querySelector('h4 a').innerText.toLowerCase();
            var profileRasi = profileItem.querySelector('.pro-bio span').innerText.toLowerCase();

            // Check if the profile name or Rasi matches the search input
            if (profileName.includes(filter) || profileRasi.includes(filter)) {
                profileItem.style.display = ''; // Show the profile
            } else {
                profileItem.style.display = 'none'; // Hide the profile
            }
        });
    });

    // Clear the search input and reset the filtering
    document.querySelector('.filter-clo').addEventListener('click', function() {
        document.getElementById('profileSearch').value = ''; // Clear search input
        var profileList = document.querySelectorAll('.all-list-sh ul li');
        
        profileList.forEach(function(profileItem) {
            profileItem.style.display = ''; // Show all profiles
        });
    });
</script>

<?= $this->endSection() ?>