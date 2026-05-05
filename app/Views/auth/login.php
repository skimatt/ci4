<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Panel Akses</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
  body {
    font-family: 'Inter', sans-serif;
    background-color: #f8fafc;
  }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">

  <div class="w-full max-w-md bg-white border border-slate-200/60 rounded-2xl shadow-sm p-8 md:p-10">

    <div class="flex flex-col items-center mb-8">
      <div
        class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold mb-4 shadow-md shadow-indigo-200">
        A
      </div>
      <h2 class="text-xl font-semibold text-slate-800 tracking-tight">Masuk ke Sistem</h2>
      <p class="text-xs text-slate-400 mt-1">Gunakan kredensial yang valid untuk melanjutkan</p>
    </div>

    <?php if(session()->getFlashdata('msg')): ?>
    <div class="mb-5 p-3.5 bg-red-50 border border-red-200 rounded-lg text-xs text-red-600 leading-relaxed">
      <?= session()->getFlashdata('msg') ?>
    </div>
    <?php endif; ?>

    <form action="<?= base_url('/login/process') ?>" method="post">
      <?= csrf_field() ?>

      <div class="space-y-4">
        <div>
          <label for="email" class="block text-xs font-medium text-slate-600 mb-1.5">Email</label>
          <input type="email" name="email" id="email"
            class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all placeholder:text-slate-400"
            placeholder="nama@email.com" required>
        </div>

        <div>
          <label for="password" class="block text-xs font-medium text-slate-600 mb-1.5">Password</label>
          <input type="password" name="password" id="password"
            class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all placeholder:text-slate-400"
            placeholder="••••••••" required>
        </div>
      </div>

      <button type="submit"
        class="w-full mt-6 py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm shadow-indigo-100 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
        Masuk
      </button>
    </form>

    <div class="mt-8 text-center border-t border-slate-100 pt-6">
      <p class="text-xs text-slate-400">&copy; <?= date('Y') ?> Management System. All Rights Reserved.</p>
    </div>
  </div>

</body>

</html>