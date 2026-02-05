<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.tailwindcss.com"></script>
    <title>💘 Saint Valentin 💘</title>
  
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-100 via-red-100 to-pink-200">

<div class="bg-white shadow-xl rounded-3xl p-8 max-w-md text-center relative overflow-hidden">

    {{-- Image ou vidéo --}}
    <img 
        src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExM2p0Z3Z0b2ZtZHVtdnR2b3Y4cWZlN3B5ZnlkNnNnNXl4aGtxN3l5NCZlcD12MV9naWZzX3NlYXJjaCZjdD1n/3oriO0OEd9QIDdllqo/giphy.gif" 
        alt="love"
        class="rounded-2xl mb-6 mx-auto"
    >

    <h1 class="text-3xl font-bold text-pink-600 mb-4">
        Hey toi ❤️
    </h1>

    <p class="text-gray-700 text-lg mb-8">
        J’ai une question très importante à te poser…
        <br>
        <span class="font-semibold text-pink-500">Veux-tu être mon Valentin ? 💘</span>
    </p>

    <div class="flex justify-center gap-4">
        <button
            id="yesBtn"
            class="px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-full font-semibold transition transform hover:scale-110"
        >
            Oui 💖
        </button>

        <button
            id="noBtn"
            class="px-6 py-3 bg-gray-300 text-gray-700 rounded-full font-semibold absolute"
        >
            Non 🙈
        </button>
    </div>

    {{-- Message après oui --}}
    <div id="successMessage" class="hidden mt-8">
        <h2 class="text-2xl font-bold text-pink-600 mb-4">
            Yaaay 💕
        </h2>
        <p class="text-gray-700">
            Tu viens officiellement de rendre quelqu’un
            <span class="font-semibold text-pink-500">très heureux 🥰</span>
        </p>
    </div>
</div>

<script>
    const noBtn = document.getElementById('noBtn');
    const yesBtn = document.getElementById('yesBtn');
    const successMessage = document.getElementById('successMessage');

    // Bouton NON qui fuit la souris
    noBtn.addEventListener('mouseover', () => {
        const x = Math.random() * 250 - 125;
        const y = Math.random() * 200 - 100;

        noBtn.style.transform = `translate(${x}px, ${y}px)`;
    });

    // Bouton OUI
    yesBtn.addEventListener('click', () => {
        successMessage.classList.remove('hidden');
        yesBtn.classList.add('hidden');
        noBtn.classList.add('hidden');

        confetti();
    });

    // Mini confetti simple 🎉
    function confetti() {
        for (let i = 0; i < 30; i++) {
            const heart = document.createElement('div');
            heart.innerHTML = '💖';
            heart.style.position = 'fixed';
            heart.style.left = Math.random() * 100 + 'vw';
            heart.style.top = '-20px';
            heart.style.fontSize = '24px';
            heart.style.animation = 'fall 3s linear';
            document.body.appendChild(heart);

            setTimeout(() => heart.remove(), 3000);
        }
    }
</script>

<style>
@keyframes fall {
    to {
        transform: translateY(110vh);
        opacity: 0;
    }
}
</style>

</body>
</html>
