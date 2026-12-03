<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Guía de tallas — AXM</title>
  <link rel="stylesheet" href="{{ asset('css/axm.css') }}">
</head>
<body class="popup">
  <h2>Guía de tallas</h2>
  <p class="muted">Mide tu pie apoyado en el suelo, de talón a punta, y consulta la equivalencia.</p>
  <div class="table-wrap">
    <table id="sizeTable">
      <thead><tr><th>EU</th><th>US</th><th>UK</th><th>cm</th></tr></thead>
      <tbody>
        {{-- $chart es una matriz (array de arrays) calculada en PHP --}}
        @foreach($chart as $row)
          <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <p style="margin-top:1rem"><button class="btn btn-sm" onclick="window.close()">Cerrar ventana</button></p>
</body>
</html>
