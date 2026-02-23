<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Aizdevumi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6 text-sm text-gray-800">
    <div class="max-w-xl mx-auto bg-white border p-6">
        <h1 class="text-lg font-bold mb-6">Aizdoto lietu kontrole 📦</h1>

        <form action="/aizdevumi" method="POST" class="grid grid-cols-2 gap-3 mb-8">
            @csrf
            <div class="col-span-2">
                <label class="block text-[10px] text-gray-400 font-bold uppercase">Veids:</label>
                <select name="veids" class="w-full border p-2 mt-1 bg-gray-50">
                    <option value="prieksmets">Manta / Priekšmets</option>
                    <option value="nauda">Nauda</option>
                </select>
            </div>

            <input type="text" name="prieksmets" placeholder="Kas aizdots?" class="border p-2 col-span-1" required>
            <input type="text" name="draugs" placeholder="Drauga vārds" class="border p-2 col-span-1" required>
            <input type="email" name="drauga_epasts" placeholder="E-pasts" class="border p-2 col-span-2" required>
            
            <div class="col-span-1">
                <label class="block text-[10px] text-gray-400 font-bold uppercase">Aizdots:</label>
                <input type="date" name="aizdosanas_datums" value="{{ date('Y-m-d') }}" class="w-full border p-1 mt-1">
            </div>
            
            <div class="col-span-1">
                <label class="block text-[10px] text-gray-400 font-bold uppercase">Jāatdod:</label>
                <input type="date" name="atgriezsanas_datums" class="w-full border p-1 mt-1" required>
            </div>

            <button class="col-span-2 bg-gray-800 text-white p-2 font-bold hover:bg-black uppercase text-xs">Pievienot</button>
        </form>

        <h2 class="text-xs font-bold text-gray-400 uppercase border-b pb-2 mb-2">Saraksts</h2>
        
        <div class="divide-y">
            @forelse($aizdevumi as $aizdevums)
                <div class="py-3 flex justify-between items-center">
                    <div>
                        <span class="text-[10px] px-1 bg-gray-100 text-gray-600 uppercase font-bold mr-1">
                            {{ $aizdevums->veids == 'nauda' ? '💰 Nauda' : '📦 Manta' }}
                        </span>
                        <a href="{{ route('aizdevumi.show', $aizdevums->id) }}" class="font-bold text-blue-600 hover:underline">
                            {{ $aizdevums->prieksmets }}
                        </a>
                        <p class="text-gray-500 text-xs font-medium">Kam: {{ $aizdevums->draugs }}</p>
                    </div>

                    <div class="flex gap-2">
                        <form action="/aizdevumi/{{ $aizdevums->id }}/atgadinat" method="POST">
                            @csrf
                            <button type="submit" class="border px-2 py-1 hover:bg-gray-100 transition" title="Sūtīt atgādinājumu">🔔</button>
                        </form>

                        <form action="/aizdevumi/{{ $aizdevums->id }}" method="POST" onsubmit="return confirm('Atdots?')">
                            @csrf @method('DELETE')
                            <button class="border px-2 py-1 text-[10px] font-bold uppercase hover:bg-green-600 hover:text-white transition text-green-700 border-green-100">Atdots</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-400 italic py-4 text-center">Saraksts ir tukšs.</p>
            @endforelse
        </div>
    </div>
</body>
</html>