<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body class="bg-gray-100 min-h-screen flex flex-col items-center justify-start p-6">
  <header class="w-full bg-blue-600 text-white text-center py-4 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold">Gestión de Vendedores</h1>
  </header>
  <main class="mt-6 w-full max-w-3xl bg-white p-6 rounded-lg shadow-md">


<div class="relative isolate bg-gray-900 px-1 py-1 sm:py-1 lg:px-8">
  <div aria-hidden="true" class="absolute inset-x-0 -top-3 -z-10 transform-gpu overflow-hidden px-36 blur-3xl">
    <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="mx-auto aspect-1155/678 w-288.75 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-20"></div>
  </div>
  
  
  <div class="mx-auto mt-16 grid max-w-lg grid-cols-1 items-center gap-y-6 sm:mt-20 sm:gap-y-0 lg:max-w-4xl lg:grid-cols-1">
  

    <div class="rounded-3xl bg-gray-800 p-4 ring-1 ring-white/10 sm:p-10 block rounded-md">

      
      <div class="mx-auto max-w-4xl text-center rounded-md">
        <div class="bg-indigo-600 dark:bg-indigo-800 px-6 py-4 flex justify-between items-center">
      <div class="flex items-center space-x-3">
      
        <h1 class="text-2xl font-bold text-white">Detalle de vendedor</h1>
      </div>
  
      
    </div>
    
  </div>


<?php
include 'conex.php';

if (isset($_GET['det_id'])) {
    $sql = "select * from vendedor where id='$_GET[det_id]'";
    $con_sql = mysqli_query($conexion, $sql);

    while ($rows = mysqli_fetch_assoc($con_sql)) {
        echo '



      <p class="mt-4 flex items-baseline gap-x-2">
        <span class="text-5xl font-semibold tracking-tight text-white">
            ' . $rows['vendedor'] . '</span>
        
      </p>
      
      <ul role="list" class="mt-8 space-y-3 text-sm/6 text-gray-300 sm:mt-10">
      <h3 id="tier-enterprise" class="text-base/7 font-semibold text-indigo-400">Apellido</h3>  
      <li class="flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo-400">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          ' . $rows['vendedor'] . '
        </li>
        <h3 id="tier-enterprise" class="text-base/7 font-semibold text-indigo-400">Nombre</h3>
        <li class="flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo-400">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          ' . $rows['vendedor'] . '
        </li>
        <h3 id="tier-enterprise" class="text-base/7 font-semibold text-indigo-400">Fecha</h3>
        <li class="flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo-400">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
           ' . $rows['fechaventa'] . '
        </li>
        <h3 id="tier-enterprise" class="text-base/7 font-semibold text-indigo-400">Dirección</h3>
        <li class="flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo-400">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          ' . $rows['direccion'] . '
        </li>
 
      </ul>
      <a href="editar.php?edi_id=' . $rows['id'] . '" aria-describedby="tier-enterprise" class="mt-8 block rounded-md bg-indigo-500 px-3.5 py-2.5 text-center text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 sm:mt-10">Editar</a>

            
            
           
            
        ';
    }
}
?>      
    </div>
  </div>
</div>






<!--der-->
 
    
   </main>
</body>

</html>
