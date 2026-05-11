<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller · list your property</title>
  <!-- Tailwind via CDN + basic Inter font -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; }
    /* subtle customisation for file inputs (webkit fallback) */
    input[type="file"]::file-selector-button {
      transition: background 0.2s;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-gray-100 min-h-screen flex items-center justify-center p-4">

  <!-- main card – clean, spacious, with hero image of a house (or car vibe) -->
  <div class="max-w-2xl w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-white/20">
    
    <!-- Hero image: modern house – satisfies "image of a car or a house" -->
    <img class="w-full h-56 sm:h-64 object-cover object-center" 
         src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
         alt="Bright modern house with garden – example property image"
         loading="lazy">

    <!-- form area -->
    <div class="p-6 md:p-8">
      <h2 class="text-3xl font-bold text-gray-800 tracking-tight mb-1">List a new property</h2>
      <p class="text-gray-500 text-sm mb-6">Fill in the details below — all fields are required</p>

      <form method="post" action="/addproperty" enctype="multipart/form-data">
        @csrf
        <!-- 2 x image uploads with clear labels -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-gray-700 text-sm font-semibold mb-1.5">📸 Photo 1 (.jpg)</label>
            <input name="photo1" type="file" accept="image/*" 
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:cursor-pointer cursor-pointer border border-gray-200 rounded-xl bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-blue-300">
          </div>
                    @error('photo1')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror
          <div>
            <label class="block text-gray-700 text-sm font-semibold mb-1.5">📸 Photo 2 (.jpg)</label>
            <input name="photo2" type="file" accept="image/*" 
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:cursor-pointer cursor-pointer border border-gray-200 rounded-xl bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-blue-300">
          </div>
                      @error('photo2')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror
        </div>


        <!-- location & status in one row on medium screens -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <!-- location -->
          <div>
            <label for="location" class="block text-gray-700 text-sm font-semibold mb-1.5">📍 Location</label>
            <input type="text" id="location" name="location" placeholder="e.g. Austin, TX / 123 Main St" 
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition">
          </div>
          @error('location')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

          <!-- status: rent / sell as radio toggle (aligned) -->
          <div>
            <span class="block text-gray-700 text-sm font-semibold mb-1.5">📌 Status</span>
            <div class="flex items-center space-x-6 bg-gray-50/50 p-2 rounded-xl border border-gray-200">
              <label class="inline-flex items-center cursor-pointer">
                <input type="radio" name="status" value="buy" checked class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                <span class="ml-2 text-gray-800 text-sm font-medium">For Sale</span>
              </label>
              <label class="inline-flex items-center cursor-pointer">
                <input type="radio" name="status" value="rent" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                <span class="ml-2 text-gray-800 text-sm font-medium">For Rent</span>
              </label>
            </div>
          </div>
                     @error('status')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

        </div>

        <!-- property name (full width) -->
        <div class="mb-4">
          <label for="propertyName" class="block text-gray-700 text-sm font-semibold mb-1.5">🏷️ Property name</label>
          <input type="text" id="propertyName" name="propertyName" placeholder="e.g. Sunset Villa / Downtown Loft" 
                 class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition">
        </div>
                     @error('propertyName')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

        <!-- description -->
        <div class="mb-4">
          <label for="description" class="block text-gray-700 text-sm font-semibold mb-1.5">📝 Description</label>
          <textarea id="description" name="description" rows="4" 
                    placeholder="Describe the property, unique features, nearby amenities, etc..." 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition resize-y"></textarea>
        </div>
            
                     @error('description')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror
        <!-- expected price with a subtle currency symbol -->
        <div class="mb-6">
          <label for="price" class="block text-gray-700 text-sm font-semibold mb-1.5">💰 Expected price (USD)</label>
          <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg font-medium">$</span>
            <input type="number" id="price" name="price" step="0.01" min="0" placeholder="250,000" 
                   class="w-full pl-8 pr-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50/50 focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
          </div>
          <p class="text-xs text-gray-400 mt-1.5">* you can change this later</p>
        </div>
          @error('price')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror

        <!-- submit button with micro interaction -->
        <button type="submit" 
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transform transition duration-200 ease-in-out hover:scale-[1.01] focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
          Publish listing
        </button>

        <!-- demo note (transparent) -->
        <p class="text-xs text-gray-400 text-center mt-5 border-t border-gray-100 pt-4">demo form · images are not uploaded · house image from unsplash</p>
      </form>
    </div>
  </div>

  <!-- optional tiny footer to reinforce "car or house" – but we already have the house hero -->
  <div class="absolute bottom-2 left-1/2 -translate-x-1/2 text-[0.7rem] text-gray-400 opacity-70">
    ⚡︎ listing design with house image
  </div>
</body>
</html>