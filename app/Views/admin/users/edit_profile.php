<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>
<link rel="stylesheet" type="text/css" media="screen" href="<?= base_url("admin/assets/css/simple-datatables.css") ?>" />
<script src="<?= base_url("admin/assets/js/simple-datatables.js") ?>"></script>
<script src="<?= base_url("admin/assets/js/init-datatables.js") ?>"></script>
<style>
    .tab-md-normal {
        white-space: normal;
        overflow: hidden;
        max-width: 600px !important;
    }
</style>
<link rel="stylesheet" type="text/css" media="screen" href="<?= base_url("admin/assets/css/select2.css") ?>" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<form action="<?= base_url("admin/management/update_profile") ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $profile->id ?>">
    <input type="hidden" name="user_id" value="<?= $profile->user_id ?>">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-7 mb-4">
        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
            <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Profile Picture</h3>
            </div>
            <div class="table-responsive">
                <img src="<?= base_url('uploads/profiles/' . ($profile->image ?? 'default-image.jpg')) ?>" class="rounded-xl">
                <input type="file" name="image" class="form-input mt-4">
            </div>
        </div>
        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
            <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Profile Details</h3>
            </div>
            <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <p class="text-base font-medium">ID :</p>
                <input type="text" name="matrimony_id" class="form-input" value="<?= esc($profile->matrimony_id) ?>">

                <p class="text-base font-medium">First Name :</p>
                <input type="text" name="first_name" class="form-input" value="<?= esc($profile->first_name) ?>">

                <p class="text-base font-medium">Last Name :</p>
                <input type="text" name="last_name" class="form-input" value="<?= esc($profile->last_name) ?>">

                <p class="text-base font-medium">Father's Name :</p>
                <input type="text" name="fathername" class="form-input" value="<?= esc($profile->fathername) ?>">

                <p class="text-base font-medium">Mother's Name :</p>
                <input type="text" name="mothername" class="form-input" value="<?= esc($profile->mothername) ?>">

                <p class="text-base font-medium">Email ID :</p>
                <input type="email" name="email" class="form-input" value="<?= esc($profile->email ?? $user['email']) ?>">

                <p class="text-base font-medium">Mobile :</p>
                <input type="text" name="mobileno" class="form-input" value="<?= esc($profile->mobileno ?? $user['telephone']) ?>">

                <p class="text-base font-medium">Religion :</p>
                <input type="text" name="religion" class="form-input" value="<?= esc($profile->religion ?? $user['religion']) ?>">

                <p class="text-base font-medium">Gender :</p>
                <input type="text" name="gender" class="form-input" value="<?= esc($user['gender']) ?>" readonly>

                <p class="text-base font-medium">Marital Status :</p>
                <input type="text" name="materialstatus" class="form-input" value="<?= esc($profile->materialstatus) ?>">

                <p class="text-base font-medium">DOB :</p>
                <input type="date" name="dob" class="form-input" value="<?= esc($profile->dob ?? $user['dob']) ?>">

                <p class="text-base font-medium">Age :</p>
                <input type="number" name="age" class="form-input" value="<?= esc($profile->age) ?>">

                <p class="text-base font-medium">Family Type :</p>
                <input type="text" name="familytype" class="form-input" value="<?= esc($profile->familytype) ?>">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-7 mt-5">
        <div class="border border-black/10 dark:border-white/10 p-5 rounded-md">
            <div class="mb-4">
                <p class="text-lg font-semibold">Profile</p>
            </div>
            <div x-data="{activebarwithunderline:'profile'}">
                <ul class="text-lg text-center text-black/50 dark:text-white/50 divide-x shadow dark:shadow-white/10 divide-black/20 dark:divide-white/10 rounded-lg sm:flex w-full">
                    <li class="w-full">
                        <a href="javaScript:;" @click="activebarwithunderline = 'profile'" :class="activebarwithunderline === 'profile' ? 'text-white bg-indigo-300 dark:text-black dark:bg-white ' : 'text-black/40 bg-transparent hover:text-white hover:bg-black dark:text-white/40 dark:hover:text-black dark:hover:bg-white'" class="inline-flex w-full justify-center p-4 ">
                            Religion Details
                        </a>
                    </li>
                    <li class="w-full">
                        <a href="javaScript:;" @click="activebarwithunderline = 'astro'" :class="activebarwithunderline === 'astro' ? 'text-white bg-indigo-300 dark:text-black ' : 'text-black/40 bg-transparent hover:text-white hover:bg-black dark:text-white/40 dark:hover:text-black dark:hover:bg-white'" class="inline-flex w-full justify-center p-4 ">
                            Education & Occupation
                        </a>
                    </li>
                    <li class="w-full">
                        <a href="javaScript:;" @click="activebarwithunderline = 'settings'" :class="activebarwithunderline === 'settings' ? 'text-white bg-indigo-300 dark:text-black ' : 'text-black/40 bg-transparent hover:text-white hover:bg-black dark:text-white/40 dark:hover:text-black dark:hover:bg-white'" class="inline-flex w-full justify-center p-4 ">
                            Family Details
                        </a>
                    </li>
                    <li class="w-full">
                        <a href="javaScript:;" @click="activebarwithunderline = 'contacts'" :class="activebarwithunderline === 'contacts' ? 'text-white bg-indigo-300 dark:text-black ' : 'text-black/40 bg-transparent hover:text-white hover:bg-black dark:text-white/40 dark:hover:text-black dark:hover:bg-white'" class="inline-flex w-full justify-center p-4 ">
                            Location Details
                        </a>
                    </li>
                </ul>
                <div class="tab-content mt-3 text-[13px] mt-4">
                    <div x-show="activebarwithunderline === 'profile'" class="mt-4">
                        <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <p class="font-medium text-base text-black/40 dark:text-white/40">Religion</p>
                            <input type="text" name="religion" class="form-input" value="<?= esc($profile->religion ?? $user['religion']) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Caste</p>
                            <input type="text" name="cast" class="form-input" value="<?= esc($profile->cast) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Sub Cast/Others</p>
                            <input type="text" name="sub_caste" class="form-input" value="<?= esc($profile->sub_caste) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Gowthram</p>
                            <input type="text" name="gowthram" class="form-input" value="<?= esc($profile->gowthram) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Star</p>
                            <input type="text" name="nachatiram" class="form-input" value="<?= esc($profile->nachatiram) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Rasi</p>
                            <input type="text" name="rasi" class="form-input" value="<?= esc($profile->rasi) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Church Attendance</p>
                            <input type="text" name="church_attendance" class="form-input" value="<?= esc($profile->church_attendance) ?>">
                            
                            <p class="font-medium text-base text-black/40 dark:text-white/40">Namaz Frequency</p>
                            <input type="text" name="namaz_frequency" class="form-input" value="<?= esc($profile->namaz_frequency) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Upload Jadhagam</p>
                            <input type="file" name="upload_jadhagam" class="form-input">
                            <img src="<?= base_url('uploads/jadhagam/' . ($profile->upload_jadhagam ?? 'default-image.jpg')) ?>" class="rounded-xl w-24">
                            
                            <p class="font-medium text-base text-black/40 dark:text-white/40">Upload Navamsam Kattam</p>
                            <input type="file" name="upload_navamsam_kattam" class="form-input">
                            <img src="<?= base_url('uploads/navamsam/' . ($profile->upload_navamsam_kattam ?? 'default-image.jpg')) ?>" class="rounded-xl w-24">

                        </div>
                    </div>
                    <div x-show="activebarwithunderline === 'astro'" class="mt-4">
                        <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <p class="font-medium text-base text-black/40 dark:text-white/40">Education</p>
                            <input type="text" name="education" class="form-input" value="<?= esc($profile->education) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Education Detail</p>
                            <input type="text" name="education_detail" class="form-input" value="<?= esc($profile->education_detail) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Employed In</p>
                            <input type="text" name="employed_in" class="form-input" value="<?= esc($profile->employed_in) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Occupation</p>
                            <input type="text" name="occupation" class="form-input" value="<?= esc($profile->occupation) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Company / Business Name</p>
                            <input type="text" name="company_business" class="form-input" value="<?= esc($profile->company_business) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Annual Income</p>
                            <input type="text" name="annual_income" class="form-input" value="<?= esc($profile->annual_income) ?>">
                        </div>
                    </div>
                    <div x-show="activebarwithunderline === 'settings'" class="mt-4">
                        <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <p class="font-medium text-base text-black/40 dark:text-white/40">Father's Name</p>
                            <input type="text" name="fathername" class="form-input" value="<?= esc($profile->fathername) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Father's Occupation</p>
                            <input type="text" name="fatheroccupation" class="form-input" value="<?= esc($profile->fatheroccupation) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Mother's Name</p>
                            <input type="text" name="mothername" class="form-input" value="<?= esc($profile->mothername) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Mother's Occupation</p>
                            <input type="text" name="motheroccupation" class="form-input" value="<?= esc($profile->motheroccupation) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Number of Brothers</p>
                            <input type="number" name="number_of_brothers" class="form-input" value="<?= esc($profile->number_of_brothers) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Number of Sisters</p>
                            <input type="number" name="number_of_sisters" class="form-input" value="<?= esc($profile->number_of_sisters) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Family Type</p>
                            <input type="text" name="familytype" class="form-input" value="<?= esc($profile->familytype) ?>">
                        </div>
                    </div>
                    <div x-show="activebarwithunderline === 'contacts'" class="mt-4">
                        <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <p class="font-medium text-base text-black/40 dark:text-white/40">Address</p>
                            <input type="text" name="address" class="form-input" value="<?= esc($profile->address) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">City</p>
                            <input type="text" name="city" class="form-input" value="<?= esc($profile->city) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">State</p>
                            <input type="text" name="state" class="form-input" value="<?= esc($profile->state) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Country</p>
                            <input type="text" name="country" class="form-input" value="<?= esc($profile->country) ?>">

                            <p class="font-medium text-base text-black/40 dark:text-white/40">Citizenship</p>
                            <input type="text" name="citizenship" class="form-input" value="<?= esc($profile->citizenship) ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end items-center mt-8 gap-4">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="<?= base_url('admin/management/profile/' . $profile->user_id) ?>" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?= $this->endSection() ?>