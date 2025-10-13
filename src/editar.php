<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Actualizar Vendedor</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style>
    /* Animaciones y mejoras visuales */
    .form-container {
      transition: all 0.3s ease;
    }
    
    .form-input {
      transition: all 0.2s ease;
    }
    
    .form-input:focus {
      transform: translateY(-1px);
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    .update-btn {
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .update-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    .update-btn:active {
      transform: translateY(0);
    }
    
    .update-btn::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 5px;
      height: 5px;
      background: rgba(255, 255, 255, 0.5);
      opacity: 0;
      border-radius: 100%;
      transform: scale(1, 1) translate(-50%);
      transform-origin: 50% 50%;
    }
    
    .update-btn:focus:not(:active)::after {
      animation: ripple 1s ease-out;
    }
    
    @keyframes ripple {
      0% {
        transform: scale(0, 0);
        opacity: 0.5;
      }
      100% {
        transform: scale(20, 20);
        opacity: 0;
      }
    }
    
    /* Efecto de partículas en el fondo */
    .particles-bg {
      position: relative;
      overflow: hidden;
    }
    
    .particles-bg::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.1) 0%, transparent 50%);
      z-index: -1;
    }
    
    /* Mejoras para móviles */
    @media (max-width: 640px) {
      .mobile-padding {
        padding-left: 1rem;
        padding-right: 1rem;
      }
      
      .mobile-text {
        font-size: 1.875rem;
      }
    }
    
    /* Estados de validación */
    .input-error {
      border-color: #f87171;
      box-shadow: 0 0 0 2px rgba(248, 113, 113, 0.2);
    }
    
    .input-success {
      border-color: #34d399;
      box-shadow: 0 0 0 2px rgba(52, 211, 153, 0.2);
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-start p-4 md:p-6">
  <header class="w-full max-w-4xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white text-center py-4 rounded-xl shadow-lg mb-4 md:mb-6">
    <h1 class="text-xl md:text-2xl font-bold">Gestión de Vendedores</h1>
    <p class="text-blue-100 text-sm mt-1">Sistema de administración</p>
  </header>
  
  <main class="w-full max-w-4xl bg-white p-4 md:p-6 rounded-xl shadow-md form-container">
    <?php
    include 'conex.php';

    // Verificar si hay un id en la URL
    if (isset($_GET['edi_id'])) {
        $id = $_GET['edi_id'];
        $sql = "SELECT * FROM vendedor WHERE id='$id'";
        $resultado = mysqli_query($conexion, $sql);
        $row = mysqli_fetch_assoc($resultado);
        
        if (!$row) {
            echo '
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
                <p class="font-semibold">Vendedor no encontrado</p>
                <p class="text-sm mt-1">El vendedor que intentas editar no existe.</p>
                <a href="index.php" class="inline-block mt-3 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm">
                    Volver a la lista
                </a>
            </div>
            ';
            exit();
        }
    } else {
        echo '
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <p class="font-semibold">ID no especificado</p>
            <p class="text-sm mt-1">No se ha especificado qué vendedor editar.</p>
            <a href="index.php" class="inline-block mt-3 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors text-sm">
                Volver a la lista
            </a>
        </div>
        ';
        exit();
    }
    ?>

    <div class="isolate bg-gradient-to-br from-gray-900 to-indigo-900 px-4 md:px-6 py-6 md:py-8 rounded-xl particles-bg">
      <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" 
             class="relative left-1/2 -z-10 aspect-1155/678 w-144.5 max-w-none -translate-x-1/2 rotate-30 bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%-40rem)] sm:w-288.75"></div>
      </div>
      
      <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-2xl md:text-4xl font-semibold tracking-tight text-balance text-white mobile-text">Actualizar datos de Vendedor</h2>
        <p class="mt-2 text-sm md:text-lg text-gray-300">Editando: <span class="text-indigo-300 font-semibold"><?php echo htmlspecialchars($row['vendedor']); ?></span></p>
      </div>
      
      <form action="actualizar.php" method="post" class="mx-auto mt-10 md:mt-16 max-w-xl" id="updateForm">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
        
        <div class="grid grid-cols-1 gap-x-6 gap-y-4 md:gap-x-8 md:gap-y-6 sm:grid-cols-2">
          <!-- ID (solo lectura) -->
          <div class="sm:col-span-2">
            <label for="id_display" class="block text-sm font-semibold text-white">ID del Vendedor</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="text" 
                     id="id_display" 
                     value="<?php echo htmlspecialchars($row['id']); ?>" 
                     disabled 
                     class="form-input block w-full rounded-md bg-gray-700/50 px-3 py-2 text-gray-300 outline-1 -outline-offset-1 outline-white/10 cursor-not-allowed" />
              <p class="text-xs text-gray-400 mt-1">El ID no se puede modificar</p>
            </div>
          </div>
          
          <!-- Vendedor -->
          <div class="sm:col-span-2">
            <label for="nombre" class="block text-sm font-semibold text-white">Nombre del Vendedor</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="text" 
                     id="nombre" 
                     name="nombre" 
                     value="<?php echo htmlspecialchars($row['vendedor']); ?>" 
                     required 
                     class="form-input block w-full rounded-md bg-white/5 px-3 py-2 text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 transition-all duration-200" 
                     placeholder="Nombre completo del vendedor" />
            </div>
          </div>
          
          <!-- Dirección -->
          <div class="sm:col-span-2">
            <label for="direccion" class="block text-sm font-semibold text-white">Dirección</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="text" 
                     id="direccion" 
                     name="direccion" 
                     value="<?php echo htmlspecialchars($row['direccion']); ?>" 
                     required 
                     class="form-input block w-full rounded-md bg-white/5 px-3 py-2 text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 transition-all duration-200" 
                     placeholder="Dirección completa" />
            </div>
          </div>
          
          <!-- Fecha -->
          <div class="sm:col-span-2">
            <label for="fecha" class="block text-sm font-semibold text-white">Fecha de Venta</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="date" 
                     id="fecha" 
                     name="fecha" 
                     value="<?php echo htmlspecialchars($row['fechaventa']); ?>" 
                     required 
                     class="form-input block w-full rounded-md bg-white/5 px-3 py-2 text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 transition-all duration-200" />
            </div>
          </div>
        </div>
        
        <!-- Botones de acción -->
        <div class="mt-8 md:mt-10 space-y-4 md:space-y-0 md:flex md:gap-4">
          <button type="submit" 
                  class="update-btn w-full md:flex-1 rounded-md bg-gradient-to-r from-indigo-500 to-purple-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-xs hover:from-indigo-600 hover:to-purple-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
            <span class="flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Actualizar Vendedor
            </span>
          </button>
          
          <a href="detalle.php?det_id=<?php echo htmlspecialchars($row['id']); ?>" 
             class="w-full md:flex-1 rounded-md bg-gray-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white hover:bg-gray-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 flex items-center justify-center transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Cancelar
          </a>
        </div>
        
        <!-- Enlace para volver a la lista -->
        <div class="mt-4 text-center">
          <a href="index.php" class="inline-flex items-center text-sm text-gray-300 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
            </svg>
            Volver a la lista de vendedores
          </a>
        </div>
      </form>
    </div>
  </main>

  <script>
    // Mejoras de UX
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('updateForm');
      const inputs = form.querySelectorAll('input[required]');
      
      // Validación en tiempo real
      inputs.forEach(input => {
        input.addEventListener('blur', function() {
          if (!this.value.trim()) {
            this.classList.add('input-error');
            this.classList.remove('input-success');
          } else {
            this.classList.remove('input-error');
            this.classList.add('input-success');
          }
        });
        
        input.addEventListener('input', function() {
          if (this.value.trim()) {
            this.classList.remove('input-error');
            this.classList.add('input-success');
          }
        });
      });
      
      // Confirmación antes de enviar
      form.addEventListener('submit', function(e) {
        let valid = true;
        const emptyFields = [];
        
        inputs.forEach(input => {
          if (!input.value.trim()) {
            valid = false;
            input.classList.add('input-error');
            emptyFields.push(input.previousElementSibling.textContent.trim());
          }
        });
        
        if (!valid) {
          e.preventDefault();
          const fieldNames = emptyFields.join(', ');
          alert(`Por favor, complete los siguientes campos: ${fieldNames}`);
          return false;
        }
        
        // Confirmación adicional
        if (!confirm('¿Estás seguro de que deseas actualizar la información de este vendedor?')) {
          e.preventDefault();
          return false;
        }
        
        // Mostrar indicador de carga
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = `
          <svg class="animate-spin h-4 w-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Actualizando...
        `;
        submitBtn.disabled = true;
        
        // Restaurar después de 3 segundos (por si hay error)
        setTimeout(() => {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }, 3000);
      });
      
      // Establecer fecha mínima (opcional)
      const fechaInput = document.getElementById('fecha');
      if (fechaInput) {
        const today = new Date().toISOString().split('T')[0];
        fechaInput.setAttribute('max', today);
      }
    });
  </script>
</body>
</html>