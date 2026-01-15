<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png" />
    <link rel="icon" type="image/png" href="../assets/img/favicon.png" />
    <title>Reset Password Admin</title>
    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="<?= base_url('assets/css/nucleo-icons.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/css/nucleo-svg.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/css/argon-dashboard-tailwind.css?v=1.0.1') ?>" rel="stylesheet" />
  </head>

  <body class="m-0 font-sans antialiased font-normal bg-white text-start text-base leading-default text-slate-500">
    <main class="mt-0 transition-all duration-200 ease-in-out">
      <section>
        <div class="relative flex items-center min-h-screen p-0 overflow-hidden bg-center bg-cover">
          <div class="container z-1">
            <div class="flex flex-wrap -mx-3">
              <!-- Form container -->
              <div class="flex flex-col w-full max-w-full px-3 mx-auto lg:mx-0 shrink-0 md:flex-0 md:w-7/12 lg:w-5/12 xl:w-4/12">
                <div class="relative flex flex-col min-w-0 break-words bg-transparent border-0 shadow-none lg:py-4 rounded-2xl bg-clip-border">
                  <div class="p-6 pb-0 mb-0">
                    <h4 class="font-bold text-center">Reset Password Admin</h4>
                    <p class="mb-0 text-center text-sm">Masukkan password baru untuk akun admin Anda</p>
                  </div>
                  <div class="flex-auto p-6">
                    <?php if (session()->getFlashdata('error')): ?>
                      <p class="text-red-500 text-sm mb-3"><?= session()->getFlashdata('error') ?></p>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('success')): ?>
                      <p class="text-green-500 text-sm mb-3"><?= session()->getFlashdata('success') ?></p>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('admin/reset-password') ?>">
                      <input type="hidden" name="user_id" value="<?= $userId ?>">

                      <div class="mb-4">
                        <input type="password" name="password" placeholder="Password Baru"
                          class="focus:shadow-primary-outline text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding p-3 font-normal text-gray-700 placeholder:text-gray-500 focus:border-blue-500 focus:outline-none"
                          required />
                      </div>

                      <div class="mb-4">
                        <input type="password" name="password_confirm" placeholder="Konfirmasi Password"
                          class="focus:shadow-primary-outline text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding p-3 font-normal text-gray-700 placeholder:text-gray-500 focus:border-blue-500 focus:outline-none"
                          required />
                      </div>

                      <div class="text-center">
                        <button type="submit"
                          class="inline-block w-full px-16 py-3.5 mt-2 mb-0 font-bold leading-normal text-center text-white align-middle transition-all bg-gradient-to-tl from-zinc-800 to-zinc-700 border-0 rounded-lg cursor-pointer hover:-translate-y-px active:opacity-85 hover:shadow-xs text-sm ease-in tracking-tight-rem shadow-md bg-150 bg-x-25">
                          Simpan Password
                        </button>
                      </div>
                    </form>
                  </div>

                  <div class="border-black/12.5 rounded-b-2xl border-t-0 border-solid p-6 text-center pt-0 px-1 sm:px-6">
                    <p class="mx-auto mb-6 leading-normal text-sm">
                      Kembali ke <a href="<?= base_url('login') ?>" class="font-semibold text-blue-500 hover:text-blue-700">Login</a>
                    </p>
                  </div>
                </div>
              </div>

              <!-- Image container -->
              <div class="absolute top-0 right-0 flex-col justify-center hidden w-6/12 h-full max-w-full px-3 pr-0 my-auto text-center flex-0 lg:flex">
                <div class="relative flex flex-col justify-center h-full bg-cover px-24 m-4 overflow-hidden rounded-xl" style="background-image: url('<?= base_url('assets/img/gambarlogin.png') ?>');">
                  <span class="absolute top-0 left-0 w-full h-full bg-center bg-cover bg-gradient-to-tl from-green-700 to-emerald-500 opacity-60"></span>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section>
    </main>

    <footer class="py-12">
      <div class="container">
        <div class="flex flex-wrap -mx-3">
          <div class="w-8/12 max-w-full px-3 mx-auto mt-1 text-center flex-0">
            <p class="mb-0 text-slate-400">
              Copyright ©
              <script>document.write(new Date().getFullYear());</script>
              Sekolah Alam IT Al-Kautsar
            </p>
          </div>
        </div>
      </div>
    </footer>

    <script src="<?= base_url('assets/js/plugins/perfect-scrollbar.min.js') ?>" async></script>
    <script src="<?= base_url('assets/js/argon-dashboard-tailwind.js?v=1.0.1') ?>" async></script>
  </body>
</html>
