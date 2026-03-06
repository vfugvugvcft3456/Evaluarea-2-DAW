<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Proiectele Mele</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-5xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Platformă Gestionare Proiecte</h1>
            <a href="{{ route('projects.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                + Proiect Nou
            </a>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b-2 border-gray-200">
                    <th class="py-3 px-2 text-gray-600">Nume</th>
                    <th class="py-3 px-2 text-gray-600">Stare</th>
                    <th class="py-3 px-2 text-gray-600">Start</th>
                    <th class="py-3 px-2 text-right">Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                    <td class="py-4 px-2 font-medium">{{ $project->name }}</td>
                    <td class="py-4 px-2">
                        @php
                            $color = $project->status == 'finalizat' ? 'bg-green-100 text-green-700' : 
                                    ($project->status == 'în curs de dezvoltare' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-200 text-gray-700');
                        @endphp
                        <span class="{{ $color }} px-3 py-1 rounded-full text-xs font-bold uppercase">
                            {{ $project->status }}
                        </span>
                    </td>
                    <td class="py-4 px-2 text-gray-500">{{ $project->start_date }}</td>
                    <td class="py-4 px-2 text-right">
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold" onclick="return confirm('Sigur?')">
                                Șterge
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>