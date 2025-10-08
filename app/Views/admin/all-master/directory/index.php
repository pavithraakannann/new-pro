<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>

<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/simple-datatables.css") ?>" />
<script src="<?= base_url("admin/assets/js/simple-datatables.js") ?>"></script>
<script src="<?= base_url("admin/assets/js/init-datatables.js") ?>"></script>

<style>
    table thead tr th,
    table tfoot tr th {
        color: #1c1c1ccc !important;
    }

    .create-directory {
        color: white;
        background: rgb(28 28 28 / var(--tw-text-opacity));
        border: rgb(28 28 28 / var(--tw-text-opacity));
    }

    .directory-list {
        margin-top: -40px !important;
    }

    .dataTable-search {
        flex: 1;
        width: 100%;
    }

    .dataTable-search * {
        width: 100% !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="grid grid-cols-1 gap-7">
    <div class="flex justify-end gap-3">

        <a href="<?= base_url("admin/all-master/directory/create") ?>" type="button" class="btn text-black dark:text-white border hover:bg-indigo-300 dark:hover:bg-indigo-300 border-indigo-300 bg-transparent hover:text-black create-directory">Create Directory</a>
        <a href="<?= base_url("admin/all-master/directory/bulk-upload") ?>" type="button" class="btn text-black dark:text-white border hover:bg-indigo-300 dark:hover:bg-indigo-300 border-indigo-300 bg-transparent hover:text-black create-directory">Bulk Upload</a>
        <a href="https://skymatrimony.com/admin/all-master/directory/search" target="_blank" class="btn text-black dark:text-white border hover:bg-indigo-300 dark:hover:bg-indigo-300 border-indigo-300 bg-transparent hover:text-black create-directory">Unknown Directory</a>
        <!-- <div x-data="modals">
            <div class="flex items-center ">

                <button type="button" title="Filter Bookings" class="text-white dark:text-white border hover:bg-indigo-300 dark:hover:bg-indigo-300 border-indigo-300 bg-transparent hover:text-white  rounded-md h-10 w-10 flex items-center justify-center" @click="toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256">
                        <path d="M200,128a8,8,0,0,1-8,8H64a8,8,0,0,1,0-16H192A8,8,0,0,1,200,128Zm32-56H24a8,8,0,0,0,0,16H232a8,8,0,0,0,0-16Zm-80,96H104a8,8,0,0,0,0,16h48a8,8,0,0,0,0-16Z"></path>
                    </svg>
                </button>
            </div>
            <div class="fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" :class="open && '!block'">
                <div class="flex items-center justify-center min-h-screen px-4" @click.self="open = true">
                    <div x-show="open" x-transition x-transition.duration.300 class="bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
                        <div class="flex bg-white dark:bg-black border-b border-black/10 dark:border-white/10 items-center justify-between px-5 py-3">
                            <h5 class="font-semibold text-lg">Filter Entries</h5>
                            <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" @click="toggle">
                                <svg class="w-5 h-5" width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor" />
                                    <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor" />
                                </svg>
                            </button>
                        </div>
                        <div class="p-5">
                            <div class="text-sm text-black dark:text-white flex flex-col gap-3">
                                <div class="flex gap-3 flex-col fetch-form">







                                    <div class="flex justify-end items-center mt-4 gap-4 col-span-2">
                                        <button @click="toggle" class="reload-datatable btn text-black dark:text-white border hover:bg-lightgreen-100 dark:hover:bg-lightgreen-100 border-lightgreen-100 bg-transparent hover:text-black">Submit</button>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <div class="flex flex-col w-full gap-3 items-center py-2 px-3 rounded-lg border border-black/20">
        <div class="flex w-full gap-3 items-center">
            <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5">
                <?= form_dropdown('category', $Options['categories'], $populate['category'] ?? '', 'id="ss-category" width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
            </div>
            <!-- <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5">
            <?= form_dropdown('sub_category', ['' => "All"], $populate['sub_category'] ?? '', 'id="ss-sub-category" width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
        </div> -->
            <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5">
                <?= form_dropdown('listing_type', $Options['listing'], $populate['listing_type'] ?? '', 'id="ss-listing-id" width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
            </div>
            <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5">
                <?= form_dropdown('status', $Options['visibility_status'], $populate['status'] ?? '', 'id="ss-status" width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
            </div>

        </div>


        <div class="py-2 px-3 flex gap-3 flex-row w-full items-center">
            <div class="flex flex-1  ">
                <input type="text" placeholder="Search By all Name, Mail, Phone Number, Category, Company id" id="ss-search" class="form-input  py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white focus:ring-0 focus:shadow-none;">

            </div>
            <div class="flex justify-between items-center">
                <button type="submit" class="btn reload-datatable w-28">Search</button>&nbsp;

                <button id="ss-reset" class="reload-datatable btn text-black dark:text-white border hover:bg-lightgreen-100 dark:hover:bg-lightgreen-100 border-lightgreen-100 bg-transparent hover:text-black w-28" style="background-color: #3a3f40 !important; color: #fff !important;">
                    Reset
                </button>
            </div>
        </div>
    </div>



    <include src="/"></include>

    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/10 p-5 rounded-md directory-list">
        <div class="px-2 py-1 mb-4 flex justify-between items-start">
            <div class="flex justify-start">
                <h2 class="text-lg font-semibold">Directory</h2>
            </div>
            <a id="export-excel-all" href="<?= base_url('directory/export') . '?' . http_build_query($populate) ?>" class="btn btn-primary">Export to CSV</a>


        </div>


        <div class>
            <table id="ss-datatable" class="whitespace-nowrap table-hover table-bordered" role="grid" aria-describedby="user-list-page-info">
                <thead>
                    <th class="text-center">Operations</th>
                    <th>Company id</th>
                    <th>Phone Number</th>
                    <th>Company Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Contact Person</th>

                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>



</div>

<!-- EDIT Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="edit-modal" tabindex="-1" aria-labelledby="edit-modalLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/10 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Edit Departments</h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("api/admin/all-master/departments/update") ?>" method="post" data-reload="true" class="flex gap-3 flex-col fetch-form" enctype="multipart/form-data">
                    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                        <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Department name</label>
                        <input type="text" id="form-department-name" value="" required minlength="2" placeholder="...Type department name unique " name="name" class="form-input">
                    </div>
                    <div class="relative">
                        <textarea id="form-department-description" name="description" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer" placeholder=" "></textarea>
                        <label for="form-department-description" class="absolute text-sm text-black/80 dark:text-white/40 duration-300 transform -translate-y-2 scale-90 top-6 z-10 origin-[0] left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-90 peer-focus:-translate-y-2">
                            Description
                        </label>
                    </div>
                    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                        <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Enter Slug</label>
                        <input type="text" id="form-department-slug" value="" required minlength="2" placeholder="...Type slug  unique " pattern="[A-Za-z0-9\-]+" name="slug" class="form-input">
                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <!-- <button type="button" class="btn !bg-lightred !text-white" data-bs-dismiss="modal">Discard</button> -->
                        <button type="submit" class="btn">Save</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
<!-- DELETE Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="delete-modal" tabindex="-1" aria-labelledby="delete-modal" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/10 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Delete Directory</h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/delete") ?>" method="post" data-reload="true" class="flex  flex-col fetch-form" enctype="multipart/form-data">
                    <div class="flex items-center rounded border border-lightyellow p-3 justify-center text-black dark:text-white">
                        <span class="pr-2">Are you sure do want to delete this ?</span>
                    </div>
                    <input type="hidden" name="id" id="delete-id">
                    <div class="msg-block">

                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <!-- <button type="button" class="btn !bg-lightred !text-white" data-bs-dismiss="modal">Discard</button> -->
                        <button type="submit" class="btn">Delete</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
<!-- View Log Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="view-order-log-modal" tabindex="-1" aria-labelledby="view-logModal" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog  flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/10 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Directory Comments <span id="order-id"> </span></h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5 h-[calc(100vh-174px)] overflow-y-auto">
                <div class="max-w-4xl mx-auto space-y-7 grid grid-cols-1" id="order-log-container">


                </div>

            </div>

        </div>
    </div>
</div>



<!-- Add Log Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="update-status-modal" tabindex="-1" aria-labelledby="edit-modalLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/10 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Add Directory Comments <span id="order-id"> </span></h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/add-comment-log") ?>" method="post" data-reload="false" class="flex gap-3 flex-col fetch-form" enctype="multipart/form-data">





                    <div class="form-group">
                        <label class="col-lg-4 control-label mb-2">Reason</label>
                        <?= form_dropdown('reason', $Options['reason'], '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                    </div>
                    <div class="form-group">
                        <label class="col-lg-4 control-label">Posted by</label>
                        <input name="postedby" required="" type="text" required placeholder="Posted by" class="form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ">
                    </div>
                    <div class="relative ">
                        <textarea id="floating_filled" required name="comments" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer" placeholder=" "></textarea>
                        <label for="floating_filled" class="absolute text-sm text-black/80 dark:text-white/40 duration-300 transform -translate-y-2 scale-90 top-6 z-10 origin-[0] left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-90 peer-focus:-translate-y-2">
                            Comments
                        </label>
                    </div>

                    <div class="relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/10 dark:border-white/10">
                        <div class="flex items-center gap-6">
                            <div class="flex flex items-center">
                                <input id="has_remainder" type="checkbox" name="has_remainder" value="1" class="w-[18px] h-[18px] text-black bg-white border-black/20 dark:bg-black dark:border-white/20 rounded focus:ring-0 focus:outline-0 focus:outline-offset-0 focus:ring-offset-0">
                                <label for="has_remainder" class="ml-2">Add Reminder</label>
                            </div>

                        </div>
                    </div>
                    <div class="relative reminderinput hidden">
                        <label for="remainder_date" class=" text-sm text-black/80 dark:text-white/40 duration-300 transform  left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40  mb-2 ">
                            Reminder date
                        </label>
                        <input type="date" name="remainder_date" min="<?= date('Y-m-d') ?>" class="reminderinput relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/10 dark:border-white/10">

                    </div>



                    <input type="hidden" name="id" id="form-order-id">
                    <div class="msg-block">

                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <button type="submit" class="btn">Save</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('footer') ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src="<?= base_url('admin/assets/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('admin/assets/js/dataTables.bootstrap4.min.js') ?>"></script>

<!-- ExcelButton -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src=" https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script>
    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
    $(document).ready(() => {
        const forms = {
            __init: () => {
                $('.fetch-form').submit(async function(e) {
                    try {
                        e.preventDefault();
                        $(this).children('.msg-block').html("");

                        const url = $(this).attr('action');;
                        const formdata = new FormData(this);
                        const reload = $(this).data('reload');

                        const options = {
                            method: 'POST',
                            mode: 'cors',
                            cache: 'no-cache',
                            credentials: 'same-origin',
                            body: formdata,
                        }
                        const rawdata = await fetch(url, options);
                        let res = await rawdata.json();

                        if (res.status === "success") {
                            $(this).children('.msg-block').html(forms.html_success(res.msg));

                            if (reload == true) {
                                await sleep(1000);
                                window.location.reload();
                            }

                            //Reloading datatable
                            //console.log("Reloading datatable")
                            this.reset();
                            $(this).find("input,select,textarea").trigger('change');
                            await sleep(1000)


                            setTimeout(() => {
                                $(this).children('.msg-block').html("");
                            }, 2000)
                            updateStatus?.modal.hide();


                        } else if (res.status === "bad") {

                            if (typeof res.errors === "string") {
                                $(this).children('.msg-block').html(forms.html_error(res.errors));
                            } else {
                                let errors = Object.values(res.errors);
                                $(this).children('.msg-block').html(forms.html_error(errors.join("<br>")));
                            }

                        }
                    } catch (e) {
                        console.log(e);
                        return Promise.reject(new Error("fetch error"))
                    }

                })
                $(document).on("click", ".remove-parent", function() {
                    $(this).parent().remove();
                })
            },
            html_error: (data) => {
                return `<div class="mt-3 flex items-center rounded bg-lightred p-3 text-white"><div>${data} </div> <button type="button" class="ml-auto hover:opacity-50 rotate-0 hover:rotate-180 transition-all duration-300 remove-parent">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                    <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                    </button></div>`;
            },
            html_success: (data) => {
                return `<div class="rounded bg-lightgreen-100 p-3 mt-3 text-black">${data}</div>`;
            }
        }
        forms.__init();

        const editModal = {

            __init: () => {
                const myModalEl = document.getElementById('edit-modal')
                myModalEl.addEventListener('show.bs.modal', event => {
                    const parent = $(event.relatedTarget).parent();
                    const id = parent.data('id');
                    const name = parent.data('name');
                    const description = parent.data('description');
                    const slug = parent.data('slug');
                    const visiblity = parent.data('visiblity');


                    $("#form-department-id").val(id);

                    $("#form-department-name").val(name);
                    $("#form-department-description").text(description);
                    $("#form-department-slug").val(slug);
                    $("#form-department-visiblity").val(visiblity);
                })
            }
        }
        editModal.__init();
        const deleteModal = {

            __init: () => {
                const myModalEl = document.getElementById('delete-modal')
                myModalEl.addEventListener('show.bs.modal', event => {
                    const parent = $(event.relatedTarget).parent();
                    const id = parent.data('id');
                    $("#delete-id").val(id);


                })
            }
        }
        deleteModal.__init();
        const updateStatus = {
            modal: false,
            status: new Map(),
            __init: function() {
                this.modal = new bootstrap.Modal('#update-status-modal', {
                    backdrop: true
                })


                $('body').on('click', '.update-status-btn', function() {
                    const tr = $(this).closest('tr');
                    $('#order-id').html('#' + tr.data("id"))
                    $('#form-order-id').val(tr.data("id"))




                    updateStatus.modal?.show();
                });

                $('#has_remainder').change(function() {
                    if ($(this).is(':checked')) {
                        $('.reminderinput').removeClass('hidden').attr('required', 'required')
                    } else {
                        $('.reminderinput').addClass('hidden').removeAttr('required')
                    }
                })


            },


        }
        updateStatus.__init();


    });

    $(document).ready(() => {


        window.call_datatable = function() {
            if ($("#ss-datatable").length) {
                $('#ss-datatable').dataTable().fnDestroy()
            }



            const url = new URL($('#export-excel-all').attr('href'))
            url.searchParams.set('status', $('#ss-status').val())
            $('#export-excel-all').attr('href', url.toString())

            let dbtable = $('#ss-datatable').DataTable({
                createdRow: function(row, data, dataIndex) {
                    $(row).data('id', data['id']).addClass('group text-xs border-b border-black/20');;
                },
                "initComplete": function(settings, json) {

                    const from = $('#ss-from').val();
                    const to = $('#ss-to').val();
                    if (from == to) {
                        $("#display-date").html(new Date(from).toLocaleDateString('en-GB'))
                        return
                    }
                    $("#display-date").html(new Date(from).toLocaleDateString('en-GB') + " <=> " + new Date(to).toLocaleDateString('en-GB'))
                },
                search: {
                    return: false,
                },
                "processing": true,
                "serverSide": true,

                "order": [],
                "ajax": {
                    url: '<?= base_url("api/admin/datatables/directory") ?>',
                    type: "POST",
                    data: {
                        datetype: $('#ss-datetype').val(),
                        from_date: $('#ss-from').val(),
                        to_date: $('#ss-to').val(),
                        category: $('#ss-category').val(),
                        sub_category: $('#ss-sub-category').val(),
                        listing_id: $('#ss-listing-id').val(),
                        status: $('#ss-status').val(),
                        search: $('#ss-search').val(),
                        load: `<?= $populate['load'] ?>`,

                    }
                },




                orderClasses: true,
                searchable: true,
                perPage: 10,
                pageLength: 50,
                lengthMenu: [
                    [10, 20, 30, 40, 50, -1],
                    [10, 20, 30, 40, 50, "All"]
                ],
                dom: "<'dataTable-top'<'dataTable-dropdown'l><'dataTable-export'B>><'dataTable-container'<'col-sm-12'tr>><'dataTable-bottom'<'dataTable-info'i><'dataTable-pagination'p>>",
                // dom: "<'dataTable-top'<'dataTable-dropdown'l><'dataTable-export'B><'dataTable-search'f>><'dataTable-container'<'col-sm-12'tr>><'dataTable-bottom'<'dataTable-info'i><'dataTable-pagination'p>>",
                buttons: [{
                    extend: 'excel',
                    className: 'btn py-1 px-3 text-[11.5px] text-black dark:text-white border hover:bg-lightgreen-100 dark:hover:bg-lightgreen-100 border-lightgreen-100 bg-transparent hover:text-black ',
                    text: 'Excel',
                    exportOptions: {
                        columns: [2, 3, 4, 1, 5]
                    },
                }],

                language: {
                    paginate: {
                        first: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5"> <path d="M13 19L7 12L13 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/> <path opacity="0.5" d="M16.9998 19L10.9998 12L16.9998 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/> </svg>',
                        last: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5"> <path d="M11 19L17 12L11 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/> <path opacity="0.5" d="M6.99976 19L12.9998 12L6.99976 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/> </svg>',
                        previous: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5"> <path d="M15 5L9 12L15 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/> </svg>',
                        next: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5"> <path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/> </svg>',
                    },
                    search: "",
                    searchPlaceholder: "Search...",
                    lengthMenu: '_MENU_'

                },
                columnDefs: [{
                        targets: [0, 1, 2, 3, 4],
                        orderable: true
                    }, // Enable sorting for columns with indices 0, 1, and 2
                    {
                        targets: '_all',
                        orderable: false
                    }, // Disable sorting for all other columns
                    {
                        targets: 2,
                        "render": function(data, status, row) {

                            if (!row.is_new) {
                                return `<a class="underline" href="${row[0].view}">${data}</a> &nbsp;&nbsp;<div class="inline-flex items-center rounded  justify-center px-2 py-0.5 bg-lightwhite text-black text-xs text-[10px]">New</div>`
                            } else {
                                return `<a class="underline" href="${row[0].view}">${data}</a>`
                            }


                        }
                    },
                    {
                        targets: 1,
                        "render": function(data, status, row) {
                            return `<a class="underline" href="${row[0].view}">${data}</a>`
                        }
                    },
                    {
                        targets: 3,
                        "render": function(data, status, row) {
                            return `<a class="underline" href="${row[0].view}">${data}</a>`
                        }
                    },
                    {
                        "targets": 0,
                        "render": function(data, status, row) {
                            return `<div class="flex justify-center flex-row gap-3" data-id="${row.id}">
                                    <button type="button"  title="Add Logs" class="btn px-2 py-[5px] text-xs update-status-btn" data-id="${row.id}"  >
                                    Add comments
                                    </button>
                                    <button type="button"  title="View Logs" class="btn px-2 py-[5px] text-xs  view-order-log-btn" data-id="${row.id}"  >
                                    View comments
                                    </button>
                                     <button type="button"  title="Delete" data-bs-toggle="modal" data-bs-target="#delete-modal" href="${data.delete}">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 256 256">
                                          <path d="M216,48H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM192,208H64V64H192ZM80,24a8,8,0,0,1,8-8h80a8,8,0,0,1,0,16H88A8,8,0,0,1,80,24Z"></path>
                                      </svg>
                                    </button>
                                    <a href="${data.view}" class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewbox="0 0 256 256">
                                            <path d="M247.31,124.76c-.35-.79-8.82-19.58-27.65-38.41C194.57,61.26,162.88,48,128,48S61.43,61.26,36.34,86.35C17.51,105.18,9,124,8.69,124.76a8,8,0,0,0,0,6.5c.35.79,8.82,19.57,27.65,38.4C61.43,194.74,93.12,208,128,208s66.57-13.26,91.66-38.34c18.83-18.83,27.3-37.61,27.65-38.4A8,8,0,0,0,247.31,124.76ZM128,192c-30.78,0-57.67-11.19-79.93-33.25A133.47,133.47,0,0,1,25,128,133.33,133.33,0,0,1,48.07,97.25C70.33,75.19,97.22,64,128,64s57.67,11.19,79.93,33.25A133.46,133.46,0,0,1,231.05,128C223.84,141.46,192.43,192,128,192Zm0-112a48,48,0,1,0,48,48A48.05,48.05,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160Z"></path>
                                        </svg>

                                    </a>
                                    
                                    
                                </div>`


                            // <a href="${data.edit}">
                            //         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 256 256">
                            //             <path d="M229.66,58.34l-32-32a8,8,0,0,0-11.32,0l-96,96A8,8,0,0,0,88,128v32a8,8,0,0,0,8,8h32a8,8,0,0,0,5.66-2.34l96-96A8,8,0,0,0,229.66,58.34ZM124.69,152H104V131.31l64-64L188.69,88ZM200,76.69,179.31,56,192,43.31,212.69,64ZM224,120v88a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V48A16,16,0,0,1,48,32h88a8,8,0,0,1,0,16H48V208H208V120a8,8,0,0,1,16,0Z"></path>
                            //         </svg>
                            //     </a>

                        }
                    }
                ]
            });
        }
        call_datatable();

        $('.reload-datatable').click(call_datatable);



    });



    $(document).ready(() => {
        const subcategory = JSON.parse(`<?= json_encode($Options['sub_categories']) ?>`);
        const subcatmap = new Map();



        $("#ss-category").change(function() {
            const cat = $(this).val();
            console.log(cat);
            const catset = subcategory[cat] ?? []
            console.log(catset)
            $("#ss-sub-category").html("");
            Selectedid = $("#ss-sub-category").data('selected')

            let domoption = "";
            domoption += `<option value="">All</option>`;
            for (data of catset) {


                if (Selectedid == data.id) {
                    domoption += `<option selected value="${data.id}">${data.name}</option>`;
                } else {
                    domoption += `<option value="${data.id}">${data.name}</option>`;
                }

            }


            $("#ss-sub-category").html(domoption)



        })

        const orderLog = {
            modal: false,
            status: new Map(),
            __init: function() {
                this.modal = new bootstrap.Modal('#view-order-log-modal', {
                    backdrop: true
                })


                $('body').on('click', '.view-order-log-btn', function() {

                    $('#order-id').html('#' + $(this).data("id"))

                    $('#order-log-container').html('');
                    orderLog.ping($(this).data("id"))
                    orderLog.modal?.show();
                });


            },
            ping: async function(order_id) {
                try {

                    const url = `<?= base_url('api/admin/datatables/directory/viewlogs') ?>`
                    const formdata = new FormData();

                    formdata.set('id', order_id)
                    const options = {
                        method: 'POST',
                        mode: 'cors',
                        cache: 'no-cache',
                        credentials: 'same-origin',
                        body: formdata,
                    }
                    const rawdata = await fetch(url, options);
                    let res = await rawdata.json();

                    if (res.status === "success") {
                        const comments = res.data;
                        if (comments.length > 0) {

                            comments.forEach(comment => {
                                this.renderComments(comment)
                            });
                        }else{
                            $('#order-log-container').append("No Comments")
                        }
                    }
                } catch (e) {
                    console.log(e);
                    return Promise.reject(new Error("fetch error"))
                }
            },
            renderComments: function(data) {

                const template = `<div class="place-self-start">
                        <div class="bg-lightwhite dark:bg-white/5 p-5 rounded-2xl rounded-bl-none ">
                            ${data.comment}
                        </div>
                        <span class="text-xs text-black/80 dark:text-white/40  pl-3">${data.created_at}</span>
                    </div>`
                $('#order-log-container').append(template)
            }


        }
        orderLog.__init();


    })
</script>
<script>
    $('#ss-reset').click(function() {
        $('#ss-category').val(null).trigger('change');
        $('#ss-sub-category').val(null).trigger('change');
        $('#ss-listing-id').val(null).trigger('change');
        $('#ss-status').val(null).trigger('change');
        $('#ss-search').val('').trigger('change');

        call_datatable();
    });

    $('#ss-search').keypress(function(e) {
        if (e.key == 'Enter') call_datatable();
    })
</script>

<?= $this->endSection() ?>