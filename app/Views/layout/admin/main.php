<!DOCTYPE html>
<html x-data="main" class="">

<?php
// $session = session();

$username = $session->username;
$firstname = $session->firstname;
$firstletter = $firstname[0];
$lastname = $session->lastname;
$user_type = $session->user_type;
$email = $session->email;
$token = $session->token;
$user_role = $session->user_role;
$user_id = $session->user_id;
$uri = service('uri');

?>

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Admin management" />
    <meta name="author" content="Skymatrimony" />

    <title><?= $title ?></title>

    <link rel="shortcut icon" href="<?= base_url() ?>favicon.ico" />

    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>admin/assets/css/style.css" />
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>

    <?= $this->renderSection('head') ?>
    <style>
        #toolbarContainer{
            display: none !important;
        }
    </style>
</head>

<body x-data="main" class="antialiased relative font-inter bg-white dark:bg-black text-black dark:text-white text-sm font-normal overflow-x-hidden vertical right-sidebar" :class="[ $store.app.sidebar ? 'toggle-sidebar' : '', $store.app.menu, $store.app.layout]">

    <div x-cloak class="fixed inset-0 bg-[black]/60 z-40 lg:hidden" :class="{'hidden' : !$store.app.sidebar}" @click="$store.app.toggleSidebar()"></div>


    <div x-cloak class="fixed inset-0 bg-[black]/60 z-50 " :class="{'hidden' : !$store.app.rightsidebar}" @click="$store.app.rightSidebar()"></div>


    <div class="main-container navbar-sticky flex" :class="[$store.app.navbar]">

        <nav class="sidebar fixed top-0 bottom-0 z-40 flex-none w-[212px] border-r border-black/10 dark:border-white/10 transition-all duration-300">
            <div class="bg-indigo-300 dark:bg-black h-full">

                <div class="flex p-4">
                    <a href="<?= base_url("admin/dashboard") ?>" class="main-logo">
                        <img src="<?= base_url() ?>frontend/assets/images/logo.png" alt="logo" class="block dark:hidden rounded " width="80px" />
                        <img src="<?= base_url() ?>frontend/assets/images/logo.png" alt="logo" class="hidden dark:block rounded" />
                    </a>
                    <p class="head-logo-name">Sky Matrimony</p>
                </div>

                <?php include_once 'sidebar/rolebar.php'; ?>

            </div>
        </nav>


        <div class="main-content flex-1">

            <div class="border-b border-black/10 dark:border-white/10 py-[22px] px-7 flex items-center bg-indigo-300 justify-between">
                <div class="flex items-center gap-2">
                    <button type="button" class="text-white text-lg" @click="$store.app.toggleSidebar()">
                        <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.125 20.25C6.95921 20.25 6.80029 20.1842 6.68303 20.067C6.56584 19.9497 6.5 19.7908 6.5 19.625V8.375C6.5 8.20921 6.56584 8.05029 6.68303 7.93303C6.80029 7.81584 6.95921 7.75 7.125 7.75H10.875V20.25H7.125Z" fill="currentColor" fill-opacity="0.1" />
                            <path d="M10.25 7.75V20.25C10.25 20.5952 10.5298 20.875 10.875 20.875C11.2202 20.875 11.5 20.5952 11.5 20.25V7.75C11.5 7.40482 11.2202 7.125 10.875 7.125C10.5298 7.125 10.25 7.40482 10.25 7.75Z" fill="currentColor" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5.875 8.375C5.875 8.375 5.875 7.85723 6.24112 7.49112C6.24112 7.49112 6.60723 7.125 7.125 7.125H20.875C20.875 7.125 21.3928 7.125 21.7589 7.49112C21.7589 7.49112 22.125 7.85723 22.125 8.375V19.625C22.125 19.625 22.125 20.1428 21.7589 20.5089C21.7589 20.5089 21.3928 20.875 20.875 20.875H7.125C7.125 20.875 6.60723 20.875 6.24112 20.5089C6.24112 20.5089 5.875 20.1428 5.875 19.625V8.375ZM7.125 8.375V19.625H20.875V8.375H7.125Z" fill="currentColor" />
                            <path d="M6.5 10.875H8.375C8.72018 10.875 9 10.5952 9 10.25C9 9.90482 8.72018 9.625 8.375 9.625H6.5C6.15482 9.625 5.875 9.90482 5.875 10.25C5.875 10.5952 6.15482 10.875 6.5 10.875Z" fill="currentColor" />
                            <path d="M6.5 13.375H8.375C8.72018 13.375 9 13.0952 9 12.75C9 12.4048 8.72018 12.125 8.375 12.125H6.5C6.15482 12.125 5.875 12.4048 5.875 12.75C5.875 13.0952 6.15482 13.375 6.5 13.375Z" fill="currentColor" />
                            <path d="M6.5 15.875H8.375C8.72018 15.875 9 15.5952 9 15.25C9 14.9048 8.72018 14.625 8.375 14.625H6.5C6.15482 14.625 5.875 14.9048 5.875 15.25C5.875 15.5952 6.15482 15.875 6.5 15.875Z" fill="currentColor" />
                        </svg>
                    </button>

                    <div class="hidden sm:block">
                        <nav aria-label="breadcrumb" class="w-full py-1 px-2">
                            <ol class="flex space-x-3">

                                <li class="flex items-center space-x-1">
                                    <a href="javaScript:;" class="flex items-center px-3  text-lg text-white"><?= $title ?></a>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <div class="flex items-center gap-5">
                    <div class="flex items-center gap-2">
                        <div class="profile" x-data="dropdown" @click.outside="open = false">
                            <button type="button" class="flex items-center gap-1.5 xl:gap-0 text-white" @click="toggle()">
                                <img class="h-7 w-7 rounded-full xl:mr-2" src="<?= base_url() ?>admin/assets/images/byewind-avatar.png" alt="Header Avatar" />
                                <span class="fw-medium hidden xl:block text-white px-2"><?= $firstname . " " . $lastname ?></span>
                                <svg class="w-4 h-4" width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.70711 11.2929C6.51957 11.1054 6.26522 11 6 11C5.73478 11 5.48043 11.1054 5.29289 11.2929C5.10536 11.4804 5 11.7348 5 12C5 12.2652 5.10536 12.5196 5.29289 12.7071L15.2929 22.7071C15.6834 23.0976 16.3166 23.0976 16.7071 22.7071L26.7071 12.7071C26.8946 12.5196 27 12.2652 27 12C27 11.7348 26.8946 11.4804 26.7071 11.2929C26.5196 11.1054 26.2652 11 26 11C25.7348 11 25.4804 11.1054 25.2929 11.2929L16 20.5858L6.70711 11.2929Z" fill="currentColor" />
                                </svg>
                            </button>
                            <ul x-cloak x-show="open" x-transition x-transition.duration.300ms>
                                <li>
                                    <div class="flex items-center !p-1">
                                        <div class="flex-none">
                                            <img class="h-7 w-7 rounded-full object-cover" src="<?= base_url() ?>admin/assets/images/byewind-avatar.png" alt="image" />
                                        </div>
                                        <div class="pl-2">
                                            <a class=" text-white text-xs" href="javaScript:;"><span class="__cf_email__"><?= $email ?></span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="h-px bg-white block my-1"></li>
                               
                                <li>
                                    <a href="<?= base_url('auth/logout') ?>" class="text-white flex items-center">
                                        <svg class="w-4 h-4 mr-2" width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M25.5858 16L21.0433 20.5425C20.8557 20.7301 20.75 20.9848 20.75 21.25C20.75 21.266 20.7504 21.282 20.7512 21.298C20.7631 21.5464 20.8671 21.7813 21.0429 21.9571C21.2304 22.1446 21.4848 22.25 21.75 22.25C22.0152 22.25 22.2696 22.1446 22.4571 21.9571L27.7071 16.7071C27.8946 16.5196 28 16.2652 28 16C28 15.7348 27.8946 15.4804 27.7071 15.2929L22.4572 10.043C22.2696 9.85536 22.0152 9.75 21.75 9.75C21.4848 9.75 21.2304 9.85536 21.0429 10.0429C20.8554 10.2304 20.75 10.4848 20.75 10.75C20.75 11.0152 20.8554 11.2696 21.0429 11.4571L25.5858 16Z" fill="currentcolor" />
                                            <path d="M13 17H27C27.5523 17 28 16.5523 28 16C28 15.4477 27.5523 15 27 15H13C12.4477 15 12 15.4477 12 16C12 16.5523 12.4477 17 13 17Z" fill="currentcolor" />
                                            <path d="M6 6H13C13.5523 6 14 5.55228 14 5C14 4.44772 13.5523 4 13 4H6C5.17157 4 4.58579 4.58579 4.58579 4.58579C4 5.17157 4 6 4 6V26C4 26.8284 4.58579 27.4142 4.58579 27.4142C5.17157 28 6 28 6 28H13C13.5523 28 14 27.5523 14 27C14 26.4477 13.5523 26 13 26H6V6Z" fill="currentcolor" />
                                        </svg>
                                        Sign Out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>


            <div class="h-[calc(100vh-73px)] overflow-y-auto overflow-x-hidden">
                <div class="p-4 sm:p-7 min-h-[calc(100vh-145px)]">
                    <?= $this->renderSection('content') ?>
                </div>

                <footer class="p-7 bg-white dark:bg-black flex flex-wrap items-center justify-center sm:justify-between gap-3">
                    <p class="text-xs text-black/40 dark:text-white/40">&copy; 2025 <?= env('app.name') ?></p>
                    <ul class="flex items-center text-black/40 dark:text-white/40 text-xs">
                        <!-- <li><a href="/about" class="px-2 py-1 hover:text-black dark:hover:text-white transition-all duration-300">About</a>
                        </li>
                        <li><a href="/support" class="px-2 py-1 hover:text-black dark:hover:text-white transition-all duration-300">Support</a>
                        </li>
                        <li><a href="/contact" class="px-2 py-1 hover:text-black dark:hover:text-white transition-all duration-300">Contact
                                Us</a></li> -->
                    </ul>
                </footer>
            </div>
        </div>
    </div>




    <script src="<?= base_url() ?>admin/assets/js/alpine-collaspe.min.js"></script>
    <script src="<?= base_url() ?>admin/assets/js/alpine-persist.min.js"></script>
    <script src="<?= base_url() ?>admin/assets/js/alpine.min.js" defer></script>

    <!-- <script src="<?= base_url() ?>admin/assets/js/apexcharts.js"></script> -->
    <!-- <script src="<?= base_url() ?>admin/assets/js/apexcharts-main.js"></script> -->

    <script src="<?= base_url() ?>admin/assets/js/custom.js"></script>

    <?= $this->renderSection('footer') ?>
</body>

</html>