<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Creează Proiect</title>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-2">Adaugă Proiect Nou</h2>
        
        <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-600">Nume Proiect</label>
                <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600">Descriere</label>
                <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600">Stare</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2 mt-1 bg-white">
                    <option value="draft">Draft</option>
                    <option value="în curs de dezvoltare">În curs de dezvoltare</option>
                    <option value="finalizat">Finalizat</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600">Data de începere</label>
                <input type="date" name="start_date" required class="w-full border rounded-lg px-3 py-2 mt-1">
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700">Salvează</button>
                <a href="{{ route('projects.index') }}" class="flex-1 bg-gray-200 text-center py-2 rounded-lg font-semibold hover:bg-gray-300">Înapoi</a>
            </div>
        </form>
    </div>
</body>
</html>