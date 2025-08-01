<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PetPlace - Adopt a Pet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        font-family: "Poppins", sans-serif;
      }
    </style>
  </head>
  <body class="bg-white text-gray-800">
    <!-- Navbar -->
    <header class="flex justify-between items-center px-8 py-4 shadow">
      <div class="flex items-center space-x-2">
        <img src="./assets/logo.png" class="w-6 h-6" alt="logo" />
        <span class="text-xl font-bold text-purple-700">PetAdoption</span>
      </div>
      <nav class="space-x-6 hidden md:flex">
        <a href="/" class="text-gray-600 hover:text-black">Home</a>
        <a href="#" class="text-gray-600 hover:text-black">All Pets</a>
        <a href="#" class="text-gray-600 hover:text-black">Shop</a>
      </nav>
      <div class="flex items-center space-x-4">
        <input
          type="text"
          placeholder="Search articles"
          class="px-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-purple-400"
        />
        <a href="/petadoption/login.php">
          <button class="bg-red-600 text-white px-4 py-2 rounded-full hover:bg-red-700">
            Log In
          </button>
        </a>
        <a href="/petadoption/register.php">
          <button class="bg-red-600 text-white px-4 py-2 rounded-full hover:bg-red-700">
            Register
          </button>
        </a>
      </div>
    </header>
   <!-- Footer can go here if you want -->
  </body>
</html>