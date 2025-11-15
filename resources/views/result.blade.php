<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат генерації</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        function copyText() {
            navigator.clipboard.writeText(document.getElementById('desc').innerText);
            alert("Скопійовано!");
        }
    </script>
    <style>
        pre {
            white-space: pre-wrap;
        }
    </style>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white shadow-lg p-8 rounded-xl">

    <h1 class="text-2xl font-bold mb-4">Згенерований опис</h1>

    <pre id="desc" class="white-space-pre-wrap mb-4">{{ $result }}</pre>

    <button onclick="copyText()" class="bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700">
        Скопіювати
    </button>

    <a href="/" class="ml-4 text-blue-600 underline">Назад</a>
</div>

</body>
</html>
