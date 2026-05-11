<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Change attribute · Tailwind</title>
  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- tiny extra smoothness -->
  <style>
    body { background: #f3f4f6; }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 font-sans antialiased">

  <!-- main card – "the container" with the options -->
  <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
    
    <!-- header: what do you want to change? -->
    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 px-6 py-5 border-b border-gray-100">
      <h1 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
        <span class="text-2xl">✏️</span> 
        What do you want to change?
      </h1>
      <p class="text-sm text-gray-500 mt-0.5 ml-8">select an attribute & set the new value</p>
    </div>

    <!-- form area (container for the two main fields) -->
    <form method="post" action="/editproperty">
        @csrf
    <div class="p-6 space-y-6">
      
      <!-- first field: dropdown select (location, status, description, expected price) -->
      <div class="space-y-1.5">
        <label class="text-sm font-medium text-gray-700 flex items-center gap-1.5">
          <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span>
          1. Choose attribute
        </label>
        <div class="relative">
          <select name="att" class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-lg focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 focus:outline-none px-4 py-3 pr-8 transition cursor-pointer">
            <option value="" disabled selected>– select one –</option>
            <option value="location">📍 location</option>
            <option value="status">🚦 status</option>
            <option value="description">📄 description</option>
            <option value="expected_price">💰 expected price</option>
          </select>
          <!-- subtle chevron -->
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
          </div>
        </div>
        <p class="text-xs text-gray-400 pl-2">location / status / description / expected price</p>
      </div>

       
      <div class="space-y-1.5">
        <label class="text-sm font-medium text-gray-700 flex items-center gap-1.5">
          <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span>
          2. property Name
        </label>
        <input name="name" type="text" placeholder="'mallek','aeska','khadiah'"
               class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-lg focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 focus:outline-none px-4 py-3 transition placeholder:text-gray-400">
        <p class="text-xs text-gray-400 pl-2">what is your property name?</p>
      </div>
           @error('name')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

      <!-- second field: what he wants to change (new value) -->
      <div class="space-y-1.5">
        <label class="text-sm font-medium text-gray-700 flex items-center gap-1.5">
          <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></span>
          3. New value
        </label>
        <input name="new" type="text" placeholder="e.g. 'active', 'downtown', '$450,000' ..."
               class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-lg focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 focus:outline-none px-4 py-3 transition placeholder:text-gray-400">
        <p class="text-xs text-gray-400 pl-2">what exactly do you want to set?</p>
      </div>
           @error('new')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

      <!-- optional action button (consistent with 'continue' / 'apply') -->
      <div class="pt-2">
        <button class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-medium text-sm py-3.5 rounded-lg shadow-sm shadow-indigo-200 transition flex items-center justify-center gap-2">
          <span>Apply change</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
        </button>
      </div>

      <!-- subtle hint: "from the container to option" – exactly that, this card is the container holding the options :) -->
      <div class="text-[10px] text-center text-gray-300 pt-2 border-t border-gray-100/60 italic">
        container • option • change
      </div>
    </div>
    </form>
  </div>

</body>
</html>