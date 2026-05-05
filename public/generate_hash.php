<?php

// Tentukan password yang ingin Anda hash
$password_asli = '123456'; 

// Generate hash menggunakan algoritma bcrypt (standar CI4 dan PHP)
$hashed_password = password_hash($password_asli, PASSWORD_DEFAULT);

?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Generator Hash Password</title>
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
  <div class="w-full max-w-lg bg-white border border-slate-200/60 rounded-2xl shadow-sm p-8">

    <h2 class="text-lg font-semibold text-slate-800 tracking-tight mb-6">Password Hash Generator</h2>

    <div class="space-y-4">
      <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Password Asli</label>
        <div class="px-3.5 py-2.5 bg-slate-50 rounded-lg border border-slate-200 text-sm font-mono text-slate-700">
          <?= htmlspecialchars($password_asli) ?>
        </div>
      </div>

      <div>
        <label class="block text-xs font-medium text-slate-500 mb-1">Hasil Bcrypt Hash</label>
        <div
          class="px-3.5 py-2.5 bg-indigo-50/40 rounded-lg border border-indigo-100 text-sm font-mono text-indigo-600 break-all select-all">
          <?= htmlspecialchars($hashed_password) ?>
        </div>
      </div>
    </div>

    <div class="mt-6 pt-6 border-t border-slate-100 flex justify-end">
      <a href="javascript:location.reload();"
        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-medium rounded-lg transition">
        Refresh/Generate Ulang
      </a>
    </div>

  </div>
</body>

</html>