<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>

<link rel="stylesheet" type="text/css" media="screen"
  href=" <?= base_url("admin/assets/css/simple-datatables.css") ?>" />
<script src="<?= base_url("admin/assets/js/simple-datatables.js") ?>"></script>
<script src="<?= base_url("admin/assets/js/init-datatables.js") ?>"></script>
<style>
  .tab-md-normal {
    white-space: normal;
    overflow: hidden;
    max-width: 600px !important;
  }

  .job-business {
    display: flex !important;
    gap: 100px !important;
    margin-top: 50px !important;
    padding-left: 10px !important;
  }

  .place-of-birth {
    margin-top: 50px !important;
    padding: 10px !important;
  }

  .btn {
    padding: 10px 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    cursor: pointer;
    background-color: #f3f3f3;
    transition: background-color 0.3s, color 0.3s;
  }



  .btn-secondary {
    background-color: #e9ecef;
    color: #000;
  }

  /* Change button color when selected */
  .btn:has(input[type="radio"]:checked) {
    background-color: rgb(3 8 72);
    color: white;
    border-color: rgb(3 8 72);
  }
</style>

<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/select2.css") ?>" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="mb-4">
  <form action="<?= base_url("admin/management/updatestatus") ?>" method="post" enctype="multipart/form-data"
    class="flex flex-col">
    <input type="hidden" name="id" value="<?= $profile->id ?>">
    <input type="hidden" name="user_id" value="<?= $profile->user_id ?>">

    <div class="relative py-4 px-5 rounded-lg border border-black/10">
      <div class="flex space-x-4">
        <label class="btn <?= $profile->visibility === 'Accepted' ? 'btn-primary' : 'btn-secondary' ?>">
          <input type="radio" name="visibility" value="Accepted" class="hidden" <?= $profile->visibility === 'Accepted' ? 'checked' : '' ?>>
          Accepted
        </label>
        <label class="btn <?= $profile->visibility === 'Pending' ? 'btn-primary' : 'btn-secondary' ?>">
          <input type="radio" name="visibility" value="Pending" class="hidden" <?= $profile->visibility === 'Pending' ? 'checked' : '' ?>>
          Pending
        </label>
        <label class="btn <?= $profile->visibility === 'Rejected' ? 'btn-primary' : 'btn-secondary' ?>">
          <input type="radio" name="visibility" value="Rejected" class="hidden" <?= $profile->visibility === 'Rejected' ? 'checked' : '' ?>>
          Rejected
        </label>
      </div>
    </div>
    <div class="flex justify-end items-center mt-8 gap-4">
      <button type="submit" class="btn btn-primary">Save</button>
    </div>
  </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-7 mb-4">
  <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
    <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
      <h3 class="text-lg font-semibold">Profile Picture</h3>
    </div>
    <div class="table-responsive">
      <img src="<?= base_url('uploads/profiles/' . ($profile->image ?? 'default-image.jpg')) ?>" class="rounded-xl"
        alt="Profile image">
    </div>
    <div class=" flex gap-3 mt-2">
      <?php if (!empty($profile->upload_secimage)): ?>
        <img src="<?= base_url('uploads/secimage/' . $profile->upload_secimage) ?>" class="rounded-xl"
          alt="Second image" width="50%"
          onerror="this.onerror=null;this.src='<?= base_url('uploads/secimage/default-image.jpg') ?>';">
      <?php endif; ?>
      <?php if (!empty($profile->upload_thirdimage)): ?>
        <img src="<?= base_url('uploads/thirdimage/' . $profile->upload_thirdimage) ?>" class="rounded-xl"
          alt="Third image" width="50%"
          onerror="this.onerror=null;this.src='<?= base_url('uploads/thirdimage/default-image.jpg') ?>';">
      <?php endif; ?>
    </div>
  </div>
  <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
    <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
      <h3 class="text-lg font-semibold">Profile Details</h3>
      <div class="flex gap-2">
        <a href="<?= base_url('admin/management/edit_profile/' . $profile->user_id) ?>" class="btn btn-primary">Edit Profile</a>
        <button id="downloadPdf" class="btn btn-primary flex items-center gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
          </svg>
          Download PDF
        </button>
      </div>
    </div>
    <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
      <p class="text-base font-medium">ID :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->matrimony_id) && !empty($profile->matrimony_id) ? esc($profile->matrimony_id) : '-' ?></p>

      <p class="text-base font-medium">Full Name :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->first_name) && !empty($profile->first_name) ? esc($profile->first_name) : '-' ?> <?= isset($profile->last_name) && !empty($profile->last_name) ? esc($profile->last_name) : '-' ?></p>

      <p class="text-base font-medium">Father's Name :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->fathername) && !empty($profile->fathername) ? esc($profile->fathername) : '-' ?></p>

      <p class="text-base font-medium">Mother's Name :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->mothername) && !empty($profile->mothername) ? esc($profile->mothername) : '-' ?></p>

      <p class="text-base font-medium">Email ID :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->email) && !empty($profile->email) ? esc($profile->email) : (isset($user['email']) && !empty($user['email']) ? esc($user['email']) : '-') ?></p>

      <p class="text-base font-medium">Mobile :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->mobileno) && !empty($profile->mobileno) ? esc($profile->mobileno) : (isset($user['telephone']) && !empty($user['telephone']) ? esc($user['telephone']) : '-') ?></p>

      <p class="text-base font-medium">Religion :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->religion) && !empty($profile->religion) ? esc($profile->religion) : (isset($user['religion']) && !empty($user['religion']) ? esc($user['religion']) : '-') ?></p>

      <p class="text-base font-medium">Gender :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->gender) && !empty($profile->gender) ? esc($profile->gender) : '-' ?></p>

      <p class="text-base font-medium">Marital Status :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->materialstatus) && !empty($profile->materialstatus) ? esc($profile->materialstatus) : '-' ?></p>

      <p class="text-base font-medium">DOB :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->dob) && !empty($profile->dob) ? esc($profile->dob) : (isset($user['dob']) && !empty($user['dob']) ? esc($user['dob']) : '-') ?></p>

      <p class="text-base font-medium">Age :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->age) && !empty($profile->age) ? esc($profile->age) : '-' ?></p>

      <p class="text-base font-medium">Community :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->community) && !empty($profile->community) ? esc($profile->community) : '-' ?></p>

      <p class="text-base font-medium">Family Type :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->familytype) && !empty($profile->familytype) ? esc($profile->familytype) : '-' ?></p>

      <p class="text-base font-medium">Status :</p>
      <p class="text-sm text-gray-700"><?= isset($profile->visibility) && !empty($profile->visibility) ? esc($profile->visibility) : '-' ?></p>
    </div>
  </div>
</div>
<div class="grid grid-cols-1  gap-7 mt-5">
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
          <div class="row job-business">
            <div class="col-6">
              <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 ">
                <tr>
                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Religion</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->religion) && !empty($profile->religion) ? esc($profile->religion) : (isset($user['religion']) && !empty($user['religion']) ? esc($user['religion']) : '-') ?></p>
                  </td>

                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Caste</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->cast) && !empty($profile->cast) ? esc($profile->cast) : '-' ?></p>
                  </td>

                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Sub Cast/Others</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->sub_caste) && !empty($profile->sub_caste) ? esc($profile->sub_caste) : '-' ?></p>
                  </td>

                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Gowthram</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->gowthram) && !empty($profile->gowthram) ? esc($profile->gowthram) : '-' ?></p>
                  </td>
                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Star</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->nachatiram) && !empty($profile->nachatiram) ? esc($profile->nachatiram) : '-' ?></p>
                  </td>
                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Upload jadhagam</p>
                  </td>
                  <td>
                    <img src="<?= base_url('uploads/jadhagam/' . ($profile->upload_jadhagam ?? 'default-image.jpg')) ?>" class="rounded-xl">
                  </td>
                </tr>
              </div>
            </div>
            <div class="col-6">
              <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 ">
                <tr>
                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Rasi</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->rasi) && !empty($profile->rasi) ? esc($profile->rasi) : '-' ?></p>
                  </td>
                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Church Attendance</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->church_attendance) && !empty($profile->church_attendance) ? esc($profile->church_attendance) : '-' ?></p>
                  </td>
                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Namaz Frequency</p>
                  </td>
                  <td>
                    <p class="font-medium text-base"><?= isset($profile->namaz_frequency) && !empty($profile->namaz_frequency) ? esc($profile->namaz_frequency) : '-' ?></p>
                  </td>
                  <td>
                    <p class="font-medium text-base text-black/40 dark:text-white/40">Upload navamsam kattam</p>
                  </td>
                  <td>
                    <img src="<?= base_url('uploads/navamsam/' . ($profile->upload_navamsam_kattam ?? 'default-image.jpg')) ?>" class="rounded-xl">
                  </td>
                </tr>
              </div>
            </div>
          </div>
        </div>
        <div x-show="activebarwithunderline === 'astro'" class="mt-4">
          <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 place-of-birth">
            <tr>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Education</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->education) && !empty($profile->education) ? esc($profile->education) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Education Detail</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->education_detail) && !empty($profile->education_detail) ? esc($profile->education_detail) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Employed In</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->employed_in) && !empty($profile->employed_in) ? esc($profile->employed_in) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Occupation</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->occupation) && !empty($profile->occupation) ? esc($profile->occupation) : '-' ?></p>
              </td>
              <td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Company / Business Name</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->company_business) && !empty($profile->company_business) ? esc($profile->company_business) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Annual Income</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->annual_income) && !empty($profile->caannual_incomest) ? esc($profile->cannual_incomeast) : '-' ?></p>
              </td>
            </tr>
          </div>
        </div>
        <div x-show="activebarwithunderline === 'settings'" class>
          <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 place-of-birth">
            <tr>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Father Name</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->fathername) && !empty($profile->fathername) ? esc($profile->fathername) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Father Occupation</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->fatheroccupation) && !empty($profile->fatheroccupation) ? esc($profile->fatheroccupation) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Mother Name</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->mothername) && !empty($profile->mothername) ? esc($profile->mothername) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Mother Occupation</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->motheroccupation) && !empty($profile->motheroccupation) ? esc($profile->motheroccupation) : '-' ?></p>
              </td>
              <td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Number of Brothers</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->number_of_brothers) && !empty($profile->number_of_brothers) ? esc($profile->number_of_brothers) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Number of Sisters</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->number_of_sisters) && !empty($profile->number_of_sisters) ? esc($profile->number_of_sisters) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Select Your Family Type</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->familytype) && !empty($profile->familytype) ? esc($profile->familytype) : '-' ?></p>
              </td>
            </tr>
          </div>
        </div>
        <div x-show="activebarwithunderline === 'contacts'" class>
          <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 place-of-birth">
            <tr>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Country</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->country) && !empty($profile->country) ? esc($profile->country) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">State</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->state) && !empty($profile->state) ? esc($profile->state) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">City</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->city) && !empty($profile->city) ? esc($profile->city) : '-' ?></p>
              </td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Citizenship</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->citizenship) && !empty($profile->citizenship) ? esc($profile->citizenship) : '-' ?></p>
              </td>
              <td>
              <td>
                <p class="font-medium text-base text-black/40 dark:text-white/40">Address</p>
              </td>
              <td>
                <p class="font-medium text-base"><?= isset($profile->address) && !empty($profile->address) ? esc($profile->address) : '-' ?></p>
              </td>

            </tr>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('footer') ?>
<!-- Include html2pdf library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
  // Function to add watermark to PDF
  function addWatermark(element) {
    // Create watermark element
    const watermark = document.createElement('div');
    watermark.textContent = 'Sky Thirumanam';
    watermark.style.position = 'fixed';
    watermark.style.top = '50%';
    watermark.style.left = '50%';
    watermark.style.transform = 'translate(-50%, -50%) rotate(-45deg)';
    watermark.style.opacity = '0.1';
    watermark.style.fontSize = '60px';
    watermark.style.fontWeight = 'bold';
    watermark.style.color = 'rgb(240, 240, 240)';
    watermark.style.pointerEvents = 'none';
    watermark.style.zIndex = '9999';
    watermark.style.userSelect = 'none';

    // Append watermark to the element
    const container = element.cloneNode(true);
    container.style.position = 'relative';
    container.appendChild(watermark);
    return container;
  }

  document.getElementById('downloadPdf').addEventListener('click', function() {
    // Create a clean container for the PDF content
    const pdfContainer = document.createElement('div');
    pdfContainer.style.padding = '20px';
    pdfContainer.style.fontFamily = 'Arial, sans-serif';
    pdfContainer.style.position = 'relative';
    pdfContainer.style.maxWidth = '800px';
    pdfContainer.style.margin = '0 auto';

    // Add header with logo and title
    const header = document.createElement('div');
    header.style.display = 'flex';
    header.style.justifyContent = 'space-between';
    header.style.alignItems = 'center';
    header.style.marginBottom = '20px';
    header.style.borderBottom = '2px solid #eee';
    header.style.paddingBottom = '10px';

    // Add logo (you can replace this with your actual logo)
    const logo = document.createElement('div');
    logo.innerHTML = '<h2 style="margin: 0; color: #333;">SKY THIRUMANAM</h2>';
    header.appendChild(logo);

    // Add title
    // const title = document.createElement('div');
    // title.innerHTML = '<h1 style="margin: 0; color: #333; text-align: right;">Profile Details</h1>';
    // header.appendChild(title);
    // pdfContainer.appendChild(header);

    // Add banner/hero image (show only the actual image - no overlay or text)
    const bannerDiv = document.createElement('div');
    bannerDiv.style.width = '100%';
    bannerDiv.style.height = '150px';
    bannerDiv.style.marginBottom = '20px';
    bannerDiv.style.borderRadius = '8px';
    bannerDiv.style.overflow = 'hidden';
    bannerDiv.style.position = 'relative';
    bannerDiv.style.display = 'flex';
    bannerDiv.style.alignItems = 'center';
    bannerDiv.style.justifyContent = 'center';

    // Banner image element (use actual filename with extension)
    const bannerImg = document.createElement('img');
    bannerImg.src = '<?= base_url("frontend/assets/images/sky-thirumanam.png") ?>'; // <-- ensure the correct extension (.jpg/.png)
    bannerImg.alt = 'Banner';
    bannerImg.style.width = '100%';
    bannerImg.style.height = '100%';
    bannerImg.style.objectFit = 'cover';
    bannerImg.style.display = 'block';

    bannerDiv.appendChild(bannerImg);

    pdfContainer.appendChild(bannerDiv);

    // Main content container
    const content = document.createElement('div');
    content.style.marginTop = '10px';

    // Create a table for the profile details
    const table = document.createElement('table');
    table.style.width = '100%';
    table.style.borderCollapse = 'collapse';
    table.style.marginBottom = '20px';

    // Helper function to create a table row with two columns
    function createTableRow(label, value, isHeader = false) {
      if (!value || value === '-' || value === ' ') return '';
      
      const row = document.createElement('tr');
      
      const labelCell = document.createElement('td');
      labelCell.textContent = label;
      labelCell.style.padding = '8px';
      labelCell.style.border = '1px solid #ddd';
      labelCell.style.width = '30%';
      labelCell.style.fontWeight = 'bold';
      labelCell.style.backgroundColor = isHeader ? '#f5f5f5' : 'transparent';
      
      const valueCell = document.createElement('td');
      valueCell.textContent = value;
      valueCell.style.padding = '8px';
      valueCell.style.border = '1px solid #ddd';
      valueCell.style.width = '70%';
      
      row.appendChild(labelCell);
      row.appendChild(valueCell);
      
      return row;
    }

    // Personal Information Section
    const personalInfoHeader = document.createElement('tr');
    personalInfoHeader.innerHTML = `
      <td colspan="2" style="background-color: #f5f5f5; padding: 10px; font-weight: bold; border: 1px solid #ddd;">
        Personal Information
      </td>
    `;
    table.appendChild(personalInfoHeader);

    // Add personal details
    const fullName = '<?= isset($profile->first_name) ? $profile->first_name : '' ?> <?= isset($profile->last_name) ? $profile->last_name : '' ?>'.trim();
    if (fullName.trim()) table.appendChild(createTableRow('Full Name', fullName));
    if ('<?= isset($profile->matrimony_id) ? $profile->matrimony_id : '' ?>' ) table.appendChild(createTableRow('Profile ID', '<?= $profile->matrimony_id ?>'));
    
    const dob = '<?= isset($profile->dob) ? $profile->dob : (isset($user['dob']) ? $user['dob'] : '') ?>';
    if (dob) table.appendChild(createTableRow('Date of Birth', dob));
    
    if ('<?= isset($profile->age) ? $profile->age : '' ?>' ) table.appendChild(createTableRow('Age', '<?= $profile->age ?>'));
    if ('<?= isset($profile->gender) ? $profile->gender : '' ?>' ) table.appendChild(createTableRow('Gender', '<?= $profile->gender ?>'));
    if ('<?= isset($profile->materialstatus) ? $profile->materialstatus : '' ?>' ) table.appendChild(createTableRow('Marital Status', '<?= $profile->materialstatus ?>'));

    // Contact Information Section
    const contactHeader = document.createElement('tr');
    contactHeader.innerHTML = `
      <td colspan="2" style="background-color: #f5f5f5; padding: 10px; font-weight: bold; border: 1px solid #ddd; margin-top: 15px;">
        Contact Information
      </td>
    `;
    table.appendChild(contactHeader);

    const mobile = '<?= isset($profile->mobileno) ? $profile->mobileno : (isset($user['telephone']) ? $user['telephone'] : '') ?>';
    if (mobile) table.appendChild(createTableRow('Mobile', mobile));
    
    const email = '<?= isset($profile->email) ? $profile->email : (isset($user['email']) ? $user['email'] : '') ?>';
    if (email) table.appendChild(createTableRow('Email', email));
    
    if ('<?= isset($profile->address) ? $profile->address : '' ?>' ) table.appendChild(createTableRow('Address', '<?= $profile->address ?>'));
    if ('<?= isset($profile->city) ? $profile->city : '' ?>' ) table.appendChild(createTableRow('City', '<?= $profile->city ?>'));
    if ('<?= isset($profile->state) ? $profile->state : '' ?>' ) table.appendChild(createTableRow('State', '<?= $profile->state ?>'));
    if ('<?= isset($profile->country) ? $profile->country : '' ?>' ) table.appendChild(createTableRow('Country', '<?= $profile->country ?>'));

    // Religious Information Section
    const religiousHeader = document.createElement('tr');
    religiousHeader.innerHTML = `
      <td colspan="2" style="background-color: #f5f5f5; padding: 10px; font-weight: bold; border: 1px solid #ddd; margin-top: 15px;">
        Religious Information
      </td>
    `;
    table.appendChild(religiousHeader);

    const religion = '<?= isset($profile->religion) ? $profile->religion : (isset($user['religion']) ? $user['religion'] : '') ?>';
    if (religion) table.appendChild(createTableRow('Religion', religion));
    
    if ('<?= isset($profile->cast) ? $profile->cast : '' ?>' ) table.appendChild(createTableRow('Caste', '<?= $profile->cast ?>'));
    if ('<?= isset($profile->sub_caste) ? $profile->sub_caste : '' ?>' ) table.appendChild(createTableRow('Sub Caste', '<?= $profile->sub_caste ?>'));
    if ('<?= isset($profile->rasi) ? $profile->rasi : '' ?>' ) table.appendChild(createTableRow('Rasi', '<?= $profile->rasi ?>'));
    if ('<?= isset($profile->nachatiram) ? $profile->nachatiram : '' ?>' ) table.appendChild(createTableRow('Nachatiram', '<?= $profile->nachatiram ?>'));
    if ('<?= isset($profile->gowthram) ? $profile->gowthram : '' ?>' ) table.appendChild(createTableRow('Gowthram', '<?= $profile->gowthram ?>'));
    if ('<?= isset($profile->namaz_frequency) ? $profile->namaz_frequency : '' ?>' ) table.appendChild(createTableRow('Namaz Frequency', '<?= $profile->namaz_frequency ?>'));
    if ('<?= isset($profile->church_attendance) ? $profile->church_attendance : '' ?>' ) table.appendChild(createTableRow('Church Attendance', '<?= $profile->church_attendance ?>'));

    // Professional Information Section
    const professionalHeader = document.createElement('tr');
    professionalHeader.innerHTML = `
      <td colspan="2" style="background-color: #f5f5f5; padding: 10px; font-weight: bold; border: 1px solid #ddd; margin-top: 15px;">
        Professional Information
      </td>
    `;
    table.appendChild(professionalHeader);

    if ('<?= isset($profile->education) ? $profile->education : '' ?>' ) table.appendChild(createTableRow('Education', '<?= $profile->education ?>'));
    if ('<?= isset($profile->occupation) ? $profile->occupation : '' ?>' ) table.appendChild(createTableRow('Occupation', '<?= $profile->occupation ?>'));
    if ('<?= isset($profile->company_business) ? $profile->company_business : '' ?>' ) table.appendChild(createTableRow('Company/Business', '<?= $profile->company_business ?>'));
    if ('<?= isset($profile->annual_income) ? $profile->annual_income : '' ?>' ) table.appendChild(createTableRow('Annual Income', '<?= $profile->annual_income ?>'));

    // Add the table to the content
    content.appendChild(table);

    // Add profile photo if available
    const profilePhoto = document.querySelector('.table-responsive img');
    if (profilePhoto) {
      const imgContainer = document.createElement('div');
      imgContainer.style.textAlign = 'center';
      imgContainer.style.margin = '20px 0';
      const img = document.createElement('img');
      img.src = profilePhoto.src;
      img.style.maxWidth = '200px';
      img.style.border = '1px solid #ddd';
      img.style.padding = '5px';
      img.style.borderRadius = '4px';
      imgContainer.appendChild(img);
      content.insertBefore(imgContainer, content.firstChild);
    }

    // Add footer
    const footer = document.createElement('div');
    footer.style.marginTop = '30px';
    footer.style.paddingTop = '10px';
    footer.style.borderTop = '1px solid #eee';
    footer.style.textAlign = 'center';
    footer.style.fontSize = '12px';
    footer.style.color = '#777';
    footer.innerHTML = 'Generated on ' + new Date().toLocaleDateString() + ' | SKY THIRUMANAM';

    // Add all elements to the PDF container
    pdfContainer.appendChild(content);
    pdfContainer.appendChild(footer);

    // Add family details if available
    const familyDetails = [{
        label: 'Father\'s Name',
        value: '<?= isset($profile->fathername) ? $profile->fathername : '' ?>'
      },
      {
        label: 'Father\'s Occupation',
        value: '<?= isset($profile->fatheroccupation) ? $profile->fatheroccupation : '' ?>'
      },
      {
        label: 'Mother\'s Name',
        value: '<?= isset($profile->mothername) ? $profile->mothername : '' ?>'
      },
      {
        label: 'Mother\'s Occupation',
        value: '<?= isset($profile->motheroccupation) ? $profile->motheroccupation : '' ?>'
      },
      {
        label: 'Number of Brothers',
        value: '<?= isset($profile->number_of_brothers) ? $profile->number_of_brothers : '' ?>'
      },
      {
        label: 'Number of Sisters',
        value: '<?= isset($profile->number_of_sisters) ? $profile->number_of_sisters : '' ?>'
      },
      {
        label: 'Family Type',
        value: '<?= isset($profile->familytype) ? $profile->familytype : '' ?>'
      },
      {
        label: 'Family Status',
        value: '<?= isset($profile->family_status) ? $profile->family_status : '' ?>'
      }
    ].filter(item => item.value);

    if (familyDetails.length > 0) {
      const familySection = document.createElement('div');
      familySection.style.marginBottom = '30px';
      familySection.style.padding = '20px';
      familySection.style.border = '1px solid #e0e0e0';
      familySection.style.borderRadius = '8px';

      const familyTitle = document.createElement('h2');
      familyTitle.textContent = 'Family Details';
      familyTitle.style.color = '#2c3e50';
      familyTitle.style.marginBottom = '15px';
      familySection.appendChild(familyTitle);

      const familyGrid = document.createElement('div');
      familyGrid.style.display = 'grid';
      familyGrid.style.gridTemplateColumns = 'repeat(auto-fill, minmax(300px, 1fr))';
      familyGrid.style.gap = '15px';

      familyDetails.forEach(item => {
        if (item.value) {
          const div = document.createElement('div');
          div.style.marginBottom = '8px';
          div.innerHTML = `<strong>${item.label}:</strong> ${item.value}`;
          familyGrid.appendChild(div);
        }
      });

      familySection.appendChild(familyGrid);
      pdfContainer.appendChild(familySection);
    }

    // Add to document
    document.body.appendChild(pdfContainer);

    // Options for PDF generation
    const opt = {
      margin: 10,
      filename: `Sky_Thirumanam_Profile_${'<?= isset($profile->matrimony_id) ? $profile->matrimony_id : 'profile' ?>'}.pdf`,
      image: {
        type: 'jpeg',
        quality: 0.98
      },
      html2canvas: {
        scale: 2,
        onclone: function(clonedDoc) {
          // Add watermark to the cloned document
          const container = clonedDoc.getElementById(pdfContainer.id) || pdfContainer.cloneNode(true);
          const watermark = document.createElement('div');
          watermark.textContent = 'SKY THIRUMANAM';
          watermark.style.position = 'fixed';
          watermark.style.top = '50%';
          watermark.style.left = '50%';
          watermark.style.transform = 'translate(-50%, -50%) rotate(-45deg)';
          watermark.style.opacity = '0.6';
          watermark.style.fontSize = '100px';
          watermark.style.fontWeight = 'bold';
          watermark.style.color = 'rgb(240, 240, 240)';
          watermark.style.pointerEvents = 'none';
          watermark.style.zIndex = '9999';
          watermark.style.width = '100%';
          watermark.style.height = '100%';
          watermark.style.textAlign = 'center';
          watermark.style.display = 'flex';
          watermark.style.alignItems = 'center';
          watermark.style.justifyContent = 'center';
          watermark.style.fontFamily = 'Arial, sans-serif';
          watermark.style.userSelect = 'none';
          watermark.style.whiteSpace = 'nowrap';
          container.appendChild(watermark);
        }
      },
      jsPDF: {
        unit: 'mm',
        format: 'a4',
        orientation: 'portrait'
      }
    };

    // Add watermark to the main container before generating PDF
    const watermark = document.createElement('div');
    watermark.textContent = 'SKY THIRUMANAM';
    watermark.style.position = 'fixed';
    watermark.style.top = '50%';
    watermark.style.left = '50%';
    watermark.style.transform = 'translate(-50%, -50%) rotate(-45deg)';
    watermark.style.opacity = '0.6';
    watermark.style.fontSize = '100px';
    watermark.style.fontWeight = 'bold';
    watermark.style.color = 'rgb(240, 240, 240)';
    watermark.style.pointerEvents = 'none';
    watermark.style.zIndex = '9999';
    watermark.style.width = '100%';
    watermark.style.height = '100%';
    watermark.style.textAlign = 'center';
    watermark.style.display = 'flex';
    watermark.style.alignItems = 'center';
    watermark.style.justifyContent = 'center';
    watermark.style.fontFamily = 'Arial, sans-serif';
    watermark.style.userSelect = 'none';
    watermark.style.whiteSpace = 'nowrap';

    // Add watermark to the container
    pdfContainer.style.position = 'relative';
    pdfContainer.appendChild(watermark);

    // Generate PDF with proper error handling
    html2pdf()
      .set(opt)
      .from(pdfContainer)
      .save()
      .then(() => {
        // Clean up after successful PDF generation
        if (pdfContainer.parentNode) {
          document.body.removeChild(pdfContainer);
        }
      })
      .catch(err => {
        console.error('Error generating PDF:', err);
        alert('Error generating PDF. Please try again.');
        // Clean up even if there's an error
        if (pdfContainer.parentNode) {
          document.body.removeChild(pdfContainer);
        }
      });
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

<?= $this->endSection() ?>