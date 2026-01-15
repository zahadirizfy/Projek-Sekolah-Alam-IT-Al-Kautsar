<nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mx-6 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start" navbar-main navbar-scroll="false">
    <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
        
        <!-- BREADCRUMB & PAGE TITLE -->
        <div>
            <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
                <li class="text-sm leading-normal">
                    <a class="text-white opacity-50" href="#">Pages</a>
                </li>   
                <li class="text-sm pl-2 capitalize leading-normal text-white before:float-left before:pr-2 before:text-white before:content-['/']">
                    <?= $title ?? 'Dashboard' ?>
                </li>
            </ol>
            <h6 class="mb-0 font-bold text-white capitalize"><?= $title ?? 'Dashboard' ?></h6>
        </div>

        <!-- NAV RIGHT -->
        <div class="flex items-center mt-2 grow sm:mt-0 sm:mr-6 md:mr-0 lg:flex lg:basis-auto">

            <!-- Text Sistem -->
            <div class="flex items-center md:ml-auto md:pr-4 text-white font-semibold">
                Sistem Manajemen Data Sekolah Alam (islam terpadu) Al-Kautsar
            </div>

            <ul class="flex flex-row justify-end pl-0 mb-0 list-none md-max:w-full">

                <!-- Button OPEN SIDEBAR on Mobile -->
                <li class="flex items-center xl:hidden pl-4">
                    <a href="javascript:;" class="block p-0 text-sm text-white" sidenav-trigger>
                        <div class="w-4.5 overflow-hidden">
                            <i class="block h-0.5 mb-0.75 bg-white rounded-sm"></i>
                            <i class="block h-0.5 mb-0.75 bg-white rounded-sm"></i>
                            <i class="block h-0.5 bg-white rounded-sm"></i>
                        </div>
                    </a>
                </li>

                <!-- Users Dropdown -->
                <li class="relative flex items-center px-4">
                    <button id="usersDropdownButton" class="flex items-center text-white text-sm font-medium focus:outline-none">
                        <i class="fa fa-cog mr-2"></i>
                        Users
                        <svg class="ml-1 w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="usersDropdownMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                        <a href="<?= base_url('pending-users') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors whitespace-nowrap">
                            Pending Users
                        </a>
                        <a href="<?= base_url('users') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors whitespace-nowrap">
                            Daftar User
                        </a>
                    </div>
                </li>

                <!-- Profile -->
                <li class="flex items-center">
                    <a href="<?= base_url('logout') ?>" class="block px-0 py-2 text-sm font-semibold text-white">
                        <i class="fa fa-user sm:mr-1"></i>
                        <span class="hidden sm:inline">Logout</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Script Toggle Dropdown -->
<script>
    const usersDropdownButton = document.getElementById('usersDropdownButton');
    const usersDropdownMenu = document.getElementById('usersDropdownMenu');

    usersDropdownButton.addEventListener('click', () => {
        usersDropdownMenu.classList.toggle('hidden');
        usersDropdownButton.querySelector('svg').classList.toggle('rotate-180'); // panah berputar
    });

    window.addEventListener('click', function(e) {
        if (!usersDropdownButton.contains(e.target) && !usersDropdownMenu.contains(e.target)) {
            usersDropdownMenu.classList.add('hidden');
            usersDropdownButton.querySelector('svg').classList.remove('rotate-180');
        }
    });
</script>
