<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Detaļas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-xl mx-auto bg-white border p-6 text-sm">
        
        <a href="/" class="text-gray-400 hover:text-black">← Atpakaļ</a>
        
        <h1 class="text-lg font-bold my-4 border-b pb-2">Aizdevuma informācija</h1>

        <section class="space-y-4">
            <div>
                <small class="font-bold text-gray-400 uppercase">Manta</small>
                <p class="text-lg">{{ $aizdevums->prieksmets }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <small class="font-bold text-gray-400 uppercase">Draugs</small>
                    <p>{{ $aizdevums->draugs }}</p>
                </div>
                <div>
                    <small class="font-bold text-gray-400 uppercase">E-pasts</small>
                    <p class="text-blue-600">{{ $aizdevums->drauga_epasts }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t">
                <div>
                    <small class="font-bold text-gray-400 uppercase">Izdots</small>
                    <p>{{ $aizdevums->created_at->format('d.m.Y') }}</p>
                </div>
                <div>
                    <small class="font-bold text-gray-400 uppercase">Jāatdod</small>
                    <p class="font-bold text-red-600">{{ $aizdevums->atgriezsanas_datums->format('d.m.Y') }}</p>
                </div>
            </div>
        </section>

        <form action="/aizdevumi/{{ $aizdevums->id }}" method="POST" class="mt-8 pt-4 border-t">
            @csrf @method('DELETE')
            <button class="bg-gray-800 text-white px-4 py-2 hover:bg-black uppercase text-xs font-bold">
                Atzīmēt kā atdotu
            </button>
        </form>

    </div>
</body>
</html>