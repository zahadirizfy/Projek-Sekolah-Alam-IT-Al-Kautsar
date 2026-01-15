<!-- SIDEBAR -->
<aside class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-white border-0 shadow-xl dark:shadow-none dark:bg-slate-850 max-w-64 ease-nav-brand z-990 xl:ml-6 rounded-2xl xl:left-0 xl:translate-x-0" aria-expanded="false">
  <div class="h-19">
    <i class="absolute top-0 right-0 p-4 opacity-50 cursor-pointer fas fa-times dark:text-white text-slate-400 xl:hidden" sidenav-close></i>
    <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap dark:text-white text-slate-700" href="#">
      <img src="<?= base_url('assets/img/logo-ct-dark.png') ?>" class="inline h-full max-w-full transition-all duration-200 dark:hidden ease-nav-brand max-h-8" alt="main_logo">
      <img src="<?= base_url('assets/img/logo-ct.png') ?>" class="hidden h-full max-w-full transition-all duration-200 dark:inline ease-nav-brand max-h-8" alt="main_logo">
      <span class="ml-1 font-semibold transition-all duration-200 ease-nav-brand">Menu</span>
    </a>
  </div>

  <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent">

  <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
    <ul class="flex flex-col pl-0 mb-0">

      <li class="mt-0.5 w-full">
        <a class="nav-link <?= current_url() == base_url('dashboard') ? 'bg-blue-500/13 font-semibold' : '' ?> py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
           href="<?= base_url('dashboard') ?>">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
            <i class="ni ni-tv-2 text-blue-500"></i>
          </div>
          <span class="ml-1">Dashboard</span>
        </a>
      </li>

      <li class="mt-0.5 w-full">
        <a class="nav-link py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
           href="<?= base_url('guru') ?>">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
            <i class="ni ni-single-02 text-orange-500"></i>
          </div>
          <span class="ml-1">Guru</span>
        </a>
      </li>

      <li class="mt-0.5 w-full">
        <a class="nav-link py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
           href="<?= base_url('staff') ?>">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
            <i class="ni ni-badge text-emerald-500"></i>
          </div>
          <span class="ml-1">Staff</span>
        </a>
      </li>

      <li class="mt-0.5 w-full">
        <a class="nav-link py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
           href="<?= base_url('siswa') ?>">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
            <i class="ni ni-hat-3 text-cyan-500"></i>
          </div>
          <span class="ml-1">Siswa</span>
        </a>
      </li>

      <li class="mt-0.5 w-full">
        <a class="nav-link py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
           href="<?= base_url('orangtua') ?>">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
            <i class="ni ni-circle-08 text-red-600"></i>
          </div>
          <span class="ml-1">Orang Tua</span>
        </a>
      </li>

      <li class="mt-4 w-full">
  <h6 class="pl-6 ml-2 text-xs font-bold leading-tight uppercase dark:text-white opacity-60">
    Absensi
  </h6>
</li>

<li class="mt-0.5 w-full mb-4">
  <a class="nav-link <?= str_contains(current_url(), 'absensi') ? 'bg-blue-500/13 font-semibold' : '' ?>
     py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
     href="<?= base_url('absensi') ?>">

    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
      <i class="ni ni-calendar-grid-58 text-indigo-500"></i>
    </div>

    <span class="ml-1">Absensi Guru & Staff</span>
  </a>
</li>


<li class="mt-4 w-full">
        <h6 class="pl-6 ml-2 text-xs font-bold leading-tight uppercase dark:text-white opacity-60">Data Master</h6>
      </li>

<li class="mt-0.5 w-full">
  <a class="nav-link <?= str_contains(current_url(), 'kelas') ? 'bg-blue-500/13 font-semibold' : '' ?>
     py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
     href="<?= base_url('kelas') ?>">

    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
      <i class="ni ni-building text-purple-500"></i>
    </div>

    <span class="ml-1">Kelas</span>
  </a>
</li>

<li class="mt-0.5 w-full mb-4">
  <a class="nav-link <?= str_contains(current_url(), 'mapel') ? 'bg-blue-500/13 font-semibold' : '' ?>
     py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
     href="<?= base_url('mapel') ?>">

    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
      <i class="fas fa-book text-yellow-500"></i>
    </div>

    <span class="ml-1">Mata Pelajaran</span>
  </a>
</li>

<li class="mt-0.5 w-full mb-4">
  <a class="nav-link <?= str_contains(current_url(), 'tahun-ajaran') ? 'bg-blue-500/13 font-semibold' : '' ?>
     py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
     href="<?= base_url('tahun-ajaran') ?>">

    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
      <i class="fas fa-calendar-alt text-green-500"></i>
    </div>

    <span class="ml-1">Tahun Ajaran</span>
  </a>
</li>

<li class="mt-0.5 w-full mb-4">
  <a class="nav-link <?= str_contains(current_url(), 'rapor') ? 'bg-blue-500/13 font-semibold' : '' ?>
     py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
     href="<?= base_url('rapor') ?>">

    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
      <i class="fas fa-book-open text-blue-600"></i>
    </div>

    <span class="ml-1">E-Rapor</span>
  </a>
</li>




      <li class="mt-4 w-full">
        <h6 class="pl-6 ml-2 text-xs font-bold leading-tight uppercase dark:text-white opacity-60">Surat</h6>
      </li>

      <li class="mt-0.5 w-full">
        <a class="nav-link py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
           href="<?= base_url('surat-pengalaman') ?>">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
            <i class="ni ni-folder-17 text-slate-700"></i>
          </div>
          <span class="ml-1">Surat Pengalaman</span>
        </a>
      </li>

      <li class="mt-0.5 w-full mb-4">
        <a class="nav-link py-2.7 my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 text-sm transition-colors"
           href="<?= base_url('surat-peringatan') ?>">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg">
            <i class="ni ni-notification-70 text-red-500"></i>
          </div>
          <span class="ml-1">Surat Peringatan</span>
        </a>
      </li>

    </ul>
  </div>
</aside>
<!-- END SIDEBAR -->
