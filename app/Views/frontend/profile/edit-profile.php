<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>
    select {
        color: #0000;
        /* Text color */
        background-color: #f5f5f5;
        /* Optional: background */
    }

    /* Optional: change option text color */
    select option {
        color: #000000;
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



<!-- REGISTER -->


<section>
    <div class="pro-edit-update">
        <div class="container">
            <div class="row">
                <div class="inn">
                    <div class="rhs" style="margin-top: 120px;">
                        <h2 class="pb-md-5 pb-4"><span>Edit Your Matrimony Profile </span></h2>
                        <!--<div class="hstack gap-3">-->
                        <!--    <div class=""><b>Register ID : DUS-01</b></div>-->
                        <!--</div>-->
                        <div class="form-login">
                            <form id="myForm" method="post" action="<?= base_url('forms/public/editprofile') ?>"
                                enctype="multipart/form-data">
                                <!--PROFILE BIO-->
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-white">Personal Details</h1>
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">First Name <span class="text-danger">*</span></label>
                                                <input name="first_name" id="first_name"
                                                    class="form-control <?= validation_show_error('first_name') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('first_name', $profileData->first_name ?? '')) ?>"
                                                    type="text" placeholder="Enter your name" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Last Name <span class="text-danger">*</span></label>
                                                <input name="last_name" id="last_name"
                                                    class="form-control <?= validation_show_error('last_name') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('last_name', $profileData->last_name ?? '')) ?>"
                                                    type="text" placeholder="Enter your name" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">E-mail ID <span class="text-danger">*</span></label>
                                                <input name="email" id="email"
                                                    class="form-control <?= validation_show_error('email') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('email', $profileData->email ?? '')) ?>"
                                                    type="text" placeholder="Enter your email" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Mobile Number <span class="text-danger">*</span></label>

                                                <input name="mobileno" id="mobileno"
                                                    class="form-control <?= validation_show_error('mobileno') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('mobileno', $profileData->mobileno ?? '')) ?>"
                                                    type="text" placeholder="Enter your mobileno" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Gender <span class="text-danger">*</span></label>
                                                <?= form_dropdown(
                                                    'gender',
                                                    $Options['gender'],
                                                    old('gender', isset($profileData->gender) ? $profileData->gender : ''),
                                                    ' class="form-select form-control"'
                                                ); ?>
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Date of Birth <span class="text-danger">*</span></label>
                                                <input name="dob" id="dob" required class="form-control <?= validation_show_error('dob') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('dob', $profileData->dob ?? '')) ?>" type="date"
                                                    placeholder="Select your date of birth" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Age <span class="text-danger">*</span></label>
                                                <input name="age" id="age" readonly class="form-control <?= validation_show_error('age') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('age', $profileData->age ?? '')) ?>" type="text"
                                                    placeholder="Auto calculated from DOB" />
                                            </div>
                                            <script>
                                                document.getElementById('dob').addEventListener('change', function() {
                                                    let dob = new Date(this.value);
                                                    let today = new Date();
                                                    let age = today.getFullYear() - dob.getFullYear();
                                                    let monthDiff = today.getMonth() - dob.getMonth();
                                                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                                                        age--;
                                                    }
                                                    document.getElementById('age').value = age;
                                                });
                                            </script>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Material Status <span class="text-danger">*</span></label>
                                                <?= form_dropdown(
                                                    'materialstatus',
                                                    $Options['materialstatus'],
                                                    old('materialstatus', isset($profileData->materialstatus) ? $profileData->materialstatus : ''),
                                                    ' class="form-select form-control"'
                                                ); ?>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Height <span class="text-danger"></span></label>
                                                <div class="row">
                                                    <div class="col-md-6 col-6">
                                                        <?= form_dropdown(
                                                            'feet',
                                                            $Options['feet'],
                                                            old('feet', isset($profileData->feet) ? $profileData->feet : ''),
                                                            ' class="form-select form-control"'
                                                        ); ?>
                                                    </div>
                                                    <div class="col-md-6 col-6">
                                                        <?= form_dropdown(
                                                            'cm',
                                                            $Options['cm'],
                                                            old('cm', isset($profileData->cm) ? $profileData->cm : ''),
                                                            ' class="form-select form-control"'
                                                        ); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Weight <span class="text-danger"></span></label>
                                                <input name="weight" id="weight"
                                                    class="form-control <?= validation_show_error('weight') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('weight', $profileData->weight ?? '')) ?>"
                                                    type="text" placeholder="Enter your weight" />
                                            </div>
                                            <div class="col-md-6 col-6">
                                                <label class="lb">Blood Group <span class="text-danger"></span></label>
                                                <input name="bloodgroup" id="bloodgroup"
                                                    class="form-control <?= validation_show_error('bloodgroup') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('bloodgroup', $profileData->bloodgroup ?? '')) ?>"
                                                    type="text" placeholder="Enter your blood group" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Select Your Skin Color:<span class="text-danger"></span></label>
                                                <?= form_dropdown(
                                                    'skincolor',
                                                    $Options['skincolor'],
                                                    old('skincolor', isset($profileData->skincolor) ? $profileData->skincolor : ''),
                                                    ' class="form-select form-control"'
                                                ); ?>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Physical Status <span class="text-danger">*</span></label>
                                                <?= form_dropdown(
                                                    'physcial_status',
                                                    $Options['physcial_status'],
                                                    old('physcial_status', isset($profileData->physcial_status) ? $profileData->physcial_status : ''),
                                                    ' class="form-select form-control"'
                                                ); ?>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Mother Tongue <span class="text-danger">*</span></label>
                                                <input name="mothertongue" id="mothertongue"
                                                    class="form-control <?= validation_show_error('mothertongue') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('mothertongue', $profileData->mothertongue ?? '')) ?>"
                                                    type="text" placeholder="Enter your mother tongue" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Select Your Assets:<span class="text-danger"></span></label>
                                                <?= form_dropdown(
                                                    'asset',
                                                    $Options['asset'],
                                                    old('asset', isset($profileData->asset) ? $profileData->asset : ''),
                                                    ' class="form-select form-control"'
                                                ); ?>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Provide More Details (Optional):<span class="text-danger"></span></label>
                                                <input id="asset_details" name="assetdetail"
                                                    class="form-control <?= validation_show_error('assetdetail') ? 'is-invalid' : '' ?>"
                                                    value="<?= esc(old('assetdetail', $profileData->assetdetail ?? '')) ?>"
                                                    type="text" placeholder="E.g., House in Chennai, 2 cars, etc." />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Update image <span
                                                        class="text-danger">*</span></label>
                                                <input type="file" accept="image/*" name="image" class="form-control"
                                                    id="imageUpload">

                                                <!-- Hidden input to keep the current image -->
                                                <input type="hidden" name="current_image" class=""
                                                    value="<?= $profileData->image ?>">

                                                <!-- Display existing image -->
                                                <div class="flex justify-center pt-3">
                                                    <img loading="lazy"
                                                        src="<?= base_url("uploads/profiles/$profileData->image") ?>"
                                                        alt="">
                                                </div>

                                                <!-- Error message for image size -->
                                                <small id="imageError" class="text-danger"></small>
                                            </div>
                                            <script>
                                                // Client-side validation for image size
                                                document.getElementById('imageUpload').addEventListener('change', function() {
                                                    const file = this.files[0];
                                                    const errorElement = document.getElementById('imageError');
                                                    errorElement.textContent = ''; // Clear previous error message

                                                    if (file && file.size > 3 * 1024 * 1024) { // 3MB in bytes
                                                        errorElement.textContent = 'Image size exceeds the 3MB limit. Please upload a smaller image.';
                                                        this.value = ''; // Clear the file input
                                                    }
                                                });
                                            </script>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Update second image</label>
                                                <input type="file" accept="upload_secimage/*" name="upload_secimage" class="form-control"
                                                    id="secimageUpload">
                                                <input type="hidden" name="current_image"
                                                    value="<?= $profileData->upload_secimage ?>">
                                                <div class="flex justify-center pt-3">
                                                    <img loading="lazy"
                                                        src="<?= base_url("uploads/secimage/$profileData->upload_secimage") ?>"
                                                        alt="">
                                                </div>

                                                <!-- Error message for image size -->
                                                <small id="imageError" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Update third image </label>
                                                <input type="file" accept="upload_thirdimage/*" name="upload_thirdimage" class="form-control"
                                                    id="imageUpload">

                                                <!-- Hidden input to keep the current image -->
                                                <input type="hidden" name="current_image"
                                                    value="<?= $profileData->upload_thirdimage ?>">

                                                <!-- Display existing image -->
                                                <div class="flex justify-center pt-3">
                                                    <img loading="lazy"
                                                        src="<?= base_url("uploads/thirdimage/$profileData->upload_thirdimage") ?>"
                                                        alt="">
                                                </div>

                                                <!-- Error message for image size -->
                                                <small id="imageError" class="text-danger"></small>
                                            </div>
                                            <script>
                                                document.getElementById('secimageUpload').addEventListener('change', function() {
                                                    const file = this.files[0];
                                                    const errorElement = document.getElementById('secimageError');
                                                    errorElement.textContent = '';

                                                    if (file && file.size > 3 * 1024 * 1024) { // 3MB
                                                        errorElement.textContent = 'Second image file size exceeds the 3MB limit.';
                                                        this.value = '';
                                                    }
                                                });

                                                document.getElementById('thirdimageUpload').addEventListener('change', function() {
                                                    const file = this.files[0];
                                                    const errorElement = document.getElementById('thirdimageError');
                                                    errorElement.textContent = '';

                                                    if (file && file.size > 3 * 1024 * 1024) { // 3MB
                                                        errorElement.textContent = 'Third image file size exceeds the 3MB limit.';
                                                        this.value = '';
                                                    }
                                                });
                                            </script>
                                        </div>
                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-white">Religion Details</h1>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Religion <span class="text-danger">*</span></label>
                                            <?= form_dropdown(
                                                'religion',
                                                $Options['religion'],
                                                old('religion', isset($profileData->religion) ? $profileData->religion : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                         <div class="col-md-6 form-group">
                                            <label class="lb">Community <span class="text-danger">*</span></label>
                                            <?= form_dropdown(
                                                'community',
                                                $Options['community'],
                                                old('community', isset($profileData->community) ? $profileData->community : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Rasi </label>

                                            <?= form_dropdown(
                                                'rasi',
                                                $Options['rasi'],
                                                old('rasi', isset($profileData->rasi) ? $profileData->rasi : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Nachatiram</label>
                                            <input name="nachatiram" id="nachatiram"
                                                class="form-control <?= validation_show_error('nachatiram') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('nachatiram', $profileData->nachatiram ?? '')) ?>"
                                                type="text" placeholder="Enter your nachatiram" />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Caste</label>
                                            <?= form_dropdown(
                                                'cast',
                                                $Options['cast'],
                                                old('cast', isset($profileData->cast) ? $profileData->cast : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb"> Sub Cast</label>
                                            <input name="sub_caste" id="subcastInput"
                                                class="form-control <?= validation_show_error('sub_caste') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('sub_caste', $profileData->sub_caste ?? '')) ?>"
                                                type="text" placeholder="Enter your sub_caste" />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Gowthram</label>
                                            <input name="gowthram" id="gowthram"
                                                class="form-control <?= validation_show_error('gowthram') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('gowthram', $profileData->gowthram ?? '')) ?>"
                                                type="text" placeholder="Enter your gowthram" />

                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Update Jadhagam</label>
                                            <input type="file" accept="upload_jadhagam/*" name="upload_jadhagam" class="form-control"
                                                id="jadhagamUpload">
                                            <input type="hidden" name="current_image"
                                                value="<?= $profileData->upload_jadhagam ?>">
                                            <div class="flex justify-center pt-3">
                                                <img loading="lazy"
                                                    src="<?= base_url("uploads/jadhagam/$profileData->upload_jadhagam") ?>"
                                                    alt="">
                                            </div>

                                            <!-- Error message for image size -->
                                            <small id="imageError" class="text-danger"></small>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Update Navamsam Kattam</label>
                                            <input type="file" accept="upload_navamsam_kattam/*" name="upload_navamsam_kattam" class="form-control"
                                                id="imageUpload">

                                            <!-- Hidden input to keep the current image -->
                                            <input type="hidden" name="current_image"
                                                value="<?= $profileData->upload_navamsam_kattam ?>">

                                            <!-- Display existing image -->
                                            <div class="flex justify-center pt-3">
                                                <img loading="lazy"
                                                    src="<?= base_url("uploads/navamsam/$profileData->upload_navamsam_kattam") ?>"
                                                    alt="">
                                            </div>

                                            <!-- Error message for image size -->
                                            <small id="imageError" class="text-danger"></small>
                                        </div>
                                        <script>
                                            document.getElementById('jadhagamUpload').addEventListener('change', function() {
                                                const file = this.files[0];
                                                const errorElement = document.getElementById('jadhagamError');
                                                errorElement.textContent = '';

                                                if (file && file.size > 3 * 1024 * 1024) { // 3MB
                                                    errorElement.textContent = 'Jadhagam file size exceeds the 3MB limit.';
                                                    this.value = '';
                                                }
                                            });

                                            document.getElementById('navamsamUpload').addEventListener('change', function() {
                                                const file = this.files[0];
                                                const errorElement = document.getElementById('navamsamError');
                                                errorElement.textContent = '';

                                                if (file && file.size > 3 * 1024 * 1024) { // 3MB
                                                    errorElement.textContent = 'Navamsam file size exceeds the 3MB limit.';
                                                    this.value = '';
                                                }
                                            });
                                        </script>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Church Attendance (for Christians)</label>
                                            <input name="church_attendance" class="form-control <?= validation_show_error('church_attendance') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('church_attendance', $profileData->church_attendance ?? '')) ?>" type="text"
                                                placeholder="Enter your church attendance" />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Namaz Frequency (for Muslims)</label>
                                            <input name="namaz_frequency" class="form-control <?= validation_show_error('namaz_frequency') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('namaz_frequency', $profileData->namaz_frequency ?? '')) ?>" type="text"
                                                placeholder="Enter your namaz frequency " />
                                        </div>
                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-white">Education & Occupation</h1>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Education <span class="text-danger">*</span></label>
                                            <?= form_dropdown(
                                                'education',
                                                $Options['education'],
                                                old('education', isset($profileData->education) ? $profileData->education : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Education Detail <span class="text-danger">*</span></label>
                                            <input name="education_detail" required class="form-control <?= validation_show_error('education_detail') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('education_detail', $profileData->education_detail ?? '')) ?>" type="text"
                                                placeholder="Enter your education detail" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Employed In <span class="text-danger">*</span></label>
                                            <?= form_dropdown(
                                                'employed_in',
                                                $Options['employed_in'],
                                                old('employed_in', isset($profileData->employed_in) ? $profileData->employed_in : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Occupation</label>
                                            <input name="occupation" class="form-control <?= validation_show_error('occupation') ? 'is-invalid' : '' ?>"
                                                value="<?= old('occupation') ?> <?= esc(old('occupation', $profileData->occupation ?? '')) ?>" type="text"
                                                placeholder="Enter your occupation" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Company / Business Name</label>
                                            <input name="company_business" class="form-control <?= validation_show_error('company_business') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('company_business', $profileData->company_business ?? '')) ?>" type="text"
                                                placeholder="Enter your company/business" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Annual Income </label>
                                            <input name="annual_income" class="form-control <?= validation_show_error('annual_income') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('annual_income', $profileData->annual_income ?? '')) ?>" type="text"
                                                placeholder="Enter your annual income" />
                                        </div>
                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-white">Family Details</h1>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Father Name <span class="text-danger">*</span></label>
                                            <input name="fathername" id="fathername"
                                                class="form-control <?= validation_show_error('fathername') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('fathername', $profileData->fathername ?? '')) ?>"
                                                type="text" placeholder="Enter your fathername" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Father Occupation </label>
                                            <input name="fatheroccupation"
                                                class="form-control <?= validation_show_error('fatheroccupation') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('fatheroccupation', $profileData->fatheroccupation ?? '')) ?>"
                                                value="<?= old('fatheroccupation') ?>" type="text"
                                                placeholder=" Enter your father occupation " />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Mother Name <span class="text-danger">*</span></label>
                                            <input name="mothername" id="mothername"
                                                class="form-control <?= validation_show_error('mothername') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('mothername', $profileData->mothername ?? '')) ?>"
                                                type="text" placeholder="Enter your mothername" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Mother Occupation</label>
                                            <input name="motheroccupation"
                                                class="form-control <?= validation_show_error('motheroccupation') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('motheroccupation', $profileData->motheroccupation ?? '')) ?>"
                                                value="<?= old('motheroccupation') ?>" type="text"
                                                placeholder="Enter your  mother occupation " />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Number of Brothers <span class="text-danger">*</span></label>
                                            <?= validation_show_error('number_of_brothers', 'display-error') ?>
                                            <input name="number_of_brothers" required class="form-control <?= validation_show_error('fathenumber_of_brothersr') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('number_of_brothers', $profileData->number_of_brothers ?? '')) ?>" type="text"
                                                placeholder="Enter your number of brothers" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Number of Brothers Married <span class="text-danger">*</span></label>
                                            <?= validation_show_error('number_of_brothers_married', 'display-error') ?>
                                            <input name="number_of_brothers_married" required class="form-control <?= validation_show_error('fathenumber_of_brothersr') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('number_of_brothers_married', $profileData->number_of_brothers_married ?? '')) ?>" type="text"
                                                placeholder="Enter your number of brothers married" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Number of Sisters <span class="text-danger">*</span></label>
                                            <?= validation_show_error('number_of_sisters', 'display-error') ?>
                                            <input name="number_of_sisters" required class="form-control <?= validation_show_error('number_of_sisters') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('number_of_sisters', $profileData->number_of_sisters ?? '')) ?>" type="text"
                                                placeholder="Enter your number of sisters" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Number of Sisters Married <span class="text-danger">*</span></label>
                                            <?= validation_show_error('number_of_sisters_married', 'display-error') ?>
                                            <input name="number_of_sisters_married" required class="form-control <?= validation_show_error('number_of_sisters_married') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('number_of_sisters_married', $profileData->number_of_sisters_married ?? '')) ?>" type="text"
                                                placeholder="Enter your number of sisters married" />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Select Your Family Type:<span class="text-danger"></span></label>
                                            <?= form_dropdown(
                                                'familytype',
                                                $Options['familytype'],
                                                old('familytype', isset($profileData->familytype) ? $profileData->familytype : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-white">Location Details</h1>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Country <span class="text-danger">*</span></label>
                                            <?= form_dropdown(
                                                'country',
                                                $Options['country'],
                                                old('country', isset($profileData->country) ? $profileData->country : ''),
                                                ' class="form-select form-control"'
                                            ); ?>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">State <span class="text-danger">*</span></label>
                                            <input name="state" id="state"
                                                class="form-control <?= validation_show_error('state') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('state', $profileData->state ?? '')) ?>"
                                                type="text" placeholder="Enter your state" />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">City <span class="text-danger">*</span></label>
                                            <input name="city" id="city"
                                                class="form-control <?= validation_show_error('city') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('city', $profileData->city ?? '')) ?>"
                                                type="text" placeholder="Enter your city" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Citizenship <span class="text-danger">*</span></label>
                                            <input name="citizenship" id="citizenship" required class="form-control <?= validation_show_error('citizenship') ? 'is-invalid' : '' ?>"
                                                value="<?= esc(old('citizenship', $profileData->citizenship ?? '')) ?> " type="text"
                                                placeholder="Enter your citizenship" />
                                        </div>
                                        <div class="col-md-12 col-12 form-group">
                                            <label class="lb">Address <span class="text-danger">*</span></label>
                                            <textarea name="address" class="form-control"
                                                placeholder="Enter your address"><?= old('address', isset($profileData->address) ? esc($profileData->address) : '') ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn-primary mb-5 px-5 py-3 text-white fw-bold">Update your Profile</button>
                                </div>
                                <?= csrf_field() ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>


<div class="modal fade Sucess " id="sendupdatepop">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body seninter">
                <div>
                    <h1 class="text-center">Aewsome!</h1>

                    <h4 class="text-center">You Have Sucessfully Updated Your Profile</h4>
                </div>
            </div>
            <div class="modal-footer">
                <a href="myprofile.php" class="button btn btn-primary ">View Profile</a>

                <button type="button" class="close btn btn-outline-danger" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>