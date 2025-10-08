<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>

<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/simple-datatables.css") ?>" />
<script src="<?= base_url("admin/assets/js/simple-datatables.js") ?>"></script>
<script src="<?= base_url("admin/assets/js/init-datatables.js") ?>"></script>
<style>
    .webgreythumb .dataTable-container::-webkit-scrollbar-thumb {
        background-color: #434343;
    }
    .image-thumb{
        max-width: fit-content;
        width: 100px;
        object-fit: contain;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="grid grid-cols-1 gap-7">

    <?php if (session()->getFlashdata('success') !== NULL) : ?>
        <div class="col-12  mb-3">
            <div class="alert alert-success alert-dismissible fade show mb-0 w-100" role="alert">
                <?= $session->getFlashdata("success") ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    <?php endif ?>
    <div class="flex gap-3 justify-end">
        <div>
            <div class="flex items-center ">
                <a role="button" href="<?= base_url('admin/news/new') ?>" title="Create department" class="btn text-black dark:text-white border hover:bg-indigo-300 dark:hover:bg-indigo-300 border-indigo-300 bg-transparent hover:text-black" @click="toggle">
                    Create News
                </a>
            </div>


        </div>
        <div x-data="modals">
            <div class="flex items-center ">

                <button type="button" title="Filter Bookings" class="text-black dark:text-white border hover:bg-indigo-300 dark:hover:bg-indigo-300 border-indigo-300 bg-transparent hover:text-white  rounded-md h-10 w-10 flex items-center justify-center" @click="toggle">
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
                            <button type="button" class="text-black/40 dark:text-white/40 hover:text-black dark:hover:text-white" @click="toggle">
                                <svg class="w-5 h-5" width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor" />
                                    <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor" />
                                </svg>
                            </button>
                        </div>
                        <div class="p-5">
                            <div class="text-sm text-black dark:text-white flex flex-col gap-3">
                                <div class="flex gap-3 flex-col fetch-form">

                                    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                                        <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Date Type</label>
                                        <?= form_dropdown('date_type', $Options['date_types'], '', 'id="ss-datetype"   width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                                    </div>
                                    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                                        <label class="block text-xs text-black/40 dark:text-white/40 mb-1">From Date</label>
                                        <input type="date" value="<?= date('Y-m-01') ?>" required="" class="form-input" id="ss-from">
                                    </div>
                                    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                                        <label class="block text-xs text-black/40 dark:text-white/40 mb-1">To Date</label>
                                        <input type="date" value="<?= date('Y-m-d') ?>" required="" class="form-input" id="ss-to">
                                    </div>
                                    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                                        <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Category</label>
                                        <?= form_dropdown('date_type', $Options['categories'], '', 'id="ss-category"   width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                                    </div>
                                    <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                                        <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Posted by</label>
                                        <?= form_dropdown('posted_by', $Options['posted_by'], '', 'id="ss-posted-by"   width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                                    </div>



                                    <div class="flex justify-end items-center mt-4 gap-4 col-span-2">
                                        <button @click="toggle" class="reload-datatable btn text-black dark:text-white border hover:bg-lightgreen-100 dark:hover:bg-lightgreen-100 border-lightgreen-100 bg-transparent hover:text-black">Submit</button>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <a href="<?= base_url("stream/channel/create") ?>" type="button" class="btn text-black dark:text-white border hover:bg-indigo-300 dark:hover:bg-indigo-300 border-indigo-300 bg-transparent hover:text-black">Create Faq</a> -->
    </div>



    <include src="/"></include>

    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/10 p-5 rounded-md">
        <div class="px-2 py-1 mb-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold">News Listing </h2>
            <span id="display-date" class="flex items-center text-xs text-black/40 dark:text-white/40"></span>
        </div>
        <div class>
            <table id="ss-datatable" class="whitespace-nowrap table-hover table-bordered" role="grid" aria-describedby="user-list-page-info">
                <thead>
                    <th class="text-center">Operations</th>
                    <th>img</th>
                    <th>Category</th>
                    <th>Posted By</th>
                    <th>Title</th>


                </thead>
                <tbody>
                    
                </tbody>
            </table>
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
        window.call_datatable = function() {
            if ($("#ss-datatable").length) {
                $('#ss-datatable').dataTable().fnDestroy()
            }

            let dbtable = $('#ss-datatable').DataTable({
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
                    return: true,
                },


                "processing": true,
                "serverSide": true,

                "order": [],
                "ajax": {
                    url: '<?= base_url("api/admin/datatables/news") ?>',
                    type: "POST",
                    data: {
                        datetype: $('#ss-datetype').val(),
                        from_date: $('#ss-from').val(),
                        to_date: $('#ss-to').val(),
                        category: $('#ss-category').val(),
                        posted_by: $('#ss-posted-by').val(),

                    }
                },



                orderClasses: true,
                searchable: true,
                perPage: 10,
                lengthMenu: [
                    [10, 20, 30, 40, 50, -1],
                    [10, 20, 30, 40, 50, "All"]
                ],
                dom: "<'dataTable-top'<'dataTable-dropdown'l><'dataTable-export'B><'dataTable-search'f>><'dataTable-container'<'col-sm-12'tr>><'dataTable-bottom'<'dataTable-info'i><'dataTable-pagination'p>>",
                buttons: [{
                    extend: 'excel',
                    className: 'btn py-1 px-3 text-[11.5px] text-black dark:text-white border hover:bg-lightgreen-100 dark:hover:bg-lightgreen-100 border-lightgreen-100 bg-transparent hover:text-black ',
                    text: 'Excel',
                    exportOptions: {
                        columns: [2, 3, 4]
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
                        "targets": 0,
                        "render": function(data) {
                            return `<div class="flex flex-row gap-3">
                                    <a href="/admin/news/show/${data}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewbox="0 0 256 256">
                                            <path d="M247.31,124.76c-.35-.79-8.82-19.58-27.65-38.41C194.57,61.26,162.88,48,128,48S61.43,61.26,36.34,86.35C17.51,105.18,9,124,8.69,124.76a8,8,0,0,0,0,6.5c.35.79,8.82,19.57,27.65,38.4C61.43,194.74,93.12,208,128,208s66.57-13.26,91.66-38.34c18.83-18.83,27.3-37.61,27.65-38.4A8,8,0,0,0,247.31,124.76ZM128,192c-30.78,0-57.67-11.19-79.93-33.25A133.47,133.47,0,0,1,25,128,133.33,133.33,0,0,1,48.07,97.25C70.33,75.19,97.22,64,128,64s57.67,11.19,79.93,33.25A133.46,133.46,0,0,1,231.05,128C223.84,141.46,192.43,192,128,192Zm0-112a48,48,0,1,0,48,48A48.05,48.05,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160Z"></path>
                                        </svg>

                                    </a>
                                    <a href="/admin/news/edit/${data}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 256 256">
                                            <path d="M229.66,58.34l-32-32a8,8,0,0,0-11.32,0l-96,96A8,8,0,0,0,88,128v32a8,8,0,0,0,8,8h32a8,8,0,0,0,5.66-2.34l96-96A8,8,0,0,0,229.66,58.34ZM124.69,152H104V131.31l64-64L188.69,88ZM200,76.69,179.31,56,192,43.31,212.69,64ZM224,120v88a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V48A16,16,0,0,1,48,32h88a8,8,0,0,1,0,16H48V208H208V120a8,8,0,0,1,16,0Z"></path>
                                        </svg>
                                    </a>
                                    <a href="/admin/news/delete/${data}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 256 256">
                                            <path d="M216,48H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM192,208H64V64H192ZM80,24a8,8,0,0,1,8-8h80a8,8,0,0,1,0,16H88A8,8,0,0,1,80,24Z"></path>
                                        </svg>
                                    </a>
                                </div>`

                        }
                    },
                    {
                        "targets": 1,
                        "render": function(data) {
                            return `<img  class="image-thumb" loading="lazy" src="${data}" alt="">`

                        }
                    }
                ]
            });
        }
        call_datatable();

        $('.reload-datatable').click(call_datatable);
    });
</script>

<?= $this->endSection() ?>