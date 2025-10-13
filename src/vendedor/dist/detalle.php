<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detalle de Vendedor</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style>
    /* Animaciones y mejoras visuales */
    .card-hover {
      transition: all 0.3s ease;
    }
    
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .detail-item {
      transition: all 0.2s ease;
    }
    
    .detail-item:hover {
      background-color: rgba(255, 255, 255, 0.05);
      transform: translateX(5px);
    }
    
    /* Efecto de partículas mejorado */
    .particles-container {
      position: relative;
      overflow: hidden;
    }
    
    .particles-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: 
        radial-gradient(circle at 10% 20%, rgba(120, 119, 198, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255, 119, 198, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 30% 70%, rgba(120, 219, 255, 0.1) 0%, transparent 50%);
      z-index: 0;
    }
    
    /* Mejoras para móviles */
    @media (max-width: 640px) {
      .mobile-padding {
        padding-left: 1rem;
        padding-right: 1rem;
      }
      
      .mobile-text {
        font-size: 1.5rem;
      }
    }
    
    /* Scroll suave */
    html {
      scroll-behavior: smooth;
    }
    
    /* Botones con efecto mejorado */
    .btn-primary {
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
    }
    
    .btn-primary:active {
      transform: translateY(0);
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-start p-4 md:p-6">
  <header class="w-full max-w-4xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white text-center py-4 rounded-xl shadow-lg mb-4 md:mb-6">
    <h1 class="text-xl md:text-2xl font-bold">Gestión de Vendedores</h1>
    <p class="text-blue-100 text-sm mt-1">Sistema de administración</p>
  </header>
  
  <main class="w-full max-w-4xl">
    <div class="relative isolate bg-gradient-to-br from-gray-900 to-indigo-900 px-4 md:px-6 py-6 md:py-8 rounded-2xl shadow-xl particles-container card-hover">
      <!-- Efecto de partículas de fondo -->
      <div aria-hidden="true" class="absolute inset-x-0 -top-3 -z-10 transform-gpu overflow-hidden px-36 blur-3xl">
        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" 
             class="mx-auto aspect-1155/678 w-288.75 bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20"></div>
      </div>
      
      <div class="relative z-10">
        <div class="mx-auto grid max-w-lg grid-cols-1 items-center gap-y-6 sm:gap-y-0 lg:max-w-4xl lg:grid-cols-1">
          <div class="rounded-2xl bg-gray-800/80 backdrop-blur-sm p-6 md:p-8 ring-1 ring-white/10 sm:p-10 card-hover">
            <!-- Encabezado -->
            <div class="mx-auto max-w-4xl text-center mb-6 md:mb-8">
              <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-4 md:px-6 py-4 rounded-xl flex justify-between items-center shadow-lg">
                <div class="flex items-center space-x-3">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 md:h-8 md:w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  <h1 class="text-xl md:text-2xl font-bold text-white">Detalle de Vendedor</h1>
                </div>
              </div>
            </div>

            <?php
            include 'conex.php';

            if (isset($_GET['det_id'])) {
                $sql = "SELECT * FROM vendedor WHERE id='$_GET[det_id]'";
                $con_sql = mysqli_query($conexion, $sql);

                while ($rows = mysqli_fetch_assoc($con_sql)) {
                    echo '
                    <!-- Información del vendedor -->
                    <div class="text-center mb-8">
                      <div class="inline-flex items-center justify-center w-16 h-16 md:w-20 md:h-20 bg-indigo-500 rounded-full mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 md:h-10 md:w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                      <p class="text-3xl md:text-5xl font-semibold tracking-tight text-white mb-2">
                          ' . htmlspecialchars($rows['vendedor']) . '
                      </p>
                      <p class="text-gray-400 text-sm md:text-base">ID: ' . htmlspecialchars($rows['id']) . '</p>
                    </div>
                    
                    <!-- Detalles -->
                    <div class="space-y-4 md:space-y-6">
                      <!-- Vendedor -->
                      <div class="detail-item bg-gray-700/50 rounded-xl p-4 md:p-5">
                        <h3 class="text-base md:text-lg font-semibold text-indigo-400 mb-2 flex items-center">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                          </svg>
                          Información del Vendedor
                        </h3>
                        <div class="flex gap-x-3 items-center text-gray-300">
                          <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 flex-none text-indigo-400">
                            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
                          </svg>
                          ' . htmlspecialchars($rows['vendedor']) . '
                        </div>
                      </div>
                      
                      <!-- Fecha -->
                      <div class="detail-item bg-gray-700/50 rounded-xl p-4 md:p-5">
                        <h3 class="text-base md:text-lg font-semibold text-indigo-400 mb-2 flex items-center">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                          Fecha de Venta
                        </h3>
                        <div class="flex gap-x-3 items-center text-gray-300">
                          <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 flex-none text-indigo-400">
                            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
                          </svg>
                          ' . htmlspecialchars($rows['fechaventa']) . '
                        </div>
                      </div>
                      
                      <!-- Dirección -->
                      <div class="detail-item bg-gray-700/50 rounded-xl p-4 md:p-5">
                        <h3 class="text-base md:text-lg font-semibold text-indigo-400 mb-2 flex items-center">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                          </svg>
                          Dirección
                        </h3>
                        <div class="flex gap-x-3 items-start text-gray-300">
                          <svg viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 flex-none text-indigo-400 mt-0.5">
                            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
                          </svg>
                          <span class="text-sm md:text-base">' . htmlspecialchars($rows['direccion']) . '</span>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                      <a href="editar.php?edi_id=' . htmlspecialchars($rows['id']) . '" 
                         class="btn-primary flex-1 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 px-4 py-3 text-center text-sm font-semibold text-white hover:from-indigo-600 hover:to-purple-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Editar Vendedor
                      </a>
                      
                      <a href="index.php" 
                         class="flex-1 rounded-xl bg-gray-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-gray-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 flex items-center justify-center gap-2 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Volver a la Lista
                      </a>
                    </div>
                    ';
                }
            } else {
                echo '
                <div class="text-center py-8">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                  </svg>
                  <p class="text-lg font-medium text-gray-300">Vendedor no encontrado</p>
                  <p class="mt-2 text-gray-400">El vendedor solicitado no existe o ha sido eliminado.</p>
                  <a href="index.php" class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                    Volver a la lista
                  </a>
                </div>
                ';
            }
            ?>      
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    // Mejoras de UX
    document.addEventListener('DOMContentLoaded', function() {
      // Efecto de carga suave
      const cards = document.querySelectorAll('.card-hover');
      cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
          card.style.transition = 'all 0.5s ease';
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, index * 100);
      });
      
      // Confirmación antes de acciones importantes
      const editButton = document.querySelector('a[href*="editar.php"]');
      if (editButton) {
        editButton.addEventListener('click', function(e) {
          if (!confirm('¿Estás seguro de que deseas editar este vendedor?')) {
            e.preventDefault();
          }
        });
      }
    });
  </script>
</body>
</html>