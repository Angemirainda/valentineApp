<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/4a3b1f73a2.js" crossorigin="anonymous"></script>

</head>
<body class="min-h-screen flex items-center justify-center bg-blue-50">

    <div class="w-full max-w-5xl bg-white rounded-xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- LEFT PANEL -->
        <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-blue-600 to-blue-500 p-10 text-white">
            <div>
                <div class="flex items-center gap-2 mb-10">
                    <div class="w-8 h-8 bg-white rounded-full"></div>
                    <span class="font-semibold text-lg">ASPROM</span>
                </div>

                <h2 class="text-3xl font-bold mb-4">Bienvenue!</h2>
                <p class="text-blue-100 max-w-sm">
                    Ayer un compte pour profiter de tous les services que nous offrons.
                </p>
            </div>

            <!-- Dots -->
            <!-- <div class="flex gap-2 mt-10">
                <span class="w-2 h-2 bg-white rounded-full opacity-100"></span>
                <span class="w-2 h-2 bg-white rounded-full opacity-50"></span>
                <span class="w-2 h-2 bg-white rounded-full opacity-50"></span>
            </div> -->
        </div>

        <!-- RIGHT PANEL -->
        <div class="p-10 flex flex-col justify-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Connexion</h2>
            <p class="text-sm text-gray-500 mb-8">
                Vous n'avez pas de compte?
                <a href="#" class="text-blue-600 font-medium hover:underline">Créer un compte</a>
            </p>

            <form class="space-y-5">
                <!-- Email-->
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Compte utilisateur</label>
                    <input
                        type="text"
                        placeholder="Entrer votre compte utilisateur"
                        class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Mot de passe</label>
                    <input
                        type="password"
                        placeholder="Entrer votre  mot de passe"
                        class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- Options -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-600">
                        <input type="checkbox" class="rounded border-gray-300">
                        Se souvenir de moi
                    </label>

                    <a href="#" class="text-blue-600 hover:underline">
                        Mot de passe oublié ?
                    </a>
                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition"
                >
                    Se connecter
                </button>
            </form>
        </div>

    </div>

</body>
</html>
