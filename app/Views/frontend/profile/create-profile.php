<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>
    input::placeholder {
        color: #ffffffa3 !important;
        /* Replace with your desired color */
        opacity: 1;
        /* Optional: ensures color is not faded in some browsers */
    }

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

    label.lb {
        color: #fff !important;
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="pro-edit-update">
        <div class="container">
            <div class="row">
                <div class="inn ">
                    <div class="rhs" style="margin-top: 120px;">
                        <h2 class="pb-md-5 pb-4" style="color: rgb(246 175 4);"><span style="color: rgb(246 175 4);"> Welcome Let's create your profile!</span></h2>
                        <div class="form-login">
                            <form id="myForm" method="post" action="<?= base_url('forms/public/createprofile') ?>"
                                enctype="multipart/form-data">
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-light">Personal Details</h1>
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">First Name <span class="text-danger">*</span></label>
                                                <?= validation_show_error('first_name', 'display-error') ?>
                                                <input name="first_name" required class="form-control"
                                                    value="<?= old('first_name') ?>" type="text"
                                                    placeholder="Enter your name" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Last Name <span class="text-danger">*</span></label>
                                                <?= validation_show_error('last_name', 'display-error') ?>
                                                <input name="last_name" required class="form-control"
                                                    value="<?= old('last_name') ?>" type="text"
                                                    placeholder="Enter your last name" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">E-mail ID <span class="text-danger">*</span></label>
                                                <input name="email" required class="form-control"
                                                    value="<?= old('email') ?>" type="text"
                                                    placeholder="Enter your email ID" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Mobile Number <span class="text-danger">*</span></label>
                                                <?= validation_show_error('mobileno', 'display-error') ?>
                                                <input name="mobileno" required class="form-control"
                                                    value="<?= old('mobileno') ?>" type="number"
                                                    placeholder="Enter your mobile number" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Gender <span class="text-danger">*</span></label>
                                                <?= form_dropdown('gender', $Options['gender'], old('gender'), ' required class="form-select form-control"'); ?>
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Date of Birth <span class="text-danger">*</span></label>
                                                <input name="dob" id="dob" required class="form-control"
                                                    value="<?= old('dob') ?>" type="date"
                                                    placeholder="Select your date of birth" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Age <span class="text-danger">*</span></label>
                                                <input name="age" id="age" readonly class="form-control"
                                                    value="<?= old('age') ?>" type="text"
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
                                                <label class="lb">Marital status <span class="text-danger">*</span></label>
                                                <?= form_dropdown('materialstatus', $Options['materialstatus'], old('materialstatus'), ' required class="form-select form-control"'); ?>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Height <span class="text-danger">*</span></label>
                                                <div class="row">
                                                    <div class="col-md-6 col-6">
                                                        <?= form_dropdown('feet', $Options['feet'], old('feet'), 'required  class="form-select form-control"'); ?>
                                                    </div>
                                                    <div class="col-md-6 col-6">
                                                        <?= form_dropdown('cm', $Options['cm'], old('cm'), 'required  class="form-select form-control"'); ?>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Weight <span class="text-danger">*</span></label>
                                                <input name="weight" class="form-control"
                                                    value="<?= old('weight') ?>" type="text" required
                                                    placeholder="Enter your weight" />
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Blood Group <span class="text-danger">*</span></label>
                                                <input name="bloodgroup" class="form-control"
                                                    value="<?= old('bloodgroup') ?>" type="text" required
                                                    placeholder="Enter your blood group" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb" for="skincolor">Select Your Skin Color <span class="text-danger">*</span></label>
                                                <?= form_dropdown('skincolor', $Options['skincolor'], old('skincolor'), ' required class="form-select form-control"'); ?>

                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Mother Tongue <span class="text-danger">*</span></label>
                                                <input name="mothertongue" required class="form-control"
                                                    value="<?= old('mothertongue') ?>" type="text"
                                                    placeholder="Enter your mother tongue" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb" for="assets">Select Your Assets <span class="text-danger">*</span></label>
                                                <?= form_dropdown('asset', $Options['asset'], old('asset'), ' required class="form-select form-control"'); ?>

                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb" for="asset_details">Provide More Details (Optional) <span class="text-danger">*</span></label>
                                                <input type="text" id="asset_details" name="assetdetail" value="<?= old('assetdetail') ?>" required
                                                    placeholder="E.g., House in Chennai, 2 cars, etc."
                                                    class="form-input form-control">

                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Physical Status <span class="text-danger">*</span></label>
                                                <?= form_dropdown('physcial_status', $Options['physcial_status'], old('physcial_status'), ' required class="form-select form-control"'); ?>
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Upload image <span
                                                        class="text-danger">*</span></label>

                                                <!-- Show image validation error (size exceeds 3MB) -->
                                                <?php if (session()->getFlashdata('error_image')): ?>
                                                    <div class="text-danger">
                                                        <?= session()->getFlashdata('error_image'); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Existing validation logic -->
                                                <?= validation_show_error('image', 'display-error') ?>

                                                <!-- Image input -->
                                                <input type="file" accept="image/*" required name="image"
                                                    class="form-input form-control">
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Upload second image </label>

                                                <!-- Show image validation error (size exceeds 3MB) -->
                                                <?php if (session()->getFlashdata('error_secimage')): ?>
                                                    <div class="text-danger">
                                                        <?= session()->getFlashdata('error_secimage'); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Existing validation logic -->
                                                <?= validation_show_error('upload_secimage', 'display-error') ?>

                                                <!-- Image input -->
                                                <input type="file" accept="upload_secimage/*" name="upload_secimage"
                                                    class="form-input form-control">
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Upload third image </label>

                                                <!-- Show image validation error (size exceeds 3MB) -->
                                                <?php if (session()->getFlashdata('error_thirdimage')): ?>
                                                    <div class="text-danger">
                                                        <?= session()->getFlashdata('error_thirdimage'); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Existing validation logic -->
                                                <?= validation_show_error('upload_thirdimage', 'error_thirdimage') ?>

                                                <!-- Image input -->
                                                <input type="file" accept="upload_thirdimage/*" name="upload_thirdimage"
                                                    class="form-input form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-light">Religion Details</h1>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Religion <span class="text-danger">*</span></label>
                                            <?= form_dropdown('religion', $Options['religion'], old('religion'), ' requied class="form-select form-control"'); ?>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Community <span class="text-danger">*</span></label>
                                            <?= form_dropdown('community', $Options['community'], old('community'), ' required class="form-select form-control"'); ?>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Caste</label>
                                            <?= form_dropdown('cast', $Options['cast'], old('cast'), '   class="form-select form-control"'); ?>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Sub Cast/Others</label>
                                            <input name="sub_caste" class="form-control"
                                                value="<?= old('sub_caste') ?>" type="text"
                                                placeholder="Enter your sub_caste" />

                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Gowthram</label>
                                            <input name="gowthram" class="form-control"
                                                value="<?= old('gowthram') ?>" type="text"
                                                placeholder="Enter your gowthram" />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Rasi</label>
                                            <?= form_dropdown('rasi', $Options['rasi'], old('rasi'), '  class="form-select form-control"'); ?>
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Upload Jadhagam </label>

                                            <!-- Show image validation error (size exceeds 3MB) -->
                                            <?php if (session()->getFlashdata('error_jadhagam')): ?>
                                                <div class="text-danger">
                                                    <?= session()->getFlashdata('error_jadhagam'); ?>
                                                </div>
                                            <?php endif; ?>

                                            <!-- Existing validation logic -->
                                            <?= validation_show_error('upload_jadhagam', 'display-error') ?>

                                            <!-- Image input -->
                                            <input type="file" accept="upload_jadhagam/*" name="upload_jadhagam"
                                                class="form-input form-control">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Nachatiram </label>
                                            <input name="nachatiram" class="form-control"
                                                value="<?= old('nachatiram') ?>" type="text"
                                                placeholder="Enter your nachatiram" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Upload Navamsam</label>

                                            <!-- Show image validation error (size exceeds 3MB) -->
                                            <?php if (session()->getFlashdata('error_navamsam')): ?>
                                                <div class="text-danger">
                                                    <?= session()->getFlashdata('error_navamsam'); ?>
                                                </div>
                                            <?php endif; ?>

                                            <!-- Existing validation logic -->
                                            <?= validation_show_error('upload_navamsam_kattam', 'error_navamsam') ?>

                                            <!-- Image input -->
                                            <input type="file" accept="upload_navamsam_kattam/*" name="upload_navamsam_kattam"
                                                class="form-input form-control">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Church Attendance (for Christians)</label>
                                            <?= validation_show_error('church_attendance', 'display-error') ?>
                                            <input name="church_attendance" class="form-control"
                                                value="<?= old('church_attendance') ?>" type="text"
                                                placeholder="Enter your church attendance" />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Namaz Frequency (for Muslims)</label>
                                            <?= validation_show_error('namaz_frequency', 'display-error') ?>
                                            <input name="namaz_frequency" class="form-control"
                                                value="<?= old('namaz_frequency') ?>" type="text"
                                                placeholder="Enter your namaz frequency " />
                                        </div>

                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-light">Education & Occupation</h1>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="lb">Education <span class="text-danger">*</span></label>
                                            <?= form_dropdown('education', $Options['education'], old('education'), ' required class="form-select form-control"'); ?>
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Education Detail <span class="text-danger">*</span></label>
                                            <?= validation_show_error('education_detail', 'display-error') ?>
                                            <input name="education_detail" required class="form-control"
                                                value="<?= old('education_detail') ?>" type="text"
                                                placeholder="Enter your education detail" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Employed In <span class="text-danger">*</span></label>
                                            <?= form_dropdown('employed_in', $Options['employed_in'], old('employed_in'), ' required class="form-select form-control"'); ?>
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Occupation</label>
                                            <?= validation_show_error('occupation', 'display-error') ?>
                                            <input name="occupation" class="form-control"
                                                value="<?= old('occupation') ?>" type="text"
                                                placeholder="Enter your occupation" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Company / Business Name</label>
                                            <?= validation_show_error('company_business', 'display-error') ?>
                                            <input name="company_business" class="form-control"
                                                value="<?= old('company_business') ?>" type="text"
                                                placeholder="Enter your company/business" />
                                        </div>
                                        <div class="col-md-6 col-12 form-group">
                                            <label class="lb">Annual Income </label>
                                            <?= validation_show_error('annual_income', 'display-error') ?>
                                            <input name="annual_income" class="form-control"
                                                value="<?= old('annual_income') ?>" type="text"
                                                placeholder="Enter your annual income" />
                                        </div>
                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-light">Family Details</h1>
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Father Name <span class="text-danger">*</span></label>
                                                <?= validation_show_error('fathername', 'display-error') ?>
                                                <input name="fathername" required class="form-control"
                                                    value="<?= old('fathername') ?>" type="text"
                                                    placeholder="Enter your father name" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Father Occupation </label>
                                                <?= validation_show_error('fatheroccupation', 'display-error') ?>
                                                <input name="fatheroccupation" class="form-control"
                                                    value="<?= old('fatheroccupation') ?>" type="text"
                                                    placeholder=" Enter your father occupation " />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Mother Name <span class="text-danger">*</span></label>
                                                <?= validation_show_error('mothername', 'display-error') ?>
                                                <input name="mothername" required class="form-control"
                                                    value="<?= old('mothername') ?>" type="text"
                                                    placeholder="Enter your mother name" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Mother Occupation </label>
                                                <?= validation_show_error('motheroccupation', 'display-error') ?>
                                                <input name="motheroccupation" class="form-control"
                                                    value="<?= old('mother occupation') ?>" type="text"
                                                    placeholder="Enter your mother occupation " />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Number of Brothers <span class="text-danger">*</span></label>
                                                <?= validation_show_error('number_of_brothers', 'display-error') ?>
                                                <input name="number_of_brothers" required class="form-control"
                                                    value="<?= old('number_of_brothers') ?>" type="text"
                                                    placeholder="Enter your number of brothers" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Number of Brothers Married <span class="text-danger">*</span></label>
                                                <?= validation_show_error('number_of_brothers_married', 'display-error') ?>
                                                <input name="number_of_brothers_married" required class="form-control"
                                                    value="<?= old('number_of_brothers_married') ?>" type="text"
                                                    placeholder="Enter your number of brothers married" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Number of Sisters <span class="text-danger">*</span></label>
                                                <?= validation_show_error('number_of_sisters', 'display-error') ?>
                                                <input name="number_of_sisters" required class="form-control"
                                                    value="<?= old('number_of_sisters') ?>" type="text"
                                                    placeholder="Enter your number of sisters" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Number of Sisters Married <span class="text-danger">*</span></label>
                                                <?= validation_show_error('number_of_sisters_married', 'display-error') ?>
                                                <input name="number_of_sisters_married" required class="form-control"
                                                    value="<?= old('number_of_sisters_married') ?>" type="text"
                                                    placeholder="Enter your number of sisters married" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb" for="family_type">Select Your Family Type <span class="text-danger">*</span></label>
                                                <?= form_dropdown('familytype', $Options['familytype'], old('familytype'), ' required class="form-select form-control"'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="edit-pro-parti">
                                    <div class="form-tit">
                                        <h1 class="text-light">Location Details</h1>
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label class="lb">Country <span class="text-danger">*</span></label>
                                                <?= form_dropdown('country', $Options['country'], old('country'), ' required class="form-select form-control"'); ?>
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">State <span class="text-danger">*</span></label>
                                                <input name="state" required class="form-control"
                                                    value="<?= old('state') ?>" type="text"
                                                    placeholder="Enter your state" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">City <span class="text-danger">*</span></label>
                                                <input name="city" required class="form-control"
                                                    value="<?= old('city') ?>" type="text"
                                                    placeholder="Enter your city" />
                                            </div>
                                            <div class="col-md-6 col-12 form-group">
                                                <label class="lb">Citizenship <span class="text-danger">*</span></label>
                                                <input name="citizenship" required class="form-control"
                                                    value="<?= old('citizenship') ?>" type="text"
                                                    placeholder="Enter your citizenship" />
                                            </div>
                                            <div class="col-md-12 col-12 form-group">
                                                <label class="lb">Address <span class="text-danger">*</span></label>
                                                <textarea name="address" class="form-control"
                                                    placeholder="Enter your address"><?= old('address') ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn-primary mb-5 px-5 py-3 text-white fw-bold">Create your
                                        Profile
                                    </button>
                                </div>
                                <?= csrf_field() ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade Sucess " id="sendpop">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body seninter">
                <div>
                    <h1 class="text-center">Aewsome!</h1>
                    <h4 class="text-center">You Have Sucessfully Created Your Profile</h4>
                </div>
            </div>
            <div class="modal-footer">
                <a href="<?= base_url('/myprofile') ?>" class="button btn btn-primary ">View Profile</a>
                <button type="button" class="close btn btn-outline-danger" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>