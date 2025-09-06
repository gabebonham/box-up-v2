<!-- src/pages/header.php -->

<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="/BoxUp/src/js/jquery.min.js"></script>
  <title>BoxUp!</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
</head>

<body class="h-screen">
  <nav class="fixed top-0 w-full bg-gray-900 z-50">
    <div class="max-w-screen-xl mx-auto px-6 py-4 flex flex-wrap items-center justify-center">

      <!-- Logo / Home -->
      <a href="/BoxUp/src/pages/home/home.php" class="flex items-center mr-6">
        <h1 class="text-white font-medium text-2xl border-r border-white pr-2">BoxUP</h1>
        <?php if ($_SESSION["user"]["motorista"] == 1): ?>
          <h3 class="text-gray-200 opacity-80 ml-3 font-semibold">Menu de motorista</h3>
        <?php else: ?>
          <h3 class="text-gray-200 opacity-80 ml-3 font-semibold">Menu de usuário</h3>
        <?php endif; ?>
      </a>

      <!-- Botão hambúrguer para mobile -->
      <button data-collapse-toggle="navbar-default"
        type="button"
        class="md:hidden ml-auto p-2 text-gray-400 hover:text-white focus:outline-none"
        aria-controls="navbar-default"
        aria-expanded="false">
        <span class="sr-only">Open main menu</span>
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>

      <!-- Links -->
      <div class="hidden w-full md:flex md:items-center md:justify-center mt-4 md:mt-0" id="navbar-default">
        <ul class="flex flex-col md:flex-row md:space-x-8 items-center text-center">
          <li>
            <a href="/BoxUp/src/pages/suporte/index.php"
              class="block py-2 md:py-0 text-white hover:underline">
              Suporte
            </a>
          </li>
          <li>
            <a href="/BoxUp/src/pages/politicas/index.php"
              class="block py-2 md:py-0 text-white hover:underline">
              FAQ
            </a>
          </li>
          <?php if ($_SESSION["user"]["motorista"] == 1): ?>
            <li>
              <a href="/BoxUp/src/pages/mudanca/vermotorista.php"
                class="block py-2 md:py-0 text-white hover:underline">
                Minhas Mudanças
              </a>
            </li>
          <?php else: ?>
            <li>
              <a href="/BoxUp/src/pages/mudanca/ver.php"
                class="block py-2 md:py-0 text-white hover:underline">
                Minhas Mudanças
              </a>
            </li>
          <?php endif; ?>
          <li>
            <a href="/BoxUp/src/pages/geolocation/motoristas.php"
              class="block py-2 md:py-0 text-white hover:underline">
              Localização Motoristas
            </a>
          </li>

          <!-- SETA DE LOGOUT, AGORA NO CANTO DIREITO -->
          <li class="md:ml-auto">
            <a href="/BoxUp/src/pages/usuario/login.php"
              class="block p-2 bg-blue-600 hover:bg-blue-700 rounded text-white transition">
              <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-9V5" />
              </svg>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</body>