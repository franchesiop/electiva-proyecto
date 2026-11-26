$(function () {
    $('#tabla-productos').DataTable({
        language: {
            search: 'Buscar:',
            lengthMenu: 'Mostrar _MENU_',
            info: 'Mostrando _START_ a _END_ de _TOTAL_',
            infoEmpty: '0 registros',
            emptyTable: 'No hay productos registrados',
            paginate: { previous: 'Anterior', next: 'Siguiente' }
        }
    });

    $('#imagen-producto').on('change', function () {
        const archivo = this.files[0];
        if (!archivo) {
            $('#vista-previa').addClass('d-none');
            return;
        }
        $('#imagen-vista-previa').attr('src', URL.createObjectURL(archivo));
        $('#nombre-vista-previa').text(archivo.name);
        $('#vista-previa').removeClass('d-none');
    });
});