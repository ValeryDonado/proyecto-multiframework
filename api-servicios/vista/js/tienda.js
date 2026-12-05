const { createApp } = Vue;

// Dirección de la API (la misma que sirve esta página)
const API = '/api';

// Dirección de las fotos, que se guardan en Laravel (admin-core)
const RUTA_IMAGENES = 'http://127.0.0.1:8000/storage/';

// Nombre con el que se guarda el carrito en el navegador
const CLAVE_CARRITO = 'votanica_carrito';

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
            temporizador: null,

            // Carrito: lista de { id, cantidad } en el orden en que se añadieron
            carrito: [],
            carritoAbierto: false,
            comprando: false,
            recibo: null
        };
    },

    computed: {
        categorias() {
            return [...new Set(this.productos.map(p => p.categoria))].sort();
        },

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
        },

        // Productos del carrito con sus datos actuales
        lineas() {
            return this.carrito
                .map(item => {
                    const p = this.productos.find(x => x.id === item.id);
                    return p ? { ...p, cantidad: item.cantidad, subtotal: p.precio * item.cantidad } : null;
                })
                .filter(Boolean);
        },

        total() {
            return this.lineas.reduce((suma, l) => suma + l.subtotal, 0);
        },

        cantidadTotal() {
            return this.lineas.reduce((suma, l) => suma + l.cantidad, 0);
        }
    },

    methods: {
        // ---------- Productos ----------
        async cargar() {
            try {
                const respuesta = await fetch(API + '/productos');
                const lista = await respuesta.json();

                this.productos = lista.map(p => ({
                    ...p,
                    id: Number(p.id),
                    stock: Number(p.stock),
                    precio: Number(p.precio)
                }));
                this.ajustarCarrito();
            } catch (error) {
                this.avisar('No se pudo conectar con la API', 'danger');
            } finally {
                this.cargando = false;
            }
        },

        // Compra rápida de una sola unidad
        async comprar(id) {
            try {
                const respuesta = await fetch(API + '/productos/descontar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, cantidad: 1 })
                });
                const datos = await respuesta.json();

                if (respuesta.ok) {
                    this.avisar('Compra simulada. Quedan ' + datos.stock + ' unidades', 'success');
                } else {
                    this.avisar(datos.error, 'danger');
                }
                this.cargar();
            } catch (error) {
                this.avisar('No se pudo conectar con la API', 'danger');
            }
        },

        // ---------- Carrito ----------
        cantidadEnCarrito(id) {
            const item = this.carrito.find(i => i.id === id);
            return item ? item.cantidad : 0;
        },

        agregar(producto) {
            const existente = this.carrito.find(i => i.id === producto.id);
            const enCarrito = existente ? existente.cantidad : 0;

            if (enCarrito >= producto.stock) {
                this.avisar('Ya tienes en el carrito todas las unidades disponibles', 'danger');
                return;
            }

            if (existente) {
                existente.cantidad++;
            } else {
                this.carrito.push({ id: producto.id, cantidad: 1 });
            }

            this.guardar();
            this.avisar(producto.nombre + ' se añadió al carrito', 'success');
        },

        cambiarCantidad(linea, cambio) {
            const nueva = linea.cantidad + cambio;

            if (nueva <= 0) {
                this.quitar(linea.id);
                return;
            }
            if (nueva > linea.stock) {
                this.avisar('No hay más unidades disponibles', 'danger');
                return;
            }

            const item = this.carrito.find(i => i.id === linea.id);
            item.cantidad = nueva;
            this.guardar();
        },

        quitar(id) {
            this.carrito = this.carrito.filter(i => i.id !== id);
            this.guardar();
        },

        vaciar() {
            this.carrito = [];
            this.guardar();
        },

        // Compra todo el carrito de una vez
        async comprarCarrito() {
            if (this.lineas.length === 0 || this.comprando) { return; }
            this.comprando = true;

            const resumen = {
                lineas: this.lineas.map(l => ({ nombre: l.nombre, cantidad: l.cantidad, subtotal: l.subtotal })),
                total: this.total,
                fecha: new Date().toLocaleString('es-CO')
            };

            try {
                const respuesta = await fetch(API + '/productos/descontar-varios', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ items: this.carrito })
                });
                const datos = await respuesta.json();

                if (respuesta.ok) {
                    this.recibo = resumen;
                    this.vaciar();
                } else {
                    this.avisar(datos.error, 'danger');
                }
                await this.cargar();
            } catch (error) {
                this.avisar('No se pudo conectar con la API', 'danger');
            } finally {
                this.comprando = false;
            }
        },

        cerrarRecibo() {
            this.recibo = null;
            this.carritoAbierto = false;
        },

        // Quita del carrito lo que ya no existe o se agotó, y ajusta las cantidades
        ajustarCarrito() {
            this.carrito = this.carrito
                .map(item => {
                    const p = this.productos.find(x => x.id === item.id);
                    if (!p || p.stock <= 0) { return null; }
                    return { id: item.id, cantidad: Math.min(item.cantidad, p.stock) };
                })
                .filter(Boolean);
            this.guardar();
        },

        // El carrito se conserva aunque recargues la página
        guardar() {
            try {
                localStorage.setItem(CLAVE_CARRITO, JSON.stringify(this.carrito));
            } catch (error) { /* si el navegador no deja guardar, se sigue sin guardar */ }
        },

        restaurar() {
            try {
                const guardado = JSON.parse(localStorage.getItem(CLAVE_CARRITO));
                if (Array.isArray(guardado)) { this.carrito = guardado; }
            } catch (error) {
                this.carrito = [];
            }
        },

        // ---------- Utilidades ----------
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
        this.restaurar();
        this.cargar();

        // Escape cierra el carrito
        document.addEventListener('keydown', evento => {
            if (evento.key === 'Escape') { this.carritoAbierto = false; }
        });
    }
}).mount('#app');