<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaStock - Painel Geral</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-64 bg-slate-900 text-slate-100 flex flex-col shrink-0">
        <div class="p-6 border-b border-slate-800">
            <h1 class="font-bold text-lg">PharmaStock</h1>
            <span class="text-xs text-slate-500">Controle de Estoque</span>
        </div>
        <nav class="p-4 flex flex-col gap-2">
            <a href="index.php" class="bg-emerald-600 text-white p-3 rounded-lg text-sm block font-semibold">Painel Geral</a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <header class="mb-6">
            <h2 class="text-2xl font-bold">Medicamentos no Estoque</h2>
            <p class="text-slate-500">Dados reais renderizados dinamicamente pelo PHP no Servidor</p>
        </header>

        <div class="bg-white rounded-xl shadow border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-100 text-slate-700">
                    <tr>
                        <th class="p-4">Produto</th>
                        <th class="p-4">Lote</th>
                        <th class="p-4">Validade</th>
                        <th class="p-4">Estoque</th>
                        <th class="p-4">Preço</th>
                    </tr>
                </thead>
                <tbody id="produtos-container">
                    <!-- Renderizado dinamicamente -->
                </tbody>
            </table>
        </div>
    </main>
    <script src="js/app.js"></script>
</body>
</html>