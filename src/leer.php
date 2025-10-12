<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lista de Vendedores</title>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style>
    /* Transiciones suaves para cambios de tema */
    * {
      transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }
  </style>
  <script>
    // Inicializar tema al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
      initializeTheme();
    });

    // Función para inicializar el tema
    function initializeTheme() {
      const savedTheme = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      
      // Si hay un tema guardado, usarlo; de lo contrario, usar la preferencia del sistema
      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        document.documentElement.classList.add('dark');
        updateThemeIcon('dark');
      } else {
        document.documentElement.classList.remove('dark');
        updateThemeIcon('light');
      }
    }

    // Función para cambiar entre temas
    function toggleTheme() {
      if (document.documentElement.classList.contains('dark')) {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
        updateThemeIcon('light');
      } else {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
        updateThemeIcon('dark');
      }
    }

    // Función para actualizar el ícono del botón de tema
    function updateThemeIcon(theme) {
      const themeButton = document.getElementById('theme-toggle');
      if (themeButton) {
        if (theme === 'dark') {
          themeButton.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
            </svg>
            <span>Modo Claro</span>
          `;
          themeButton.setAttribute('aria-label', 'Cambiar a modo claro');
        } else {
          themeButton.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
            </svg>
            <span>Modo Oscuro</span>
          `;
          themeButton.setAttribute('aria-label', 'Cambiar a modo oscuro');
        }
      }
    }
  </script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-start p-6">
  <header class="w-full bg-blue-600 text-white text-center py-4 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold">Gestión de Vendedores</h1>
  </header>
  <main class="mt-6 w-full max-w-3xl bg-white p-6 rounded-lg shadow-md">

  <!-- Contenedor principal -->
  <div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
    
    <!-- Encabezado con título y botón de tema -->
    <div class="bg-indigo-600 dark:bg-indigo-800 px-6 py-4 flex justify-between items-center">
      <div class="flex items-center space-x-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a2 2 0 00-2-2h-3m-2-4h7m-7-4h7m-7 8h7m-7-4h7m-7 8h7m-7-4h7" />
        </svg>
        <h1 class="text-2xl font-bold text-white">Lista de Vendedores</h1>
      </div>
  
      <span class="inline-flex items-center rounded-md bg-blue-900 px-6 py-3 text-x font-medium text-white inset-ring inset-ring-blue-400/30"><a href="captura-datos.php">Agregar</a></span>
    </div>
    
    <!-- Tabla responsiva -->
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-gray-100 dark:bg-gray-700">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Vendedor</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Dirección</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Fecha de Venta</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
          </tr>
        </thead>
        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
          <?php
          include "conex.php";
          $sql = "SELECT * FROM vendedor";
          $con_sql = mysqli_query($conexion, $sql);
          $row_count = 0;
          
          while ($rows = mysqli_fetch_array($con_sql)) {
            $row_class = $row_count % 2 === 0 
              ? 'bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700' 
              : 'bg-gray-50 dark:bg-gray-900 hover:bg-gray-100 dark:hover:bg-gray-700';
            
            echo '
              <tr class="' . $row_class . ' transition-colors duration-150">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">' . htmlspecialchars($rows['id']) . '</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">' . htmlspecialchars($rows['vendedor']) . '</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">' . htmlspecialchars($rows['direccion']) . '</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">' . htmlspecialchars($rows['fechaventa']) . '</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-2">
                    <a href="eliminar.php?eli_id=' . htmlspecialchars($rows['id']) . '" 
                       class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs rounded-md transition-colors duration-150">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                      Eliminar
                    </a>
                    <a href="detalle.php?det_id=' . htmlspecialchars($rows['id']) . '" 
                       class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs rounded-md transition-colors duration-150">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                      Detalle
                    </a>
                  </div>
                </td>
              </tr>
            ';
            $row_count++;
          }
          
          // Si no hay registros
          if ($row_count === 0) {
            echo '
              <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <p class="mt-2 text-lg font-medium">No se encontraron vendedores</p>
                  <p class="mt-1">Agrega algunos vendedores para verlos aquí</p>
                </td>
              </tr>
            ';
          }
          ?>
        </tbody>
      </table>
    </div>
    
    <!-- Pie de página con información -->
    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-3 border-t border-gray-200 dark:border-gray-600">
      <div class="flex justify-between items-center text-sm text-gray-600 dark:text-gray-400">
        <div>
          Total de vendedores: <span class="font-medium"><?php echo $row_count; ?></span>
        </div>
        <div>
          Última actualización: <?php echo date('d/m/Y'); ?>
        </div>
      </div>
    </div>
  </div>


  







  </main>
</body>

</html>