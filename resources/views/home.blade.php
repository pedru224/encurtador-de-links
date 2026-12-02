<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Encurtador de links</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 800px;">
        <h1 class="mb-4">Encurtador de links</h1>

        @if(session('sucesso'))
            <div class="alert alert-success">{{ session('sucesso') }}</div>
        @endif

        <form method="POST" action="/encurtar" class="mb-4">
            @csrf
            <div class="input-group">
                <input type="text" name="url" value="{{ old('url') }}"
                       class="form-control @error('url') is-invalid @enderror"
                       placeholder="Cole sua URL aqui (com https://)">
                <button type="submit" class="btn btn-primary">Encurtar</button>
            </div>
            @error('url')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </form>

        <table class="table table-striped bg-white">
            <thead>
                <tr>
                    <th>Link curto</th>
                    <th>URL original</th>
                    <th>Cliques</th>
                </tr>
            </thead>
            <tbody>
                @forelse($links as $link)
                    <tr>
                        <td>
                            <a href="{{ url($link->codigo) }}" target="_blank">{{ url($link->codigo) }}</a>
                        </td>
                        <td class="text-break">{{ $link->url_original }}</td>
                        <td>{{ $link->cliques }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Nenhum link criado ainda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>