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

  <!-- main card – clean, spacious, with hero image of a car -->
  <div class="max-w-2xl w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-white/20">
    
    <!-- Hero image: modern car – now satisfies "image of a car" -->
    <img class="w-full h-56 sm:h-64 object-cover object-center" 
         src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
         alt="Red modern car – example property image"
         loading="lazy">

    <!-- form area -->
    <div class="p-6 md:p-8">
      <h2 class="text-3xl font-bold text-gray-800 tracking-tight mb-1">Request to delete property</h2>
      <p class="text-gray-500 text-sm mb-6">Fill in the details below — all fields are required</p>

      <form method="post" action="/removeproperty" >
        @csrf
        <!-- 2 x image uploads with clear labels -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Property Name</label>
            <input name="name" type="text" 
                   class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:cursor-pointer cursor-pointer border border-gray-200 rounded-md bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-blue-300">
          </div>
                    @error('name')
                        <span class="text-sm text-red-500">{{$message}}</span>
                    @enderror
          
        </div>
          <p class="text-sm text-center text-gray-500 mt-6">
                    Do you want to edit instead?
                    <a href="/editproperty" class="text-blue-600 font-medium hover:underline">Edit property</a>
                </p>

        <!-- submit button with micro interaction -->
        <button type="submit" 
                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transform transition duration-200 ease-in-out hover:scale-[1.01] focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
          Publish listing
        </button>
        
        <!-- demo note (transparent) -->
        <p class="text-xs text-gray-400 text-center mt-5 border-t border-gray-100 pt-4">demo form · images are not uploaded · car image from unsplash</p>
      </form>
    </div>
  </div>

  <!-- optional tiny footer to reinforce "car" – we now have a car hero -->
  <div class="absolute bottom-2 left-1/2 -translate-x-1/2 text-[0.7rem] text-gray-400 opacity-70">
    ⚡︎ listing design with car image
  </div>
</body>
</html>