{{--
    Carrito de consulta del catalogo publico.

    El cliente arma una lista de repuestos (cantidades incluidas) y la envia
    por WhatsApp al taller: no hay pago ni pedido en el sistema, es una
    consulta de precio/disponibilidad. El carrito vive en el navegador
    (localStorage, por taller) y sobrevive a recargas y a cambios de filtro.

    Espera: $colorview, $tenantid, $empresa y $whatsappCatalogo (numero en
    formato internacional o null). Expone window.CatalogoCarrito para que la
    pagina del catalogo sincronice las tarjetas y el modal de detalle.
--}}
@php $dark = $colorview == 'dark'; @endphp

{{-- Boton flotante --}}
<button id="cart-fab" type="button" aria-label="Abrir carrito de consulta"
    class="fixed bottom-5 right-5 z-40 flex items-center gap-2 pl-4 pr-5 py-3.5 rounded-2xl text-xs font-black uppercase tracking-wider text-white shadow-2xl transition-all hover:scale-105 {{ $dark ? 'bg-brand-600 shadow-brand-500/30' : 'bg-red-500 shadow-red-500/30' }}">
    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
    <span class="hidden sm:inline">Mi consulta</span>
    <span id="cart-fab-count"
        class="min-w-[1.4rem] h-[1.4rem] px-1 rounded-full bg-white text-[11px] font-black flex items-center justify-center {{ $dark ? 'text-brand-600' : 'text-red-600' }}">0</span>
</button>

{{-- Panel lateral --}}
<div id="cart-root" class="fixed inset-0 z-[60] hidden">
    <div id="cart-overlay" class="absolute inset-0 bg-black/70 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

    <aside id="cart-panel" role="dialog" aria-modal="true" aria-label="Carrito de consulta"
        class="absolute right-0 top-0 h-full w-full max-w-md flex flex-col translate-x-full transition-transform duration-300 border-l {{ $dark ? 'bg-slate-950 border-white/10 text-gray-300' : 'bg-white border-slate-200 text-slate-700' }}">

        <header class="flex items-center justify-between px-5 py-4 border-b {{ $dark ? 'border-white/5' : 'border-slate-100' }}">
            <div>
                <h3 class="text-sm font-black uppercase tracking-wider {{ $dark ? 'text-gray-200' : 'text-slate-800' }}">Tu consulta</h3>
                <p id="cart-subtitle" class="text-[11px] {{ $dark ? 'text-gray-500' : 'text-slate-400' }}">Sin repuestos</p>
            </div>
            <button id="cart-close" type="button" aria-label="Cerrar carrito"
                class="w-9 h-9 rounded-xl border flex items-center justify-center transition-all {{ $dark ? 'bg-slate-900 border-white/5 text-gray-400 hover:text-white' : 'bg-slate-50 border-slate-200 text-slate-500 hover:text-slate-800' }}">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </header>

        {{-- Vacio --}}
        <div id="cart-empty" class="flex-1 flex flex-col items-center justify-center gap-3 px-8 text-center">
            <i data-lucide="shopping-cart" class="w-12 h-12 {{ $dark ? 'text-brand-500/30' : 'text-red-500/30' }}"></i>
            <p class="text-sm font-bold {{ $dark ? 'text-gray-300' : 'text-slate-700' }}">Aún no agregaste repuestos</p>
            <p class="text-xs {{ $dark ? 'text-gray-500' : 'text-slate-500' }}">Elige los que necesitas y nos los envías por WhatsApp para confirmarte precio, disponibilidad e instalación.</p>
        </div>

        {{-- Con productos --}}
        <div id="cart-body" class="hidden flex-1 min-h-0 flex-col">
            <ul id="cart-items" class="flex-1 overflow-y-auto px-5 py-3 space-y-3"></ul>

            <div class="px-5 py-4 border-t space-y-3 {{ $dark ? 'border-white/5 bg-slate-950' : 'border-slate-100 bg-slate-50/60' }}">
                <div class="grid grid-cols-2 gap-2">
                    <input id="cart-nombre" type="text" maxlength="60" placeholder="Tu nombre (opcional)" autocomplete="name"
                        class="w-full border rounded-xl px-3 py-2 text-xs focus:outline-none {{ $dark ? 'bg-slate-900/60 border-white/10 focus:border-brand-500/50 text-gray-200 placeholder-gray-600' : 'bg-white border-slate-200 focus:border-red-500/50 text-slate-800 placeholder-slate-400' }}">
                    <input id="cart-moto" type="text" maxlength="60" placeholder="Moto o placa (opcional)"
                        class="w-full border rounded-xl px-3 py-2 text-xs focus:outline-none {{ $dark ? 'bg-slate-900/60 border-white/10 focus:border-brand-500/50 text-gray-200 placeholder-gray-600' : 'bg-white border-slate-200 focus:border-red-500/50 text-slate-800 placeholder-slate-400' }}">
                </div>
                <textarea id="cart-nota" rows="2" maxlength="200" placeholder="¿Algo más que debamos saber? (opcional)"
                    class="w-full border rounded-xl px-3 py-2 text-xs resize-none focus:outline-none {{ $dark ? 'bg-slate-900/60 border-white/10 focus:border-brand-500/50 text-gray-200 placeholder-gray-600' : 'bg-white border-slate-200 focus:border-red-500/50 text-slate-800 placeholder-slate-400' }}"></textarea>

                <div class="flex items-end justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $dark ? 'text-gray-500' : 'text-slate-400' }}">Total referencial</span>
                        <p class="text-[10px] {{ $dark ? 'text-gray-600' : 'text-slate-400' }}">Sujeto a confirmación del taller</p>
                    </div>
                    <span id="cart-total" class="text-xl font-black font-mono {{ $dark ? 'text-brand-400' : 'text-red-500' }}">S/ 0.00</span>
                </div>

                @if ($whatsappCatalogo)
                    <button id="cart-send" type="button"
                        class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-[0_0_20px_rgba(16,185,129,0.2)] flex items-center justify-center gap-2">
                        <i data-lucide="message-circle" class="w-4 h-4"></i> Enviar consulta por WhatsApp
                    </button>
                @else
                    <p class="text-xs rounded-xl border px-3 py-2.5 {{ $dark ? 'border-amber-500/30 bg-amber-500/10 text-amber-400' : 'border-amber-300 bg-amber-50 text-amber-700' }}">
                        Este taller aún no configuró su WhatsApp, por eso no se puede enviar la consulta desde aquí.
                    </p>
                @endif

                <button id="cart-clear" type="button"
                    class="w-full text-[11px] font-bold transition-all {{ $dark ? 'text-gray-500 hover:text-red-400' : 'text-slate-400 hover:text-red-500' }}">
                    Vaciar carrito
                </button>
            </div>
        </div>
    </aside>
</div>

<script>
    (function() {
        const KEY = 'catalogo_carrito_{{ $tenantid }}';
        const KEY_DATOS = KEY + '_datos';
        const WHATSAPP = @json($whatsappCatalogo);
        const EMPRESA = @json((string) ($empresa->nombre ?? ''));
        const DARK = @json($dark);
        const MAX_PRODUCTOS = 40;
        const MAX_CANTIDAD = 99;

        const $ = (id) => document.getElementById(id);
        const root = $('cart-root'), overlay = $('cart-overlay'), panel = $('cart-panel');
        const fab = $('cart-fab'), fabCount = $('cart-fab-count');
        const listEl = $('cart-items'), emptyEl = $('cart-empty'), bodyEl = $('cart-body');
        const totalEl = $('cart-total'), subtitleEl = $('cart-subtitle');
        const nombreEl = $('cart-nombre'), motoEl = $('cart-moto'), notaEl = $('cart-nota');

        const leer = (clave, vacio) => {
            try {
                const v = JSON.parse(localStorage.getItem(clave) || 'null');
                return v && typeof v === 'object' ? v : vacio;
            } catch (e) { return vacio; }
        };
        const guardar = (clave, valor) => {
            try { localStorage.setItem(clave, JSON.stringify(valor)); } catch (e) { /* modo privado / sin espacio */ }
        };

        let cart = leer(KEY, {});
        const datos = leer(KEY_DATOS, {});
        nombreEl.value = datos.nombre || '';
        motoEl.value = datos.moto || '';
        notaEl.value = datos.nota || '';

        const dinero = (n) => 'S/ ' + (Math.round(n * 100) / 100).toFixed(2);
        const items = () => Object.values(cart);
        const unidades = () => items().reduce((s, i) => s + i.qty, 0);
        const total = () => items().reduce((s, i) => s + i.price * i.qty, 0);

        function cambiado() {
            guardar(KEY, cart);
            render();
            sync();
        }

        function desdeTarjeta(card) {
            return {
                id: String(card.dataset.id),
                title: card.dataset.title || 'Producto',
                brand: card.dataset.brand || '',
                price: parseFloat(card.dataset.priceNum) || 0,
                img: card.dataset.hasImage === 'true' ? (card.dataset.url || '') : '',
                agotado: card.dataset.agotado === 'true',
                qty: 0,
            };
        }

        function cambiarCantidad(producto, delta) {
            const actual = cart[producto.id];
            const nueva = (actual ? actual.qty : 0) + delta;

            if (nueva <= 0) {
                delete cart[producto.id];
            } else {
                if (!actual && Object.keys(cart).length >= MAX_PRODUCTOS) {
                    alert('Puedes consultar hasta ' + MAX_PRODUCTOS + ' repuestos distintos a la vez.');
                    return;
                }
                cart[producto.id] = Object.assign({}, actual || producto, { qty: Math.min(nueva, MAX_CANTIDAD) });
            }
            cambiado();
        }

        // Refleja el carrito en las tarjetas del catalogo (boton "Agregar" o selector).
        function sync() {
            document.querySelectorAll('.product-card').forEach((card) => {
                const slot = card.querySelector('[data-cart-slot]');
                if (!slot) return;
                const enCarrito = cart[String(card.dataset.id)];
                const btn = slot.querySelector('[data-cart-add]');
                const stepper = slot.querySelector('[data-cart-stepper]');
                btn.classList.toggle('hidden', !!enCarrito);
                stepper.classList.toggle('hidden', !enCarrito);
                stepper.classList.toggle('flex', !!enCarrito);
                if (enCarrito) slot.querySelector('[data-cart-qty]').textContent = enCarrito.qty;
            });
            document.dispatchEvent(new CustomEvent('carrito:cambio'));
        }

        function fila(it) {
            const li = document.createElement('li');
            li.className = 'flex gap-3 rounded-xl border p-3 ' + (DARK ? 'bg-slate-900/40 border-white/5' : 'bg-white border-slate-200');

            const foto = document.createElement('div');
            foto.className = 'w-14 h-14 shrink-0 rounded-lg overflow-hidden flex items-center justify-center ' + (DARK ? 'bg-slate-900' : 'bg-slate-100');
            if (it.img) {
                const img = document.createElement('img');
                img.src = it.img; img.alt = ''; img.className = 'w-full h-full object-cover';
                foto.appendChild(img);
            } else {
                foto.innerHTML = '<i data-lucide="package" class="w-6 h-6 ' + (DARK ? 'text-brand-500/30' : 'text-red-500/30') + '"></i>';
            }

            const info = document.createElement('div');
            info.className = 'flex-1 min-w-0';
            const nombre = document.createElement('p');
            nombre.className = 'text-xs font-black uppercase leading-snug ' + (DARK ? 'text-gray-300' : 'text-slate-800');
            nombre.textContent = it.title;
            info.appendChild(nombre);

            if (it.agotado) {
                const aviso = document.createElement('p');
                aviso.className = 'text-[10px] font-bold ' + (DARK ? 'text-amber-400' : 'text-amber-600');
                aviso.textContent = 'Agotado: se consultará disponibilidad';
                info.appendChild(aviso);
            }

            const pie = document.createElement('div');
            pie.className = 'mt-2 flex items-center justify-between';

            const paso = document.createElement('div');
            paso.className = 'flex items-center rounded-lg border ' + (DARK ? 'border-white/10' : 'border-slate-200');
            const mk = (txt, accion, etiqueta) => {
                const b = document.createElement('button');
                b.type = 'button'; b.textContent = txt; b.dataset.accion = accion; b.dataset.id = it.id;
                b.setAttribute('aria-label', etiqueta);
                b.className = 'w-7 h-7 text-sm font-black ' + (DARK ? 'hover:bg-white/10' : 'hover:bg-slate-100');
                return b;
            };
            const q = document.createElement('span');
            q.className = 'w-8 text-center text-xs font-black font-mono';
            q.textContent = it.qty;
            paso.append(mk('−', 'dec', 'Quitar una unidad'), q, mk('+', 'inc', 'Agregar una unidad más'));

            const sub = document.createElement('span');
            sub.className = 'text-xs font-black font-mono ' + (DARK ? 'text-brand-400' : 'text-red-500');
            sub.textContent = dinero(it.price * it.qty);
            pie.append(paso, sub);
            info.appendChild(pie);

            const quitar = document.createElement('button');
            quitar.type = 'button'; quitar.dataset.accion = 'del'; quitar.dataset.id = it.id;
            quitar.setAttribute('aria-label', 'Quitar del carrito');
            quitar.className = 'self-start w-7 h-7 rounded-lg flex items-center justify-center text-sm ' + (DARK ? 'text-gray-500 hover:text-red-400' : 'text-slate-400 hover:text-red-500');
            quitar.textContent = '✕';

            li.append(foto, info, quitar);
            return li;
        }

        function render() {
            const lista = items();
            const n = unidades();
            fabCount.textContent = n;
            emptyEl.classList.toggle('hidden', lista.length > 0);
            bodyEl.classList.toggle('hidden', lista.length === 0);
            bodyEl.classList.toggle('flex', lista.length > 0);
            subtitleEl.textContent = lista.length === 0
                ? 'Sin repuestos'
                : n + (n === 1 ? ' unidad' : ' unidades') + ' · ' + lista.length + (lista.length === 1 ? ' repuesto' : ' repuestos');
            totalEl.textContent = dinero(total());

            listEl.replaceChildren(...lista.map(fila));
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        function abrir() {
            root.classList.remove('hidden');
            requestAnimationFrame(() => {
                overlay.classList.remove('opacity-0');
                panel.classList.remove('translate-x-full');
            });
            document.body.classList.add('overflow-hidden');
        }

        function cerrar() {
            overlay.classList.add('opacity-0');
            panel.classList.add('translate-x-full');
            setTimeout(() => {
                root.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }, 300);
        }

        function mensaje() {
            const saludo = EMPRESA.trim() ? 'Hola ' + EMPRESA.trim() + ',' : 'Hola,';
            const lineas = [saludo + ' quisiera consultar precio y disponibilidad de estos repuestos:', ''];
            items().forEach((it, i) => {
                const marca = it.brand && it.brand !== 'Sin marca' ? ' (' + it.brand + ')' : '';
                const aviso = it.agotado ? ' [consultar disponibilidad]' : '';
                lineas.push((i + 1) + '. ' + it.title + marca + ' x' + it.qty + ' - ' + dinero(it.price * it.qty) + aviso);
            });
            lineas.push('', '*Total referencial: ' + dinero(total()) + '*');
            if (nombreEl.value.trim()) lineas.push('Nombre: ' + nombreEl.value.trim());
            if (motoEl.value.trim()) lineas.push('Moto / placa: ' + motoEl.value.trim());
            if (notaEl.value.trim()) lineas.push('Nota: ' + notaEl.value.trim());
            lineas.push('', '¿Me confirman disponibilidad y tiempo de entrega o instalación? Gracias.');
            return lineas.join('\n');
        }

        function enviar() {
            if (!WHATSAPP || items().length === 0) return;
            window.open('https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent(mensaje()), '_blank', 'noopener');
        }

        // --- Eventos ---------------------------------------------------------
        document.addEventListener('click', (e) => {
            const card = e.target.closest('.product-card');
            const add = e.target.closest('[data-cart-add]');
            const inc = e.target.closest('[data-cart-inc]');
            const dec = e.target.closest('[data-cart-dec]');

            if (card && (add || inc || dec)) {
                e.preventDefault();
                e.stopPropagation();
                cambiarCantidad(desdeTarjeta(card), dec ? -1 : 1);
                return;
            }

            const accion = e.target.closest('[data-accion]');
            if (accion && listEl.contains(accion)) {
                const it = cart[accion.dataset.id];
                if (!it) return;
                if (accion.dataset.accion === 'del') cambiarCantidad(it, -it.qty);
                else cambiarCantidad(it, accion.dataset.accion === 'inc' ? 1 : -1);
            }
        });

        fab.addEventListener('click', abrir);
        overlay.addEventListener('click', cerrar);
        $('cart-close').addEventListener('click', cerrar);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !root.classList.contains('hidden')) cerrar();
        });
        $('cart-clear').addEventListener('click', () => {
            if (confirm('¿Vaciar todos los repuestos del carrito?')) { cart = {}; cambiado(); }
        });
        const btnEnviar = $('cart-send');
        if (btnEnviar) btnEnviar.addEventListener('click', enviar);

        [nombreEl, motoEl, notaEl].forEach((el) => el.addEventListener('input', () => {
            guardar(KEY_DATOS, { nombre: nombreEl.value, moto: motoEl.value, nota: notaEl.value });
        }));

        // API para la pagina del catalogo (modal de detalle y recarga por AJAX).
        window.CatalogoCarrito = {
            sync: sync,
            abrir: abrir,
            agregarDesdeTarjeta: (card) => cambiarCantidad(desdeTarjeta(card), 1),
            cantidad: (id) => (cart[String(id)] ? cart[String(id)].qty : 0),
        };

        render();
        sync();
    })();
</script>
