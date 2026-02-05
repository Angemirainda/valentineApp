<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma question</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
</head>
<body class="bg-pink-50 flex items-center justify-center min-h-screen font-['Dancing_Script']">
    <div class="text-center p-8 bg-white rounded-3xl shadow-2xl border-4 border-pink-200 max-w-lg">
        <h1 class="text-4xl text-pink-600 mb-6">Veux-tu être mon Valentin stp ? 🥺</h1>
        
        <img src="https://i.pinimg.com/736x/45/fd/5c/45fd5c337e810577447f17bf519b853c.jpg" 
             alt="Be mine" class="rounded-2xl mb-10 mx-auto w-64">

        <div class="flex justify-center gap-8">
            <button onclick="location.href='/final'" class="bg-green-400 hover:bg-green-500 text-white text-2xl py-3 px-12 rounded-full shadow-lg transition-transform hover:scale-110">
                OUI !
            </button>
            <button onclick="location.href='/finalno'" class="bg-red-400 hover:bg-red-500 text-white text-2xl py-3 px-12 rounded-full shadow-lg">
                Non...
            </button>
        </div>
    </div>
</body>
</html>