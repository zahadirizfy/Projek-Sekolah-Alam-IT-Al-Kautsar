<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="w-full px-6 py-6 mx-auto">

  <!-- ROW 1 -->
  <div class="flex flex-wrap -mx-3">

    <!-- CARD 1 -->
    <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 xl:w-1/4">
  <div class="relative flex flex-col bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl">
    <div class="flex-auto p-4">
      <div class="flex flex-row -mx-3">
        <div class="flex-none w-2/3 max-w-full px-3">
          <p class="mb-0 text-sm font-semibold uppercase dark:text-white dark:opacity-60">Jumlah Siswa</p>
          <h5 class="mb-2 font-bold dark:text-white"><?= $jumlahSiswa ?></h5>
        </div>
        <div class="px-3 text-right basis-1/3">
          <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-blue-500 to-violet-500">
            <i class="ni ni-hat-3 text-lg relative top-3.5 text-white"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


    <!-- CARD 2 -->
    <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 xl:w-1/4">
  <div class="relative flex flex-col bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl">
    <div class="flex-auto p-4">
      <div class="flex flex-row -mx-3">
        <div class="flex-none w-2/3 max-w-full px-3">
          <p class="mb-0 text-sm font-semibold uppercase dark:text-white dark:opacity-60">Jumlah Guru</p>
          <h5 class="mb-2 font-bold dark:text-white"><?= $jumlahGuru ?></h5>
        </div>
        <div class="px-3 text-right basis-1/3">
          <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-red-600 to-orange-600">
            <i class="ni ni-badge text-lg relative top-3.5 text-white"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


    <!-- CARD 3 -->
   <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 xl:w-1/4">
  <div class="relative flex flex-col bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl">
    <div class="flex-auto p-4">
      <div class="flex flex-row -mx-3">
        <div class="flex-none w-2/3 max-w-full px-3">
          <p class="mb-0 text-sm font-semibold uppercase dark:text-white dark:opacity-60">Jumlah Staff</p>
          <h5 class="mb-2 font-bold dark:text-white"><?= $jumlahStaff ?></h5>
        </div>
        <div class="px-3 text-right basis-1/3">
          <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-emerald-500 to-teal-400">
            <i class="ni ni-single-copy-04 text-lg relative top-3.5 text-white"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


    <!-- CARD 4 -->
    <div class="w-full max-w-full px-3 sm:w-1/2 xl:w-1/4">
  <div class="relative flex flex-col bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl">
    <div class="flex-auto p-4">
      <div class="flex flex-row -mx-3">
        <div class="flex-none w-2/3 max-w-full px-3">
          <p class="mb-0 text-sm font-semibold uppercase whitespace-nowrap dark:text-white dark:opacity-60">
    Jumlah Orang Tua
          </p>

          <h5 class="mb-2 font-bold dark:text-white"><?= $jumlahOrtu ?></h5>
        </div>
        <div class="px-3 text-right basis-1/3">
          <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-orange-500 to-yellow-500">
            <i class="ni ni-circle-08 text-lg relative top-3.5 text-white"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


  </div>

  <!-- ROW 2 -->
  <div class="flex flex-wrap mt-6 -mx-3">

  <div class="w-full max-w-full px-3 lg:w-7/12">
  <div class="shadow-xl dark:shadow-dark-xl bg-white dark:bg-slate-850 rounded-2xl">
    <div class="p-6 pb-0">
      <h6 class="dark:text-white">Data Statistik Sekolah</h6>
      <p class="text-sm dark:text-white dark:opacity-60">
        Grafik jumlah total data - Real time
      </p>
    </div>

    <div class="p-4">
      <div class="chart-container" style="position: relative; height: 240px;">
        <canvas id="chart-bar"></canvas>
      </div>
    </div>
  </div>
</div>


    <!-- CAROUSEL -->
    <div class="w-full max-w-full px-3 lg:w-5/12">
      <div slider class="relative w-full h-full overflow-hidden rounded-2xl">

        <!-- SLIDE 1 -->
        <div slide class="absolute w-full h-full transition-all duration-500">
          <img class="object-cover h-full" src="<?= base_url('assets/img/carousel-1.jpg') ?>" alt="carousel image" />
          <div class="absolute left-0 bottom-0 text-white ml-12 pt-5 pb-5">
            <h5 class="mb-1">Saatnya Sekolah Go Digital</h5>
            <p class="opacity-80">Transformasi digital bukan pilihan, tapi kebutuhan untuk kemajuan pendidikan.</p>
          </div>
        </div>

        <!-- SLIDE 2 -->
        <div slide class="absolute w-full h-full transition-all duration-500">
          <img class="object-cover h-full" src="<?= base_url('assets/img/carousel-2.jpg') ?>" alt="carousel image" />
          <div class="absolute left-0 bottom-0 text-white ml-12 pt-5 pb-5">
            <h5 class="mb-1">Manajemen Data Lebih Efektif</h5>
            <p class="opacity-80">Pengelolaan informasi sekolah yang cepat, akurat, dan terintegrasi.</p>
          </div>
        </div>

        <!-- SLIDE 3 -->
        <div slide class="absolute w-full h-full transition-all duration-500">
          <img class="object-cover h-full" src="<?= base_url('assets/img/carousel-3.jpg') ?>" alt="carousel image" />
          <div class="absolute left-0 bottom-0 text-white ml-12 pt-5 pb-5">
            <h5 class="mb-1">Modernisasi Sistem</h5>
            <p class="opacity-80">Peralihan sistem kuno ke sistem modern mendukung efisiensi sekolah.</p>
          </div>
        </div>

        <!-- BUTTONS -->
        <button btn-next class="absolute top-6 right-4 w-10 h-10 p-2 text-lg text-white opacity-50 hover:opacity-100">
          <i class="far fa-chevron-right"></i>
        </button>
        <button btn-prev class="absolute top-6 right-16 w-10 h-10 p-2 text-lg text-white opacity-50 hover:opacity-100">
          <i class="far fa-chevron-left"></i>
        </button>

      </div>
    </div>

  </div>

 <!-- ROW 3 -->
<div class="flex flex-wrap mt-6 -mx-3">

    <!-- FAST MENU (7/12) -->
    <div class="w-full max-w-full px-3 lg:w-7/12">
        <div class="shadow-xl dark:shadow-dark-xl bg-white dark:bg-slate-850 rounded-2xl">
            
            <!-- HEADER -->
            <div class="p-5 pb-2">
    <h6 class="dark:text-white font-bold text-lg flex items-center gap-2 pl-4">
        <i class="ni ni-bullet-list-67 text-base"></i>Fast Menu
    </h6>
</div>


            <div class="p-5">

                <!-- GRID 4 MENU -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- MENU 1 -->
                    <a href="<?= base_url('assets/manual-book.pdf') ?>"
                       download
                       class="group flex items-center p-4 rounded-xl border shadow-sm bg-gradient-to-br from-blue-50 to-blue-100 dark:from-slate-800 dark:to-slate-900 hover:shadow-lg transition">

                        <div class="w-14 h-14 flex items-center justify-center bg-blue-600 text-white rounded-xl group-hover:scale-110 transition">
                            <i class="ni ni-cloud-download-95 text-2xl"></i>
                        </div>

                        <div class="ml-4">
                            <h6 class="text-start font-semibold dark:text-white">Manual Book</h6>
                            <p class="text-sm text-slate-600 dark:text-slate-300">Klik untuk unduh</p>
                        </div>

                    </a>

                    <!-- MENU 2 (FAQ) -->
                    <div class="p-4 rounded-xl border shadow-sm bg-gradient-to-br from-purple-50 to-purple-100 dark:from-slate-800 dark:to-slate-900">

                        <button onclick="toggleFaqModern()" class="flex justify-between items-center w-full">

                            <div class="flex items-center">
                                <div class="w-14 h-14 flex items-center justify-center bg-purple-600 text-white rounded-xl">
                                    <i class="ni ni-chat-round text-2xl"></i>
                                </div>

                                <div class="ml-4">
                                    <h6 class="text-start font-semibold dark:text-white">FAQ</h6>
                                    <p class="text-sm text-slate-600 dark:text-slate-300">Klik untuk membuka</p>
                                </div>
                            </div>

                            <i id="faqArrowModern" class="ni ni-bold-down text-xl transition"></i>
                        </button>

                        <!-- FAQ CONTENT -->
                        <div id="faqContentModern" class="mt-3 hidden border-t pt-3 dark:border-slate-700">
                            <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                                FAQ berisi daftar pertanyaan umum terkait sistem, fitur, dan proses yang sering ditanyakan pengguna.
                                Klik panah sekali lagi untuk menutup kembali.
                            </p>
                        </div>

                    </div>

                    <!-- MENU 3 -->
                    <a href="<?= base_url('surat-pengalaman') ?>"
                       class="group flex items-center p-4 rounded-xl border shadow-sm bg-gradient-to-br from-green-50 to-green-100 dark:from-slate-800 dark:to-slate-900 hover:shadow-lg transition">

                        <div class="w-14 h-14 flex items-center justify-center bg-green-600 text-white rounded-xl group-hover:scale-110 transition">
                            <i class="ni ni-folder-17 text-2xl"></i>
                        </div>

                        <div class="ml-4">
                            <h6 class="text-start font-semibold dark:text-white">Surat Pengalaman</h6>
                            <p class="text-sm text-slate-600 dark:text-slate-300">Klik untuk membuka</p>
                        </div>

                    </a>

                    <!-- MENU 4 -->
                    <a href="<?= base_url('surat-peringatan') ?>"
                       class="group flex items-center p-4 rounded-xl border shadow-sm bg-gradient-to-br from-red-50 to-red-100 dark:from-slate-800 dark:to-slate-900 hover:shadow-lg transition">

                        <div class="w-14 h-14 flex items-center justify-center bg-red-600 text-white rounded-xl group-hover:scale-110 transition">
                            <i class="ni ni-ui-04 text-2xl"></i>
                        </div>

                        <div class="ml-4">
                            <h6 class="text-start font-semibold dark:text-white">Surat Peringatan</h6>
                            <p class="text-sm text-slate-600 dark:text-slate-300">Klik untuk membuka</p>
                        </div>

                    </a>

                </div>

            </div>

        </div>
    </div>

    <!-- CATEGORY LIST (5/12) -->
    <div class="w-full max-w-full px-3 lg:w-5/12">
        <div class="shadow-xl dark:shadow-dark-xl bg-white dark:bg-slate-850 rounded-2xl">

            <div class="p-4 pb-0">
                <h6 class="dark:text-white">About</h6>
            </div>

         <div class="p-4">
    <p>Selamat datang di Sekolah Alam Islam Terpadu.
Kami percaya setiap anak memiliki potensi unik yang layak dikembangkan.
Pendidikan di sekolah ini menekankan pengembangan karakter, kreativitas, dan kecerdasan spiritual.
Kami mendorong siswa untuk belajar dengan rasa ingin tahu dan semangat eksplorasi.
Kegiatan di sekolah dirancang untuk menumbuhkan rasa empati, tanggung jawab, dan kerjasama.
Guru dan orang tua bekerja sama untuk mendukung pertumbuhan akademik dan pribadi setiap anak.
Lingkungan sekolah yang alami dan Islami menjadi tempat belajar yang nyaman dan menyenangkan.
Setiap pengalaman belajar dirancang untuk membentuk kebiasaan baik dan nilai-nilai kehidupan.
Kami percaya pendidikan yang holistik membantu anak menjadi generasi yang cerdas, berakhlak mulia, dan mandiri.</p>
</div>



        </div>
    </div>

</div>

<!-- FAQ SCRIPT -->
<script>
function toggleFaqModern() {
  const content = document.getElementById("faqContentModern");
  const arrow = document.getElementById("faqArrowModern");

  content.classList.toggle("hidden");
  arrow.classList.toggle("rotate-180");
}
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Ambil data dari PHP (REALTIME)
  const jumlahSiswa = <?= $jumlahSiswa ?>;
const jumlahGuru  = <?= $jumlahGuru ?>;
const jumlahStaff = <?= $jumlahStaff ?>;
const jumlahOrtu  = <?= $jumlahOrtu ?>;

const ctx = document.getElementById('chart-bar').getContext('2d');

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Siswa', 'Guru', 'Staff', 'Orang Tua'],
    datasets: [{
      data: [jumlahSiswa, jumlahGuru, jumlahStaff, jumlahOrtu],
      backgroundColor: [
        'rgba(59, 130, 246, 0.8)',
        'rgba(239, 68, 68, 0.8)',
        'rgba(16, 185, 129, 0.8)',
        'rgba(251, 146, 60, 0.8)'
      ],
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: {
        callbacks: {
          label: (ctx) => `Jumlah: ${ctx.raw}`
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          precision: 0, // hilangkan angka desimal
          callback: function(value) {
            return Number.isInteger(value) ? value : null; // tampilkan hanya bilangan bulat
          }
        }
      }
    }
  }
});

</script>




<?= $this->endSection() ?>
