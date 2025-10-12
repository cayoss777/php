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

  <?php
include 'conex.php';

// Verificar si hay un id en la URL
if (isset($_GET['edi_id'])) {
    $id = $_GET['edi_id'];
    $sql = "SELECT * FROM vendedor WHERE id='$id'";
    $resultado = mysqli_query($conexion, $sql);
    $row = mysqli_fetch_assoc($resultado);
}
?>

<div class="isolate bg-gray-900 px-6 py-2 sm:py-2 lg:px-8">
  <div aria-hidden="true" class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
    <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="relative left-1/2 -z-10 aspect-1155/678 w-144.5 max-w-none -translate-x-1/2 rotate-30 bg-linear-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%-40rem)] sm:w-288.75"></div>
  </div>
  <div class="mx-auto max-w-2xl text-center">
    <h2 class="text-4xl font-semibold tracking-tight text-balance text-white sm:text-5xl">Actualizar datos de Vendedor</h2>
    <p class="mt-2 text-lg/8 text-gray-400">Por una venta mejor controlada.</p>
  </div>
  <form action="actualizar.php" method="post" class="mx-auto mt-16 max-w-xl sm:mt-20">
    <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
      <div>
        
        <div class="mt-2.5">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        
        </div>
      </div>
  
      <div class="sm:col-span-2">
        <label for="company" class="block text-sm/6 font-semibold text-white">Vendedor</label>
        <div class="mt-2.5">
          <input name="nombre" value="<?php echo $row['vendedor']; ?>" required autocomplete="organization" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500" />
        </div>
      </div>
      <div class="sm:col-span-2">
        <label for="company" class="block text-sm/6 font-semibold text-white">Dirección</label>
        <div class="mt-2.5">
          <input name="direccion" value="<?php echo $row['direccion']; ?>" required autocomplete="organization" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500" />
        </div>
      </div>
      <div class="sm:col-span-2">
        <label for="company" class="block text-sm/6 font-semibold text-white">Fecha</label>
        <div class="mt-2.5">
          <input type="date" name="fecha" value="<?php echo $row['fechaventa']; ?>" required autocomplete="organization" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500" />
        </div>
      </div>
      </div>
        <div class="mt-10">
         <button type="submit" class="block w-full rounded-md bg-indigo-500 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Actualizar</button>
        </div>
  </form>
</div>

    </main>
</body>

</html>






    
    
