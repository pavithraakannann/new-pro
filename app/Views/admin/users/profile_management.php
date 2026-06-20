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
  document.addEventListener("DOMContentLoaded", function() {
    const downloadBtn = document.getElementById("downloadPdf");
    if (!downloadBtn) {
      console.error("❌ No #downloadPdf button found.");
      return;
    }

    downloadBtn.addEventListener("click", function(e) {
      e.preventDefault();

      // ✅ Main PDF container
      const pdfContainer = document.createElement("div");
      pdfContainer.style.padding = "20px";
      pdfContainer.style.fontFamily = "Arial, sans-serif";
      pdfContainer.style.maxWidth = "800px";
      pdfContainer.style.margin = "0 auto";

      // ✅ Banner
      const banner = document.createElement("img");
      banner.src = "<?= base_url('frontend/assets/images/sky-thirumanam.png') ?>";
      banner.style.width = "100%";
      banner.style.height = "120px";
      banner.style.objectFit = "cover";
      banner.style.borderRadius = "8px";
      pdfContainer.appendChild(banner);

      // ✅ Dynamic Images Section (All profile images, 2 per row)
      const imgSection = document.createElement("div");
      imgSection.style.display = "grid";
      // 2 images per row
      imgSection.style.gridTemplateColumns = "repeat(2, 1fr)";
      imgSection.style.gap = "10px";
      imgSection.style.margin = "20px 0";
      imgSection.style.textAlign = "center";

      // All possible images
      const imgSources = [
        "<?= base_url('uploads/profiles/' . ($profile->image ?? 'default-image.jpg')) ?>",
        "<?= base_url('uploads/secimage/' . ($profile->upload_secimage ?? 'default-image.jpg')) ?>",
        "<?= base_url('uploads/thirdimage/' . ($profile->upload_thirdimage ?? 'default-image.jpg')) ?>",
        "<?= base_url('uploads/navamsam/' . ($profile->upload_navamsam_kattam ?? 'default-image.jpg')) ?>",
        "<?= base_url('uploads/jadhagam/' . ($profile->upload_jadhagam ?? 'default-image.jpg')) ?>"
      ];

      // Loop through images and skip default ones
      imgSources.forEach(src => {
        if (!src.includes('default-image.jpg')) {
          const img = document.createElement("img");
          img.src = src;
          img.style.width = "100%"; // fills half of container
          img.style.border = "1px solid #ddd";
          img.style.borderRadius = "6px";
          img.style.padding = "4px";
          imgSection.appendChild(img);
        }
      });

      if (imgSection.children.length > 0) {
        pdfContainer.appendChild(imgSection);
      }


      // ✅ Function to create table and section headers
      function createSection(title) {
        const sectionHeader = document.createElement("h3");
        sectionHeader.textContent = title;
        sectionHeader.style.background = "#f3f3f3";
        sectionHeader.style.padding = "8px 10px";
        sectionHeader.style.marginTop = "20px";
        sectionHeader.style.fontSize = "16px";
        sectionHeader.style.borderLeft = "4px solid #007bff";
        pdfContainer.appendChild(sectionHeader);

        const table = document.createElement("table");
        table.style.width = "100%";
        table.style.borderCollapse = "collapse";
        table.style.marginTop = "5px";
        pdfContainer.appendChild(table);
        return table;
      }

      function addRow(table, label, value) {
        if (!value || value.trim() === "" || value === "-") return;
        const tr = document.createElement("tr");
        tr.innerHTML = `
        <td style="border:1px solid #ccc;padding:6px;font-weight:bold;width:30%;">${label}</td>
        <td style="border:1px solid #ccc;padding:6px;">${value}</td>
      `;
        table.appendChild(tr);
      }

      // ✅ PERSONAL INFO
      const personalTable = createSection("Personal Information");
      addRow(personalTable, "Full Name", "<?= trim(($profile->first_name ?? '') . ' ' . ($profile->last_name ?? '')) ?>");
      addRow(personalTable, "Profile ID", "<?= $profile->matrimony_id ?? '' ?>");
      addRow(personalTable, "Gender", "<?= $profile->gender ?? '' ?>");
      addRow(personalTable, "Age", "<?= $profile->age ?? '' ?>");
      addRow(personalTable, "DOB", "<?= $profile->dob ?? '' ?>");
      addRow(personalTable, "Marital Status", "<?= $profile->materialstatus ?? '' ?>");
      addRow(personalTable, "Height", "<?= $profile->height ?? '' ?>");
      addRow(personalTable, "Weight", "<?= $profile->weight ?? '' ?>");
      addRow(personalTable, "Physical Status", "<?= $profile->physical_status ?? '' ?>");
      addRow(personalTable, "Complexion", "<?= $profile->complexion ?? '' ?>");

      // ✅ CONTACT INFO
      const contactTable = createSection("Contact Information");
      addRow(contactTable, "Mobile", "<?= $profile->mobileno ?? '' ?>");
      addRow(contactTable, "Email", "<?= $profile->email ?? '' ?>");
      addRow(contactTable, "City", "<?= $profile->city ?? '' ?>");
      addRow(contactTable, "State", "<?= $profile->state ?? '' ?>");
      addRow(contactTable, "Country", "<?= $profile->country ?? '' ?>");
      addRow(contactTable, "Address", "<?= $profile->address ?? '' ?>");

      // ✅ RELIGIOUS INFO
      const religiousTable = createSection("Religious Information");
      addRow(religiousTable, "Religion", "<?= $profile->religion ?? '' ?>");
      addRow(religiousTable, "Caste", "<?= $profile->cast ?? '' ?>");
      addRow(religiousTable, "Sub Caste", "<?= $profile->sub_caste ?? '' ?>");
      addRow(religiousTable, "Rasi", "<?= $profile->rasi ?? '' ?>");
      addRow(religiousTable, "Nachatiram", "<?= $profile->nachatiram ?? '' ?>");
      addRow(religiousTable, "Gothram", "<?= $profile->gothram ?? '' ?>");
      addRow(religiousTable, "Namaz Frequency", "<?= $profile->namaz_frequency ?? '' ?>");
      addRow(religiousTable, "Church Attendance", "<?= $profile->church_attendance ?? '' ?>");

      // ✅ EDUCATION & JOB INFO
      const educationTable = createSection("Education & Professional Information");
      addRow(educationTable, "Education", "<?= $profile->education ?? '' ?>");
      addRow(educationTable, "Occupation", "<?= $profile->occupation ?? '' ?>");
      addRow(educationTable, "Company", "<?= $profile->company_business ?? '' ?>");
      addRow(educationTable, "Annual Income", "<?= $profile->annual_income ?? '' ?>");
      addRow(educationTable, "Work Location", "<?= $profile->work_location ?? '' ?>");

      // ✅ FAMILY INFO
      const familyTable = createSection("Family Information");
      addRow(familyTable, "Father Name", "<?= $profile->fathername ?? '' ?>");
      addRow(familyTable, "Father Occupation", "<?= $profile->father_occupation ?? '' ?>");
      addRow(familyTable, "Mother Name", "<?= $profile->mothername ?? '' ?>");
      addRow(familyTable, "Mother Occupation", "<?= $profile->mother_occupation ?? '' ?>");
      addRow(familyTable, "No. of Brothers", "<?= $profile->number_of_brothers ?? '' ?>");
      addRow(familyTable, "No. of Sisters", "<?= $profile->number_of_sisters ?? '' ?>");
      addRow(familyTable, "Family Type", "<?= $profile->family_type ?? '' ?>");
      addRow(familyTable, "Family Values", "<?= $profile->family_values ?? '' ?>");

      // ✅ Watermark
      const watermark = document.createElement("div");
      watermark.textContent = "SKY THIRUMANAM";
      Object.assign(watermark.style, {
        position: "fixed",
        top: "50%",
        left: "50%",
        transform: "translate(-50%, -50%) rotate(-45deg)",
        opacity: "0.1",
        fontSize: "80px",
        fontWeight: "bold",
        color: "#ccc",
        pointerEvents: "none",
        zIndex: "9999"
      });
      pdfContainer.appendChild(watermark);

      // ✅ Generate PDF
      const options = {
        margin: 10,
        filename: `Sky_Thirumanam_Profile_<?= $profile->matrimony_id ?? 'profile' ?>.pdf`,
        image: {
          type: "jpeg",
          quality: 0.98
        },
        html2canvas: {
          scale: 2
        },
        jsPDF: {
          unit: "mm",
          format: "a4",
          orientation: "portrait"
        }
      };

      html2pdf()
        .set(options)
        .from(pdfContainer)
        .save()
        .then(() => console.log("✅ PDF downloaded successfully"))
        .catch(err => {
          console.error("❌ PDF Error:", err);
          alert("Something went wrong while creating the PDF!");
        });
    });
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

<?= $this->endSection() ?>