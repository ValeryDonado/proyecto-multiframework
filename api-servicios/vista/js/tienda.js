const { createApp } = Vue;

// Dirección de la API (la misma que sirve esta página)
const API = '/api';

// Dirección de las fotos, que se guardan en Laravel (admin-core)
const RUTA_IMAGENES = 'http://127.0.0.1:8000/storage/';

createApp({
    data() {
        return {
            productos: [],
            busqueda: '',
            categoriaElegida: '',
            vista: 'tarjetas',
            cargando: true,
            mensaje: '',
            tipo: 'success',
            temporizador: null
        };
    },

    computed: {
        // Lista de categorías sin repetir, para el desplegable
        categorias() {
            return [...new Set(this.productos.map(p => p.categoria))].sort();
        },

        // Productos que cumplen la búsqueda y la categoría elegida
        filtrados() {
            const texto = this.busqueda.trim().toLowerCase();
            return this.productos.filter(p => {
                const coincideTexto =
                    p.nombre.toLowerCase().includes(texto) ||
                    p.categoria.toLowerCase().includes(texto);
                const coincideCategoria =
                    !this.categoriaElegida || p.categoria === this.categoriaElegida;
                return coincideTexto && coincideCategoria;
            });
        }
    },

    methods: {
        async cargar() {
            try {
                const respuesta = await fetch(API + '/productos');
                this.productos = await respuesta.json();
            } catch (error) {
                this.avisar('No se pudo conectar con la API', 'danger');
            } finally {
                this.cargando = false;
            }
        },

        async comprar(id) {
            try {
                const respuesta = await fetch(API + '/productos/descontar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, cantidad: 1 })
                });
                const datos = await respuesta.json();

                if (respuesta.ok) {
                    this.avisar('Compra simulada. Quedan' + datos.stock + 'unidades', 'success');
                } else {
                    this.avisar(datos.error, 'danger');
                }
                this.cargar();
            } catch (error) {
                this.avisar('No se pudo conectar con la API', 'danger');
            }
        },

        // Muestra un aviso y lo oculta a los 3 segundos y medio
        avisar(texto, tipo) {
            this.mensaje = texto;
            this.tipo = tipo;
            clearTimeout(this.temporizador);
            this.temporizador = setTimeout(() => { this.mensaje = ''; }, 3500);
        },

        imagen(producto) {
            return RUTA_IMAGENES + producto.ruta_imagen;
        },

        sinStock(producto) {
            return producto.stock <= 0;
        },

        formato(valor) {
            return '$' + Number(valor).toLocaleString('es-CO');
        }
    },

    mounted() {
        this.cargar();
    }
}).mount('#app');