<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joke Generator</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
        <h1 class="text-2xl font-bold text-center mb-4">Joke Generator</h1>
        <button id="getJoke" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4">
            Generate Random Joke
        </button>
        <div id="jokeDisplay" class="text-center p-4 bg-gray-50 rounded hidden">
            <p id="jokeText" class="text-lg"></p>
            <button id="newJoke" class="mt-2 bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">New Joke</button>
        </div>
    </div>

    <script>
        const getJokeBtn = document.getElementById('getJoke');
        const jokeDisplay = document.getElementById('jokeDisplay');
        const jokeText = document.getElementById('jokeText');
        const newJokeBtn = document.getElementById('newJoke');

        function fetchJoke() {
            fetch('/api/joke?category=Programming')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.punchline) {
                            jokeText.innerHTML = `<strong>Setup:</strong> ${data.setup}<br><strong>Punchline:</strong> ${data.punchline}`;
                        } else {
                            jokeText.textContent = data.joke;
                        }
                        jokeDisplay.classList.remove('hidden');
                    } else {
                        jokeText.textContent = 'Error: ' + data.error;
                        jokeDisplay.classList.remove('hidden');
                    }
                })
                .catch(error => {
                    jokeText.textContent = 'Gagal fetch joke: ' + error;
                    jokeDisplay.classList.remove('hidden');
                });
        }

        getJokeBtn.addEventListener('click', fetchJoke);
        newJokeBtn.addEventListener('click', fetchJoke);
    </script>
</body>
</html>
