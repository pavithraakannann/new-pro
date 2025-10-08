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
  .btn {
  padding: 10px 20px;
  border: 1px solid #ccc;
  border-radius: 8px;
  cursor: pointer;
  background-color: #f3f3f3;
}

.btn-primary {
  background-color:rgb(3 8 72);
  color: white;
}

.btn-secondary {
  background-color: #e9ecef;
  color: #000;
}

input[type="radio"]:checked + span {
  background-color: #007bff;
  color: white;
}

</style>

<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/select2.css") ?>" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!--<div class="go-live" style=" display: flex !important;-->
<!--    justify-content: end !important;-->
<!--    margin-bottom: 40px !important;">-->
<!--  <button data-bs-toggle="modal" data-bs-target="#golive-modal" type="button" class="btn px-2 py-[5px] text-xs">Update status</button>-->
<!--</div>-->
<form action="<?= base_url("admin/management/update-request") ?>" method="post" enctype="multipart/form-data" class="flex flex-col">
    <input type="hidden" name="id" value="<?= $profile->id ?>">
    <input type="hidden" name="status" id="statusInput" value="<?= $profile->status ?>">

    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 flex gap-4">
        <button type="button" class="btn status-btn <?= $profile->status === 'Accepted' ? 'btn-primary' : 'btn-outline' ?>" data-value="Accepted">Accepted</button>
        <button type="button" class="btn status-btn <?= $profile->status === 'Pending' ? 'btn-primary' : 'btn-outline' ?>" data-value="Pending">Pending</button>
        <button type="button" class="btn status-btn <?= $profile->status === 'Rejected' ? 'btn-primary' : 'btn-outline' ?>" data-value="Rejected">Rejected</button>
    </div>

    <div class="flex justify-end items-center mt-8 gap-4">
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>

<script>
    document.querySelectorAll('.status-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('statusInput').value = this.getAttribute('data-value');
            
            // Remove active class from all buttons and add to the selected one
            document.querySelectorAll('.status-btn').forEach(btn => btn.classList.remove('btn-primary'));
            this.classList.add('btn-primary');
        });
    });
</script>


<div class="grid grid-cols-1 gap-7 mb-4">
 

  <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
    <a href="<?= base_url('admin/management/profile/' . ($requestFromProfile->user_id ?? '')) ?>"
       class="no-underline text-inherit">
      <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
        <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
          <h3 class="text-lg font-semibold">Request From - Profile Picture</h3>
        </div>
        <div class="table-responsive">
          <img src="<?= base_url('uploads/profiles/' . ($requestFromProfile->image ?? 'default-image.jpg')) ?>"
               class="rounded-xl">
        </div>
      </div>
    </a>

    <a href="<?= base_url('admin/management/profile/' . ($requestFromProfile->user_id ?? '')) ?>"
       class="no-underline text-inherit">
      <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
        <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
          <h3 class="text-lg font-semibold">Request From - Profile Details</h3>
        </div>
        <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <p class="text-base">Matrimony Id :</p>
          <p class="text-sm"><?= $requestFromProfile->matrimony_id ?? 'Details not available' ?></p>
          <p class="text-base">Full Name :</p>
          <p class="text-sm"><?= $requestFromProfile->first_name ?? 'Details not available' ?> <?= $requestFromProfile->last_name ?? 'Details not available' ?></p>
          <p class="text-base">Father's Name :</p>
          <p class="text-sm"><?= $requestFromProfile->fathername ?? 'Details not available' ?></p>
          <p class="text-base">Mother's Name :</p>
          <p class="text-sm"><?= $requestFromProfile->mothername ?? 'Details not available' ?></p>
          <p class="text-base">Email id :</p>
          <p class="text-sm"><?= $requestFromProfile->email ?? 'Details not available' ?></p>
          <p class="text-base">Mobile :</p>
          <p class="text-sm"><?= $requestFromProfile->mobileno ?? 'Details not available' ?></p>
          <p class="text-base">Religion :</p>
          <p class="text-sm"><?= $requestFromProfile->religion ?? 'Details not available' ?></p>
          <p class="text-base">Marital Status :</p>
          <p class="text-sm"><?= $requestFromProfile->materialstatus ?? 'Details not available' ?></p>
          <p class="text-base">Age :</p>
          <p class="text-sm"><?= $requestFromProfile->age ?? 'Details not available' ?></p>
        </div>
      </div>
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
    <a href="<?= base_url('admin/management/profile/' . ($requestToProfile->user_id ?? '')) ?>"
       class="no-underline text-inherit">
      <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
        <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
          <h3 class="text-lg font-semibold">Request To - Profile Picture</h3>
        </div>
        <div class="table-responsive">
          <img src="<?= base_url('uploads/profiles/' . ($requestToProfile->image ?? 'default-image.jpg')) ?>"
               class="rounded-xl">
        </div>
      </div>
    </a>

    <a href="<?= base_url('admin/management/profile/' . ($requestToProfile->user_id ?? '')) ?>"
       class="no-underline text-inherit">
      <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
        <div class="flex flex-wrap gap-3 items-center justify-between mb-4">
          <h3 class="text-lg font-semibold">Request To - Profile Details</h3>
        </div>
        <div class="max-w-md grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
              <p class="text-base">Matrimony Id :</p>
          <p class="text-sm"><?= $requestToProfile->matrimony_id ?? 'Details not available' ?></p>
          <p class="text-base">Full Name :</p>
          <p class="text-sm"><?= $requestToProfile->first_name ?? 'Details not available' ?> <?= $requestToProfile->last_name ?? 'Details not available' ?></p>
          <p class="text-base">Father's Name :</p>
          <p class="text-sm"><?= $requestToProfile->fathername ?? 'Details not available' ?></p>
          <p class="text-base">Mother's Name :</p>
          <p class="text-sm"><?= $requestToProfile->mothername ?? 'Details not available' ?></p>
          <p class="text-base">Email id :</p>
          <p class="text-sm"><?= $requestToProfile->email ?? 'Details not available' ?></p>
          <p class="text-base">Mobile :</p>
          <p class="text-sm"><?= $requestToProfile->mobileno ?? 'Details not available' ?></p>
          <p class="text-base">Religion :</p>
          <p class="text-sm"><?= $requestToProfile->religion ?? 'Details not available' ?></p>
          <p class="text-base">Marital Status :</p>
          <p class="text-sm"><?= $requestToProfile->materialstatus ?? 'Details not available' ?></p>
          <p class="text-base">Age :</p>
          <p class="text-sm"><?= $requestToProfile->age ?? 'Details not available' ?></p>
        </div>
      </div>
    </a>
  </div>
</div>



<!--<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="golive-modal" tabindex="-1" aria-labelledby="golive-modal-label" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">-->
<!--  <div class="modal-dialog flex items-center justify-center min-h-screen px-4">-->
<!--    <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">-->
<!--      <div class="modal-header flex bg-white dark:bg-black border-b border-black/10 dark:border-white/10 items-center justify-between px-5 py-3">-->
<!--        <h5 class="font-semibold text-lg" id="golive-modal-label">Update status</h5>-->
<!--        <button type="button" class="text-black/40 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">-->
<!--          <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--            <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>-->
<!--            <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>-->
<!--          </svg>-->
<!--        </button>-->
<!--      </div>-->
<!--      <div class="modal-body p-5">-->
<!--        <form action="<?= base_url("admin/management/update-request") ?>" method="post" enctype="multipart/form-data" class="flex flex-col">-->
<!--          <input type="hidden" name="id" value="<?= $profile->id ?>">-->

<!--          <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">-->
<!--            <select name="status" id="status" class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none">-->
<!--              <option value="">Status</option>-->
<!--              <option value="Accepted" <?= $profile->status === 'Accepted' ? 'selected' : '' ?>>Accepted</option>-->
<!--              <option value="Pending" <?= $profile->status === 'Pending' ? 'selected' : '' ?>>Pending</option>-->
<!--              <option value="Rejected" <?= $profile->status === 'Rejected' ? 'selected' : '' ?>>Rejected</option>-->
<!--            </select>-->
<!--          </div>-->

<!--          <div class="flex justify-end items-center mt-8 gap-4">-->
<!--            <button type="button" class="btn !bg-lightred !text-white" data-bs-dismiss="modal">Cancel</button>-->
<!--            <button type="submit" class="btn btn-primary">Save</button>-->
<!--          </div>-->
<!--        </form>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->




<?= $this->endSection() ?>
<?= $this->section('footer') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>



<?= $this->endSection() ?>
<script>
  document.querySelectorAll('.bg-lightwhite').forEach(card => {
    const id = card.dataset.profileId; // set data-profile-id="<?= $requestToProfile->id ?? $requestToProfile->user_id ?? '' ?>"
    if (!id) return;
    card.style.cursor = 'pointer';
    card.addEventListener('click', () => {
      window.location.href = '<?= base_url('admin/management/profile/') ?>' + id;
    });
  });
</script>