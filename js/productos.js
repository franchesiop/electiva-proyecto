$(function () {
    const urlControlador = 'index.php?pagina=productos';
    const limiteBytes = 4 * 1024 * 1024;
    const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

    function mostrarAlerta(mensaje, tipo) {
        const $alerta = $('#alerta-flotante');
        $alerta.stop(true, true)
            .removeClass('alert-success alert-danger')
            .addClass('alert-' + tipo)
            .text(mensaje)
            .prop('hidden', false)
            .hide()
            .slideDown(250);

        setTimeout(function () {
            $alerta.slideUp(250, function () {
                $alerta.prop('hidden', true);
            });
        }, 3500);
    }

    // inicio gabo
    let urlPreviaActual = null;

    setTimeout(function () {
        $('#pantalla-carga').fadeOut(450, function () {
            $(this).remove();
        });
    }, 400);

    function cambiarSeccion(seccionMostrar) {
        const $catalogo = $('#seccion-catalogo');
        const $registro = $('#seccion-registro');

        if (seccionMostrar === 'registro') {
            if (!$registro.prop('hidden')) return;
            $('#btn-nav-registro').removeClass('btn-outline-light').addClass('btn-light');
            $('#btn-nav-catalogo').removeClass('btn-light').addClass('btn-outline-light');
            $catalogo.stop(true, true).fadeOut(220, function () {
                $catalogo.prop('hidden', true);
                $registro.stop(true, true).prop('hidden', false).css({ display: 'block', opacity: 0, left: '20px' }).animate({ opacity: 1, left: '0px' }, 300);
            });
        } else {
            if (!$catalogo.prop('hidden')) return;
            $('#btn-nav-catalogo').removeClass('btn-outline-light').addClass('btn-light');
            $('#btn-nav-registro').removeClass('btn-light').addClass('btn-outline-light');
            $registro.stop(true, true).fadeOut(220, function () {
                $registro.prop('hidden', true);
                $catalogo.stop(true, true).prop('hidden', false).css({ display: 'block', opacity: 0, left: '-20px' }).animate({ opacity: 1, left: '0px' }, 300);
                tablaProductos.columns.adjust();
            });
        }
    }

    $('#btn-nav-catalogo, #btn-volver-catalogo').on('click', function () {
        cambiarSeccion('catalogo');
    });

    $('#btn-nav-registro, #btn-ir-registro').on('click', function () {
        cambiarSeccion('registro');
    });

    function formatearPeso(bytes) {
        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + ' KB';
        }
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function reiniciarVistaPrevia(animarSalida) {
        const $caja = $('#caja-vista-previa');
        if (animarSalida && !$caja.prop('hidden')) {
            $caja.removeClass('activa').addClass('saliendo');
            setTimeout(function () {
                limpiarNodoPrevia();
            }, 300);
        } else {
            limpiarNodoPrevia();
        }
    }

    function limpiarNodoPrevia() {
        if (urlPreviaActual) {
            URL.revokeObjectURL(urlPreviaActual);
            urlPreviaActual = null;
        }
        $('#imagen').val('');
        $('#img-vista-previa').attr('src', '');
        $('#caja-vista-previa').removeClass('activa saliendo').prop('hidden', true);
    }

    $('#imagen').on('change', function () {
        const archivo = this.files[0];
        if (!archivo) {
            reiniciarVistaPrevia(false);
            return;
        }

        if (!tiposPermitidos.includes(archivo.type)) {
            reiniciarVistaPrevia(false);
            mostrarAlerta('Formato inválido. Selecciona JPG, PNG o WebP.', 'danger');
            return;
        }

        if (archivo.size > limiteBytes) {
            reiniciarVistaPrevia(false);
            mostrarAlerta('La imagen supera el máximo de 4 MB.', 'danger');
            return;
        }

        if (urlPreviaActual) {
            URL.revokeObjectURL(urlPreviaActual);
        }

        urlPreviaActual = URL.createObjectURL(archivo);
        $('#img-vista-previa').attr('src', urlPreviaActual);
        $('#nombre-archivo-previa').text(archivo.name);
        $('#peso-archivo-previa').text(formatearPeso(archivo.size));

        const $caja = $('#caja-vista-previa').removeClass('saliendo').prop('hidden', false);
        $caja[0].offsetWidth;
        $caja.addClass('activa');
    });

    $('#btn-quitar-imagen').on('click', function () {
        reiniciarVistaPrevia(true);
    });

    $('#btn-limpiar-form').on('click', function () {
        reiniciarVistaPrevia(true);
    });
    // fin gabo

    // inicio franchesco
    $('#formProducto').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('accion', 'incluir');

        $('#btn-guardar-producto').prop('disabled', true);
        $('#contenedor-progreso').prop('hidden', false);
        $('#barra-progreso').css('width', '0%').text('0%');

        $.ajax({
            url: urlControlador,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            xhr: function () {
                const xhr = $.ajaxSettings.xhr();
                $(xhr.upload).on('progress', function (ev) {
                    const evento = ev.originalEvent;
                    if (evento.lengthComputable) {
                        const porcentaje = Math.round((evento.loaded * 100) / evento.total);
                        $('#barra-progreso').css('width', porcentaje + '%').text(porcentaje + '%');
                    }
                });
                return xhr;
            }
        }).done(function (res) {
            if (res.resultado === 'incluir') {
                $('#formProducto')[0].reset();
                reiniciarVistaPrevia(false);
                mostrarAlerta(res.mensaje, 'success');
                cambiarSeccion('catalogo');
                cargarCatalogo();
            } else {
                mostrarAlerta(res.mensaje, 'danger');
            }
        }).fail(function () {
            mostrarAlerta('Error de conexión al guardar el producto.', 'danger');
        }).always(function () {
            $('#btn-guardar-producto').prop('disabled', false);
            setTimeout(function () {
                $('#contenedor-progreso').prop('hidden', true);
            }, 500);
        });
    });

    $('#tablaProductos').on('click', '.btn-eliminar', function () {
        const $fila = $(this).closest('tr');
        const datosFila = tablaProductos.row($fila).data();
        if (!datosFila) return;

        $(this).prop('disabled', true);

        $.post(urlControlador, { accion: 'eliminar', id: datosFila.id }, null, 'json')
            .done(function (res) {
                if (res.resultado === 'eliminar') {
                    animarSalidaFila($fila, function () {
                        mostrarAlerta(res.mensaje, 'success');
                        cargarCatalogo();
                    });
                } else {
                    mostrarAlerta(res.mensaje, 'danger');
                }
            })
            .fail(function () {
                mostrarAlerta('No se pudo eliminar el producto.', 'danger');
            });
    });
    // fin franchesco

    // inicio jesus
    const tablaProductos = $('#tablaProductos').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25],
        order: [],
        language: {
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ productos',
            infoEmpty: 'Sin productos',
            infoFiltered: '(filtrado de _MAX_)',
            emptyTable: 'No hay productos registrados todavía.',
            zeroRecords: 'No se encontraron coincidencias.',
            paginate: { first: 'Primera', previous: 'Anterior', next: 'Siguiente', last: 'Última' }
        },
        columns: [
            {
                data: 'imagen',
                orderable: false,
                render: function (data) {
                    return '<img src="uploads/' + data + '" class="miniatura-tabla border" alt="Producto">';
                }
            },
            { data: 'codigo', render: $.fn.dataTable.render.text() },
            { data: 'nombre', render: $.fn.dataTable.render.text() },
            { data: 'categoria', render: $.fn.dataTable.render.text() },
            {
                data: 'precio',
                render: function (data) {
                    return '$' + parseFloat(data).toFixed(2);
                }
            },
            { data: 'stock' },
            {
                data: null,
                orderable: false,
                className: 'text-center',
                render: function () {
                    return '<div class="d-flex justify-content-center gap-1">' +
                        '<button type="button" class="btn btn-sm btn-outline-dark btn-ver">Ver</button>' +
                        '<button type="button" class="btn btn-sm btn-outline-danger btn-eliminar">Eliminar</button>' +
                        '</div>';
                }
            }
        ]
    });

    function animarEntradaFilas() {
        $('#tablaProductos tbody tr').each(function (indice) {
            $(this)
                .addClass('fila-entrada')
                .delay(indice * 65)
                .animate({ opacity: 1 }, {
                    duration: 280,
                    step: function (ahora) {
                        const desplazamiento = 12 * (1 - ahora);
                        $(this).css('transform', 'translateY(' + desplazamiento + 'px)');
                    },
                    complete: function () {
                        $(this).removeClass('fila-entrada').css('transform', '');
                    }
                });
        });
    }

    function animarSalidaFila($fila, callback) {
        $fila.addClass('fila-eliminando');
        setTimeout(function () {
            $fila.fadeOut(200, function () {
                callback();
            });
        }, 320);
    }

    function cargarCatalogo() {
        $('#btn-actualizar').prop('disabled', true);
        $('#estado-listado').text('Cargando catálogo...');
        $('#contenedor-tabla').hide().prop('hidden', true);
        $('#esqueleto-listado').prop('hidden', false).show();

        const esperaMinima = $.Deferred();
        setTimeout(function () {
            esperaMinima.resolve();
        }, 550);

        const peticion = $.post(urlControlador, { accion: 'consultar' }, null, 'json');

        $.when(peticion, esperaMinima).done(function (respuestaAjax) {
            const res = respuestaAjax[0];
            if (res.resultado === 'consultar') {
                tablaProductos.clear().rows.add(res.datos).draw(false);
                $('#esqueleto-listado').fadeOut(200, function () {
                    $(this).prop('hidden', true);
                    $('#contenedor-tabla').prop('hidden', false).fadeIn(250);
                    tablaProductos.columns.adjust();
                    animarEntradaFilas();
                });
                $('#estado-listado').text('Catálogo actualizado');
            } else {
                $('#esqueleto-listado').prop('hidden', true);
                mostrarAlerta(res.mensaje, 'danger');
            }
        }).fail(function () {
            $('#esqueleto-listado').prop('hidden', true);
            mostrarAlerta('Error al cargar los productos.', 'danger');
        }).always(function () {
            $('#btn-actualizar').prop('disabled', false);
        });
    }

    $('#btn-actualizar').on('click', function () {
        cargarCatalogo();
    });

    $('#tablaProductos').on('click', '.btn-ver', function () {
        const datosFila = tablaProductos.row($(this).closest('tr')).data();
        if (!datosFila) return;

        $.post(urlControlador, { accion: 'detalle', id: datosFila.id }, null, 'json')
            .done(function (res) {
                if (res.resultado === 'detalle') {
                    const p = res.producto;
                    $('#detalle-imagen').removeClass('visible').attr('src', 'uploads/' + p.imagen);
                    $('#detalle-nombre').text(p.nombre);
                    $('#detalle-codigo').text(p.codigo);
                    $('#detalle-categoria').text(p.categoria);
                    $('#detalle-precio').text('$' + parseFloat(p.precio).toFixed(2));
                    $('#detalle-stock').text(p.stock + ' uds.');
                    $('#modalDetalleProducto').modal('show');
                } else {
                    mostrarAlerta(res.mensaje, 'danger');
                }
            });
    });

    $('#modalDetalleProducto').on('shown.bs.modal', function () {
        $('#detalle-imagen').addClass('visible');
    });

    cargarCatalogo();
    // fin jesus
});