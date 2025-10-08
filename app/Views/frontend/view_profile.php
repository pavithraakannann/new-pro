<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>
    .swal-confirm-btn {
        background-color: rgb(225, 138, 9) !important;
        /* Green */
        color: white !important;
        font-size: 14px !important;
        padding: 10px 20px !important;
        border-radius: 5px !important;
    }

    .swal-cancel-btn {
        background-color: #d33 !important;
        /* Red */
        color: white !important;
        font-size: 14px !important;
        padding: 10px 20px !important;
        border-radius: 5px !important;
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
                            <?php if (!empty($profile) && !empty($profile->image)): ?>
                                <img src="<?= base_url("uploads/profiles/" . esc($profile->image)) ?>"
                                    alt="<?= esc($profile->name) ?>" class="pro" />
                            <?php else: ?>
                                <img src="<?= base_url("uploads/profiles/default.png") ?>" alt="Default Profile Image"
                                    class="pro" />
                            <?php endif; ?>
                        </div>
                        <div class="s3">
                            <?php if ($hasProfile && !empty($userProfileId)): ?>
                                <span id="sendRequestBtn" class="cta cta-sendint w-100" 
                                    data-url="<?= base_url('/send-request') ?>"
                                    data-profile-id="<?= esc($profile->id) ?>"
                                    data-profile-name="<?= esc($profile->first_name . ' ' . $profile->last_name) ?>"
                                    data-profile-user-id="<?= esc($userProfileId) ?>">
                                    Send interest
                                </span>
                            <?php else: ?>
                                <a id="createProfileBtn" class="cta cta-sendint w-100" href="javascript:void(0);">
                                    Send interest
                                </a>
                            <?php endif; ?>
                            <script>
                                // Add click handler for create profile button
                                document.getElementById('createProfileBtn')?.addEventListener('click', function() {
                                    Swal.fire({
                                        title: 'Profile Required',
                                        text: 'Please create your profile first before sending interest.',
                                        icon: 'info',
                                        confirmButtonText: 'Create Profile',
                                        customClass: {
                                            confirmButton: 'swal-confirm-btn'
                                        }
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '<?= base_url('profile/create-profile') ?>';
                                        }
                                    });
                                });
                            </script>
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

<div class="modal fade" id="sendInter">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title seninter-tit">Send interest to <span class="intename">Jolia</span></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body seninter">
                <div class="lhs">
                    <img src="images/profiles/1.jpg" alt="" class="intephoto1">
                </div>
                <div class="rhs">
                    <h4><span class="intename1">Jolia</span> Can able to view the below details</h4>
                    <ul>
                        <li>
                            <div class="chbox">
                                <input type="checkbox" id="pro_about" checked="">
                                <label for="pro_about">About section</label>
                            </div>
                        </li>
                        <li>
                            <div class="chbox">
                                <input type="checkbox" id="pro_photo">
                                <label for="pro_photo">Photo gallery</label>
                            </div>
                        </li>
                        <li>
                            <div class="chbox">
                                <input type="checkbox" id="pro_contact">
                                <label for="pro_contact">Contact info</label>
                            </div>
                        </li>
                        <li>
                            <div class="chbox">
                                <input type="checkbox" id="pro_person">
                                <label for="pro_person">Personal info</label>
                            </div>
                        </li>
                        <li>
                            <div class="chbox">
                                <input type="checkbox" id="pro_hobbi">
                                <label for="pro_hobbi">Hobbies</label>
                            </div>
                        </li>
                        <li>
                            <div class="chbox">
                                <input type="checkbox" id="pro_social">
                                <label for="pro_social">Social media</label>
                            </div>
                        </li>
                    </ul>
                    <div class="form-floating">
                        <textarea class="form-control" id="comment" name="text"
                            placeholder="Comment goes here"></textarea>
                        <label for="comment">Write some message to <span class="intename"></span></label>
                    </div>
                </div>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-primary">Send interest</button>
                <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cancel</button>
            </div>

        </div>
    </div>
</div>

<div id="requestModal" style="display: none;">
    <div>
        <h3>Request Sent</h3>
        <p>Your request has been successfully sent to the admin.</p>
        <button onclick="closeModal()">OK</button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById("createProfileBtn").addEventListener("click", function() {
        Swal.fire({
            title: "Profile Required",
            text: "You need to create a profile before sending interest.",
            icon: "info",
            showCancelButton: true,
            confirmButtonText: "Create Profile",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton: "swal-confirm-btn", // Class for the confirm button
                cancelButton: "swal-cancel-btn" // Class for the cancel button
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?= base_url('/profile/create-profile') ?>";
            }
        });
    });
</script>

<script>
    document.getElementById('sendRequestBtn').addEventListener('click', function() {
        const url = this.getAttribute('data-url');
        const profileId = this.getAttribute('data-profile-id');
        const profileName = this.getAttribute('data-profile-name');
        const profileUserId = this.getAttribute('data-profile-user-id');

        const userId = <?= json_encode($user_id) ?>;
        const userName = <?= json_encode($username) ?>;

        if (!userId || !profileId || !profileUserId) {
            // Replace alert with Swal.fire for invalid data
            Swal.fire({
                title: "Invalid Data",
                text: "Invalid user or profile information.",
                icon: "error",
                confirmButtonText: "OK",
                customClass: {
                    confirmButton: "swal-confirm-btn"
                }
            });
            return;
        }

        const requestData = {
            user_id: userId,
            user_name: userName,
            profile_id: profileId,
            profile_name: profileName,
            profile_user_id: profileUserId
        };

        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(requestData),
            })
            .then(response => {
                if (!response.ok) {
                    // If response is not successful (e.g., 404, 500), throw an error
                    throw new Error("Network response was not OK");
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    // Redirect or show a success message
                    window.location.href = '/interest-send';
                } else if (data.message === 'You have already sent a request to this profile.') {
                    // Show SweetAlert popup for already sent request
                    Swal.fire({
                        title: "Request Already Sent",
                        text: "You have already expressed interest in this profile.",
                        icon: "info",
                        confirmButtonText: "OK",
                        customClass: {
                            confirmButton: "swal-confirm-btn"
                        }
                    });
                } else {
                    // Show error message with Swal.fire
                    Swal.fire({
                        title: "Error",
                        text: data.message || "Failed to send request.",
                        icon: "error",
                        confirmButtonText: "OK",
                        customClass: {
                            confirmButton: "swal-confirm-btn"
                        }
                    });
                }
            })
            .catch((error) => {
                console.error('Error:', error);
                // Catch and show error message with SweetAlert
                Swal.fire({
                    title: "Error",
                    text: "An error occurred while sending the request.",
                    icon: "error",
                    confirmButtonText: "OK",
                    customClass: {
                        confirmButton: "swal-confirm-btn"
                    }
                });
            });
    });
</script>

<style>
    .swal-confirm-btn {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        cursor: pointer;
    }

    .swal-confirm-btn:hover {
        background-color: #45a049;
    }
</style>

<?= $this->endSection() ?>