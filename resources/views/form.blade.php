<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>AI Product Description Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white shadow-lg p-8 rounded-xl">
    <h1 class="text-2xl font-bold mb-4">AI Генератор опису товару</h1>

    <form method="POST" action="{{ route('generate') }}">
        @csrf

        <label class="block mb-2 font-semibold">Назва товару:</label>
        <input
                type="text"
                name="title"
                class="w-full border rounded p-3 mb-4"
                placeholder="Наприклад: Червона футболка"
                required
        />

        <button
                class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700"
        >
            Згенерувати
        </button>
    </form>
</div>

</body>
</html>
