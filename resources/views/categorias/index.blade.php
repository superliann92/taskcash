```php
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categorías | TaskCash</title>

    <link rel="stylesheet" href="{{ asset('css/taskcash.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
</head>

<body>

    <header>
        <h1>TaskCash · Categorías</h1>

        <nav>
            <a href="{{ route('categorias.index') }}">Categorías</a>
        </nav>
    </header>

    <main>

        <a class="btn" href="{{ route('categorias.create') }}">
            Nueva categoría
        </a>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <div class="table-wrap">

            <table id="t-all" class="data-table display nowrap" width="100%">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th class="no-export">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($categorias as $categoria)

                        <tr>
                            <td>{{ $categoria->id_categoria }}</td>

                            <td>{{ $usuarios[$categoria->id_usuario] ?? 'Sin usuario' }}</td>

                            <td>{{ $categoria->nombre }}</td>

                            <td>{{ $categoria->tipo_movimiento }}</td>

                            <td>{{ $categoria->descripcion }}</td>

                            <td>
                                {{ $categoria->estado ? 'Activa' : 'Inactiva' }}
                            </td>

                            <td>

                                <a class="btn" href="{{ route('categorias.edit', $categoria) }}">
                                    Editar
                                </a>

                                <form class="inline"
                                    method="POST"
                                    action="{{ route('categorias.destroy', $categoria) }}"
                                    onsubmit="return confirm('¿Eliminar categoría?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="danger" type="submit">
                                        Eliminar
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </main>

    <script>
        $(document).ready(function () {

            $('.data-table').DataTable({

                dom: 'Bfrtip',

                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
                },

                pageLength: 50,

                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'].map(extend => ({
                    extend,
                    exportOptions: {
                        columns: ':not(.no-export)'
                    }
                })),

                columnDefs: [{
                    targets: 'no-export',
                    orderable: false,
                    searchable: false
                }]

            });

        });
    </script>

</body>
</html>
