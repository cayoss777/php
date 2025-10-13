<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lista de Vendedores</title>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  
  <style>
    /* Transiciones suaves para cambios de tema */
    * {
      transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }
    
    /* Mejoras de diseño para móviles */
    @media (max-width: 768px) {
      .mobile-card {
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        margin-bottom: 1rem;
        padding: 1rem;
      }
      
      .mobile-card-header {
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 0.75rem;
        margin-bottom: 0.75rem;
      }
      
      .mobile-card-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
      }
      
      .mobile-card-label {
        font-weight: 600;
        color: #4b5563;
      }
      
      .mobile-card-value {
        color: #1f2937;
        text-align: right;
      }
      
      .mobile-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
        justify-content: center;
      }
    }
    
    /* Efectos hover mejorados */
    .hover-lift {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .hover-lift:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    /* Scrollbar personalizado */
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
    
    .dark .custom-scrollbar::-webkit-scrollbar-track {
      background: #374151;
    }
    
    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #6b7280;
    }
    
    .dark .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #9ca3af;
    }
    
    /* Animación de carga para elementos vacíos */
    @keyframes pulse {
      0%, 100% {
        opacity: 1;
      }
      50% {
        opacity: 0.5;
      }
    }
    
    .loading-pulse {
      animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    /* Estilos para el botón de tema mejorado */
    .theme-toggle {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      background-color: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: all 0.3s ease;
    }
    
    .theme-toggle:hover {
      background-color: rgba(255, 255, 255, 0.2);
      transform: scale(1.05);
    }
  </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex flex-col items-center justify-start p-4 md:p-6">
  <header class="w-full max-w-6xl bg-gradient-to-r from-blue-600 to-indigo-700 dark:from-blue-800 dark:to-indigo-900 text-white text-center py-4 rounded-xl shadow-lg mb-6 hover-lift">
    <h1 class="text-2xl md:text-3xl font-bold">Gestión de Vendedores</h1>
    <p class="mt-2 text-blue-100">Sistema de administración de vendedores</p>
  </header>
  
  <main class="w-full max-w-6xl">
    <!-- Contenedor principal -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover-lift">
      
      <!-- Encabezado con título y botón de tema -->
      <div class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-800 dark:to-purple-800 px-4 md:px-6 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center space-x-3">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a2 2 0 00-2-2h-3m-2-4h7m-7-4h7m-7 8h7m-7-4h7m-7 8h7m-7-4h7" />
          </svg>
          <h1 class="text-xl md:text-2xl font-bold text-white">Lista de Vendedores</h1>
        </div>
        
        <div class="flex items-center gap-4">
          <button id="theme-toggle" onclick="toggleTheme()" class="theme-toggle">
            <!-- El contenido se llenará con JavaScript -->
          </button>
          
          <a href="captura-datos.php" class="inline-flex items-center gap-2 rounded-md bg-blue-900 hover:bg-blue-800 px-4 py-2 md:px-6 md:py-3 text-sm md:text-base font-medium text-white transition-colors duration-150 shadow-md hover:shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Agregar Vendedor</span>
          </a>
        </div>
      </div>
      
      <!-- Tabla responsiva - Solo visible en pantallas medianas y grandes -->
      <div class="hidden md:block overflow-x-auto custom-scrollbar">
        <table class="w-full">
          <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
              <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">ID</th>
              <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Vendedor</th>
              <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Dirección</th>
              <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Fecha de Venta</th>
              <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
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
                  <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">' . htmlspecialchars($rows['id']) . '</td>
                  <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">' . htmlspecialchars($rows['vendedor']) . '</td>
                  <td class="px-4 md:px-6 py-4 text-sm text-gray-700 dark:text-gray-300 max-w-xs truncate">' . htmlspecialchars($rows['direccion']) . '</td>
                  <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">' . htmlspecialchars($rows['fechaventa']) . '</td>
                  <td class="px-4 md:px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex space-x-2">
                      <a href="eliminar.php?eli_id=' . htmlspecialchars($rows['id']) . '" 
                         class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs rounded-md transition-colors duration-150 shadow-sm hover:shadow-md"
                         onclick="return confirmDelete()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Eliminar
                      </a>
                      <a href="detalle.php?det_id=' . htmlspecialchars($rows['id']) . '" 
                         class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs rounded-md transition-colors duration-150 shadow-sm hover:shadow-md">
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
                  <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-lg font-medium">No se encontraron vendedores</p>
                    <p class="mt-2">Agrega algunos vendedores para verlos aquí</p>
                    <a href="captura-datos.php" class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                      Agregar primer vendedor
                    </a>
                  </td>
                </tr>
              ';
            }
            ?>
          </tbody>
        </table>
      </div>
      
      <!-- Vista móvil - Solo visible en pantallas pequeñas -->
      <div class="md:hidden p-4 space-y-4">
        <?php
        // Reiniciamos el contador para la vista móvil
        mysqli_data_seek($con_sql, 0);
        $row_count = 0;
        
        while ($rows = mysqli_fetch_array($con_sql)) {
          echo '
            <div class="mobile-card bg-white dark:bg-gray-800">
              <div class="mobile-card-header">
                <div class="mobile-card-row">
                  <span class="mobile-card-label">ID:</span>
                  <span class="mobile-card-value font-medium">' . htmlspecialchars($rows['id']) . '</span>
                </div>
                <div class="mobile-card-row">
                  <span class="mobile-card-label">Vendedor:</span>
                  <span class="mobile-card-value">' . htmlspecialchars($rows['vendedor']) . '</span>
                </div>
              </div>
              
              <div class="space-y-2">
                <div class="mobile-card-row">
                  <span class="mobile-card-label">Dirección:</span>
                  <span class="mobile-card-value text-right">' . htmlspecialchars($rows['direccion']) . '</span>
                </div>
                <div class="mobile-card-row">
                  <span class="mobile-card-label">Fecha de Venta:</span>
                  <span class="mobile-card-value">' . htmlspecialchars($rows['fechaventa']) . '</span>
                </div>
              </div>
              
              <div class="mobile-actions">
                <a href="eliminar.php?eli_id=' . htmlspecialchars($rows['id']) . '" 
                   class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-xs rounded-md transition-colors duration-150 shadow-sm"
                   onclick="return confirmDelete()">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                  Eliminar
                </a>
                <a href="detalle.php?det_id=' . htmlspecialchars($rows['id']) . '" 
                   class="inline-flex items-center px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs rounded-md transition-colors duration-150 shadow-sm">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  Detalle
                </a>
              </div>
            </div>
          ';
          $row_count++;
        }
        
        // Si no hay registros
        if ($row_count === 0) {
          echo '
            <div class="mobile-card bg-white dark:bg-gray-800 text-center py-8">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <p class="text-lg font-medium text-gray-700 dark:text-gray-300">No se encontraron vendedores</p>
              <p class="mt-2 text-gray-500 dark:text-gray-400">Agrega algunos vendedores para verlos aquí</p>
              <a href="captura-datos.php" class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                Agregar primer vendedor
              </a>
            </div>
          ';
        }
        ?>
      </div>
      
      <!-- Pie de página con información -->
      <div class="bg-gray-50 dark:bg-gray-700 px-4 md:px-6 py-3 border-t border-gray-200 dark:border-gray-600">
        <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600 dark:text-gray-400 gap-2">
          <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Total de vendedores: <span class="font-medium ml-1"><?php echo $row_count; ?></span>
          </div>
          <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Última actualización: <?php echo date('d/m/Y H:i'); ?>
          </div>
        </div>
      </div>
    </div>
  </main>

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
            <span class="hidden sm:inline">Modo Claro</span>
          `;
          themeButton.setAttribute('aria-label', 'Cambiar a modo claro');
        } else {
          themeButton.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
            </svg>
            <span class="hidden sm:inline">Modo Oscuro</span>
          `;
          themeButton.setAttribute('aria-label', 'Cambiar a modo oscuro');
        }
      }
    }
    
    // Función para confirmar eliminación
    function confirmDelete() {
      return confirm('¿Estás seguro de que deseas eliminar este vendedor? Esta acción no se puede deshacer.');
    }
  </script>
</body>
</html>