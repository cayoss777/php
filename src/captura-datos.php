<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Agregar Vendedor</title>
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
    
    .submit-btn {
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    .submit-btn:active {
      transform: translateY(0);
    }
    
    .submit-btn::after {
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
    
    .submit-btn:focus:not(:active)::after {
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
    
    /* Mejoras para móviles */
    @media (max-width: 640px) {
      .mobile-padding {
        padding-left: 1rem;
        padding-right: 1rem;
      }
      
      .mobile-margin {
        margin-top: 1rem;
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
  </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-start p-4 md:p-6">
  <header class="w-full max-w-4xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white text-center py-4 rounded-xl shadow-lg mb-4 md:mb-6">
    <h1 class="text-xl md:text-2xl font-bold">Gestión de Vendedores</h1>
    <p class="text-blue-100 text-sm mt-1">Sistema de administración</p>
  </header>
  
  <main class="w-full max-w-4xl bg-white p-4 md:p-6 rounded-xl shadow-md form-container">
    <div class="isolate bg-gradient-to-br from-gray-900 to-indigo-900 px-4 md:px-6 py-6 md:py-8 rounded-xl particles-bg">
      <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
        <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" 
             class="relative left-1/2 -z-10 aspect-1155/678 w-144.5 max-w-none -translate-x-1/2 rotate-30 bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%-40rem)] sm:w-288.75"></div>
      </div>
      
      <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-2xl md:text-4xl font-semibold tracking-tight text-balance text-white">Ingrese datos de Vendedor</h2>
        <p class="mt-2 text-sm md:text-lg text-gray-300">Por una venta más controlada.</p>
      </div>
      
      <form action="crear.php" method="post" class="mx-auto mt-10 md:mt-16 max-w-xl">
        <div class="grid grid-cols-1 gap-x-6 gap-y-4 md:gap-x-8 md:gap-y-6 sm:grid-cols-2">
          <div>
            <label for="id" class="block text-sm font-semibold text-white">Identificador</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="number" 
                     id="id" 
                     name="id" 
                     required 
                     class="form-input block w-full rounded-md bg-white/5 px-3 py-2 text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 transition-all duration-200" 
                     placeholder="Ej: 1001" />
            </div>
          </div>
          
          <div>
            <label for="vendedor" class="block text-sm font-semibold text-white">Vendedor</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="text" 
                     id="vendedor" 
                     name="vendedor" 
                     required 
                     class="form-input block w-full rounded-md bg-white/5 px-3 py-2 text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 transition-all duration-200" 
                     placeholder="Nombre del vendedor" />
            </div>
          </div>
          
          <div class="sm:col-span-2">
            <label for="direccion" class="block text-sm font-semibold text-white">Dirección</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="text" 
                     id="direccion" 
                     name="direccion" 
                     required 
                     class="form-input block w-full rounded-md bg-white/5 px-3 py-2 text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 transition-all duration-200" 
                     placeholder="Dirección completa" />
            </div>
          </div>
          
          <div class="sm:col-span-2">
            <label for="fechaventa" class="block text-sm font-semibold text-white">Fecha de Venta</label>
            <div class="mt-1.5 md:mt-2.5">
              <input type="date" 
                     id="fechaventa" 
                     name="fechaventa" 
                     required 
                     class="form-input block w-full rounded-md bg-white/5 px-3 py-2 text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 transition-all duration-200" />
            </div>
          </div>
        </div>
        
        <div class="mt-8 md:mt-10">
          <button type="submit" 
                  name="submit_form" 
                  class="submit-btn block w-full rounded-md bg-gradient-to-r from-indigo-500 to-purple-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-xs hover:from-indigo-600 hover:to-purple-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
            <span class="flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Enviar datos
            </span>
          </button>
        </div>
        
        <!-- Enlace para volver a la lista -->
        <div class="mt-4 text-center">
          <a href="index.php" class="inline-flex items-center text-sm text-gray-300 hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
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
      // Establecer la fecha actual como valor por defecto
      const fechaInput = document.getElementById('fechaventa');
      if (fechaInput && !fechaInput.value) {
        const today = new Date();
        const formattedDate = today.toISOString().split('T')[0];
        fechaInput.value = formattedDate;
      }
      
      // Validación en tiempo real
      const form = document.querySelector('form');
      const inputs = form.querySelectorAll('input[required]');
      
      inputs.forEach(input => {
        input.addEventListener('blur', function() {
          if (!this.value) {
            this.classList.add('border-red-500');
          } else {
            this.classList.remove('border-red-500');
          }
        });
      });
      
      // Prevenir envío del formulario si hay campos vacíos
      form.addEventListener('submit', function(e) {
        let valid = true;
        inputs.forEach(input => {
          if (!input.value) {
            valid = false;
            input.classList.add('border-red-500');
          }
        });
        
        if (!valid) {
          e.preventDefault();
          alert('Por favor, complete todos los campos requeridos.');
        }
      });
    });
  </script>
</body>
</html>