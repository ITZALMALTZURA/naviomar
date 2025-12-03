<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Tickets</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body class="bg-light">

    <!-- Menú de navegación con Bootstrap 5 -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Sistema de Tickets</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="vista_Tickets">Tickets</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container py-5">

        <h1 class="mb-4 text-center">Lista de Tickets</h1>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newtickets"
            style="margin-bottom: 10px;">
            Agregar Tickets
        </button>
        <!-- Lista de Tickets -->
        <div class="card">
            <div class="card-header">Tickets </div>
            <table id="myTableC" border="1" class="display table table-hover text-center">
                <thead class="tbencabezado">
                    <tr>
                        <td>
                            <strong>
                                Titulo
                            </strong>
                        </td>
                        <td>
                            <strong>
                                Descripcion
                            </strong>
                        </td>

                        <td>
                            <strong>
                                Estatus
                            </strong>
                        </td>
                        <td>
                            <strong>
                                Acciones
                            </strong>
                        </td>

                    </tr>
                </thead>
                @forelse($tickets as $tickets)
                <tr>
                    <td>
                        {{ $tickets->titulo}}
                    </td>
                    <td>
                        {{ $tickets->descripcion }}
                    </td>
                    <td>
                       
                        @php
                        $colors = [
                        'pendiente' => 'text-bg-danger',
                        'en_proceso' => 'text-bg-warning',
                        'terminado' => 'text-bg-success',
                        ];
                        @endphp

                        <span class="badge rounded-pill {{ $colors[$tickets->estatus] ?? 'text-bg-secondary' }}">
                            {{ $tickets->estatus }}
                        </span>
                    </td>

                    <td>
                        <button type="button" onclick="updatetickets('{{ $tickets->id }}')"
                            class="btn btn-success btn-sm">
                            Actualizar
                        </button>

                        <button type="button" onclick="deletetickets('{{ $tickets->id }}')"
                            class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </td>

                </tr>
                @empty
                <li class="list-group-item text-center text-muted">No hay Tickets registrados.</li>
                @endforelse
            </table>

        </div>

        <!-- Modal -->
        <div class="modal fade" id="newtickets" tabindex="-1" aria-labelledby="nuevo_tickets" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo Tickets</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <form method="POST" name="formNewtickets" action="/nuevo_tickets">
                                @csrf
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Titulo</label>
                                    <input type="text" class="form-control" name="titulo" id="titulo" required>
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">Descripcion</label>
                                    <input type="text" class="form-control" name="descripcion" id="descripcion">
                                </div>

                                <div class="mb-3">
                                    <label for="estatus" class="form-label">Estatus</label>
                                    <select class="form-control" name="estatus" id="estatus" required>
                                        <option value="pendiente">Pendiente</option>
                                        <option value="en_proceso">En proceso</option>
                                        <option value="terminado">terminado</option>
                                    </select>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" onclick="Registrar()" id="btn-new-tickets"
                            class="btn btn-primary">Agregar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="updatetickets" tabindex="-1" aria-labelledby="actualizar_tickets" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar Tickets</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <form method="POST" name="formUpdatetickets" action="/actualizar_tickets">
                                @csrf
                                <input type="hidden" name="tickets" id="update_tickets">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Titulo</label>
                                    <input type="text" class="form-control" name="titulo" id="update_titulo" required>
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">Descripcion</label>
                                    <input type="descripcion" class="form-control" name="descripcion" id="update_descripcion">
                                </div>

                                <div class="mb-3">
                                    <label for="estatus" class="form-label">Estatus</label>
                                    <select class="form-control" name="estatus" id="update_estatus" required>
                                        <option value="pendiente">Pendiente</option>
                                        <option value="en_proceso">En proceso</option>
                                        <option value="terminado">terminado</option>
                                    </select>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" onclick="Actualizar()" id="btn-update-tickets"
                            class="btn btn-primary">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>



    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- ajax-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- sweetalert-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

    <script language="JavaScript">
        function Registrar() {
            $('#btn-new-tickets').attr('disabled', true);

            if (
                $('#titulo').val() != '' &&
                $('#descripcion').val() != '' &&
                $('#estatus').val() != ''
            ) {
                let titulo = $('#titulo').val();
                let descripcion = $('#descripcion').val();
                let estatus = $('#estatus').val();

                $.ajax({
                    type: "POST",
                    url: '/nuevo_tickets',
                    data: {
                        'titulo': titulo,

                        'descripcion': descripcion,
                        'estatus': estatus,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        console.log(data.type)
                        console.log(data.message)
                        response_message(data.type, data.message);
                        if (data.type != 'success') {
                            $('#btn-new-tickets').removeAttr('disabled');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        console.log('Código de estado:', xhr.status);
                        console.log('Respuesta del servidor:', xhr.responseText);

                        // Puedes mostrar el error en pantalla
                        response_message('error', 'Error al guardar el tickets: ' + xhr.responseText);
                    }
                });
            } else {
                response_message('error', 'Rellene todos los campos.');
            }
        }

        function updatetickets(val) {
            $.ajax({
                type: "GET",
                url: '/vista_actualizar_tickets/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)
                    // Cargar datos en el formulario
                    $('#update_tickets').val(data.id);
                    $('#update_titulo').val(data.titulo);

                    $('#update_descripcion').val(data.descripcion);
                    $('#update_estatus').val(data.estatus);
                    // Mostrar el modal
                    $('#updatetickets').modal('show');
                },
                error: function() {
                    response_message('Error al cargar los datos.');
                }
            });
        }

        function Actualizar() {
            //document.formUpdatetickets.submit()
            $('#btn-update-tickets').attr('disabled', true);

            if (
                $('#update_tickets').val() != '' &&
                $('#update_titulo').val() != '' &&

                $('#update_descripcion').val() != '' &&
                $('#update_estatus').val() != ''
            ) {
                let tickets = $('#update_tickets').val();
                let titulo = $('#update_titulo').val();

                let descripcion = $('#update_descripcion').val();
                let estatus = $('#update_estatus').val();

                $.ajax({
                    type: "POST",
                    url: '/actualizar_tickets',
                    data: {
                        'tickets': tickets,
                        'titulo': titulo,

                        'descripcion': descripcion,
                        'estatus': estatus,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        response_message(data.type, data.message);
                        if (data.type != 'success') {
                            $('#btn-update-tickets').removeAttr('disabled');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        console.log('Código de estado:', xhr.status);
                        console.log('Respuesta del servidor:', xhr.responseText);

                        // Puedes mostrar el error en pantalla
                        response_message('error', 'Error al guardar el tickets: ' + xhr.responseText);
                    }
                });
            } else {
                response_message('error', 'Rellene todos los campos.');
            }
        }

        function deletetickets(val) {
            $.ajax({
                type: "post",
                url: '/eliminar_tickets/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)

                    response_message(data.type, data.message);


                }
            });
        }



        function materias(val) {
            $.ajax({
                type: "GET",
                url: '/vista_materias_tickets/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)

                    $('#update_tickets_materia').val(data.tickets.id);
                    $('#update_tickets_titulo').val(data.tickets.titulo);

                    $('#updateticketsmateria').modal('show');

                    $('#contenedor_materias').empty();

                    data.materias.data.forEach(function(materia) {
                        const checkbox = `
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="materias[]" value="${materia.id}" id="materia_${materia.id}" ${materia.checked ? 'checked' : ''}>
                                            <label class="form-check-label" for="materia_${materia.id}">
                                            ${materia.titulo}
                                            </label>
                                        </div>
                        `;

                        $('#contenedor_materias').append(checkbox);

                    });

                },
                error: function() {
                    response_message('Error al cargar los datos.');
                }
            });
        }

        function actualizar_materias() {
            $('#btn-update-tickets').attr('disabled', true);

            let tickets = $('#update_tickets_materia').val(); // ID oculto

            // Obtener materias seleccionadas
            let materias = [];
            $("input[name='materias[]']:checked").each(function() {
                materias.push($(this).val());
            });

            if (tickets !== '') {
                $.ajax({
                    type: "POST",
                    url: "/actualizar_tickets_materia",
                    data: {
                        'tickets': tickets,
                        'materias': materias,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        response_message(data.type, data.message);
                        if (data.type !== 'success') {
                            $('#btn-update-tickets').removeAttr('disabled');
                        } else {
                            $('#updateticketsmateria').modal('hide');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        response_message('error', 'Error al guardar: ' + xhr.responseText);
                        $('#btn-update-tickets').removeAttr('disabled');
                    }
                });
            } else {
                response_message('error', 'Faltan datos del tickets.');
                $('#btn-update-tickets').removeAttr('disabled');
            }
        }


        function response_message(type, message) {
            if (type == 'success') {
                Swal.fire({
                    title: message,
                    icon: type,
                    //html: 'Redireccionando...',
                    timer: 5000, // Tiempo en milisegundos antes de la redirección
                    timerProgressBar: true,
                    onBeforeOpen: () => {
                        Swal.showLoading()
                        timerInterval = setInterval(() => {
                            const content = Swal.getContent()
                            if (content) {
                                const b = content.querySelector('b')
                                if (b) {
                                    b.textContent = Swal.getTimerLeft()
                                }
                            }
                        }, 100)
                    },
                    onClose: () => {
                        clearInterval(timerInterval)
                    }
                }).then((result) => {
                    if (result.dismiss === Swal.DismissReason.timer) {
                        // Redireccionar después de que se complete el temporizador
                        window.location.reload();
                    }
                    // Redireccionar con boton o fuera del alert
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    title: message,
                    icon: type,
                    //html: 'Redireccionando...',
                    timer: 5000, // Tiempo en milisegundos antes de la redirección
                    timerProgressBar: true,
                    onBeforeOpen: () => {
                        Swal.showLoading()
                        timerInterval = setInterval(() => {
                            const content = Swal.getContent()
                            if (content) {
                                const b = content.querySelector('b')
                                if (b) {
                                    b.textContent = Swal.getTimerLeft()
                                }
                            }
                        }, 100)
                    },
                    onClose: () => {
                        clearInterval(timerInterval)
                    }
                });

            }

        }
    </script>
</body>

</html>