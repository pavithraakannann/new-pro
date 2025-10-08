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
</style>

<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/select2.css") ?>" />
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="grid grid-cols-1 ">
    <include src="/"></include>
    <?php if (count($Dataset) == 0): ?>
        <div class="border border-black/10 dark:border-white/10 p-5 flex justify-center items-center rounded-md">
            <div>
                <p class="text-sm font-semibold">No Requests</p>
            </div>
        </div>
    <?php else: ?>
        <div x-data="basic"
            class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/10 p-5 rounded-md">
            <div class="px-2 py-1 mb-4">
                <h2 class="text-lg font-semibold">User Requests</h2>
            </div>
            <div class="">
                <table id="dt-table" class="whitespace-nowrap table-hover table-bordered">
                    <thead>
                        <th>ID</th>
                        <th>Request From</th>
                        <th>Request To</th>

                        <th>Status</th>
                        <th class="text-center">Operations</th>
                    </thead>
                    <tbody>
                        <?php foreach ($Dataset as $index => $request): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($request->user_name) ?></td>
                                <td><?= esc($request->profile_name) ?></td>
                                <?php if ($request->status == "Accepted"): ?>
                                    <td class="flex items-center text-xs text-[#4AA785] py-3">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11 8C11 9.65685 9.65685 11 8 11C6.34315 11 5 9.65685 5 8C5 6.34315 6.34315 5 8 5C9.65685 5 11 6.34315 11 8Z" fill="currentColor"></path>
                                        </svg>
                                        <p>Accepted</p>
                                    </td>
                                <?php elseif ($request->status == "Pending"): ?>
                                    <td class="flex items-center text-xs text-black/40 dark:text-white/40 py-3">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11 8C11 9.65685 9.65685 11 8 11C6.34315 11 5 9.65685 5 8C5 6.34315 6.34315 5 8 5C9.65685 5 11 6.34315 11 8Z" fill="currentColor"></path>
                                        </svg>
                                        <p>Pending</p>
                                    </td>
                                <?php elseif ($request->status == "Rejected"): ?>
                                    <td class="flex items-center text-xs text-[#FF0000] py-3">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="red" xmlns="http://www.w3.org/2000/svg">
                                            <path style="color: red !important;" d="M11 8C11 9.65685 9.65685 11 8 11C6.34315 11 5 9.65685 5 8C5 6.34315 6.34315 5 8 5C9.65685 5 11 6.34315 11 8Z" fill="currentColor"></path>
                                        </svg>
                                        <p style="color: red !important;">Rejected</p>
                                    </td>
                                <?php endif; ?>
                                <td>
                                    <div class="flex gap-1 flex-row justify-center" data-id="<?= $request->id ?>"
                                        data-username="<?= esc($request->user_name) ?>" data-profile="<?= esc($request->profile_name) ?>"
                                        data-status="<?= esc($request->status) ?>">
                                        <a href="<?= base_url("admin/management/request_profile/{$request->id}") ?>"
                                            class="nav-link group <?= nav_active("admin/management/request_profile/{$request->id}") ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="feather feather-eye">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="javascript:void(0);"
                                            class="delete-btn"
                                            data-id="<?= $request->id ?>"
                                            role="button"
                                            aria-label="Delete Request">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                                viewBox="0 0 256 256">
                                                <path
                                                    d="M216,48H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM192,208H64V64H192ZM80,24a8,8,0,0,1,8-8h80a8,8,0,0,1,0,16H88A8,8,0,0,1,80,24Z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>

                                </td>


                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif ?>
</div>
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto"
    id="delete-modal" tabindex="-1" aria-labelledby="delete-modal" data-bs-backdrop="static"
    data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 
                    rounded-lg overflow-hidden w-full max-w-lg my-8">
            <!-- Modal Header -->
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/10 
                        dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Delete Request</h5>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-5">
                <form action="<?= base_url('admin/management/delete-request') ?>"
                    method="post" data-reload="true"
                    class="flex flex-col fetch-form" enctype="multipart/form-data">

                    <!-- Warning Message -->
                    <div class="flex items-center rounded border border-lightyellow p-3 
                                justify-center text-black dark:text-white">
                        <span class="pr-2">Are you sure you want to delete this request?</span>
                    </div>

                    <!-- Hidden Input -->
                    <input type="hidden" name="id" id="delete-id">

                    <!-- Message Block -->
                    <div class="msg-block mt-4"></div>

                    <!-- Buttons -->
                    <div class="flex justify-end items-center mt-8 gap-4">
                        <button type="button" class="btn !bg-lightred !text-white close-modal"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<?= $this->endSection() ?>
<?= $this->section('footer') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
    crossorigin="anonymous"></script>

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
            current_id: null,
            __init: () => {
                const myModalEl = document.getElementById('edit-modal')
                myModalEl.addEventListener('show.bs.modal', event => {
                    try {
                        const parent = $(event.relatedTarget).parent();
                        const id = parent.data('id');

                        const username = parent.data('username');
                        const firstname = parent.data('firstname');
                        const lastname = parent.data('lastname');
                        const email = parent.data('email');

                        const telephone = parent.data('telephone');
                        const inactive = parent.data('in-active');
                        const subrole = parent.data('subrole');

                        console.log({
                            username,
                            firstname,
                            lastname,
                            email,

                            telephone,
                            inactive
                        })

                        editModal.current_id = id;

                        $("#edit-form-id").val(id);
                        $("#edit-form-username").val(username);
                        $("#edit-form-firstname").val(firstname);
                        $("#edit-form-lastname").val(lastname);
                        $("#edit-form-email").val(email);
                        $("#edit-form-telephone").val(telephone);
                        $("#edit-form-visiblity").val(inactive);
                        $("#edit-form-subrole").val(subrole);

                    } catch (error) {
                        console.warn(error)
                    }
                })
            },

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
    });
</script>
<script>
    $(document).on("click", ".delete-btn", function() {
        const requestId = $(this).data("id");
        $("#delete-id").val(requestId);
        $("#delete-modal").removeClass("hidden").addClass("show");
    });

    $(".fetch-form").on("submit", function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = new FormData(this);
        const action = form.attr("action");
        const msgBlock = form.find(".msg-block");

        msgBlock.html(""); // Clear previous messages

        $.ajax({
            url: action,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.status === "success") {
                    msgBlock.html(`
                        <div style="background-color: rgb(186 237 189/var(--tw-bg-opacity)); color: rgb(28 28 28/var(--tw-text-opacity)); padding: 10px 15px; border-radius: 5px; font-size: 14px;">
            ${res.msg}
        </div>
                    `);
                    setTimeout(() => {
                        location.reload(); // optional: remove row dynamically instead
                    }, 1500);
                } else {
                    msgBlock.html(`<div class="text-red-600 font-medium">${res.msg}</div>`);
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON?.msg || "Something went wrong.";
                msgBlock.html(`<div class="text-red-600 font-medium">${error}</div>`);
            }
        });
    });

    // Optional: close modal and reset form/message
    $(document).on("click", ".close-modal", function() {
        $("#delete-modal").addClass("hidden").removeClass("show");
        $(".fetch-form")[0].reset();
        $(".msg-block").html("");
    });
</script>


<?= $this->endSection() ?>