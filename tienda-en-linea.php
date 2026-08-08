<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'dbcon.php';

header("Content-Type: text/html; charset=UTF-8");

// Catálogo de Refacciones de Moto para sobreescribir la visualización sin tocar la BD
$catalogo_motos = [
    [
        'id' => '1',
        'titulo' => 'ESCAPE PERFORMANCE AKRAPOVIC',
        'subtitulo' => 'Sistema de escape en titanio para alto rendimiento',
        'precio' => 3499.00,
        'descuento' => 300.00,
        'precio_mayoreo' => 3000.00,
        'min_mayoreo' => 3,
        'imagen' => 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=600&q=80',
        'industria' => 'Yamaha, Honda',
        'categoria' => 'Escapes'
    ],
    [
        'id' => '2',
        'titulo' => 'CASCO RACING CARBON ECE',
        'subtitulo' => 'Casco certificado de fibra de carbono con visor anti-rayaduras',
        'precio' => 2199.00,
        'descuento' => 200.00,
        'precio_mayoreo' => 1850.00,
        'min_mayoreo' => 4,
        'imagen' => 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=600&q=80',
        'industria' => 'Universal',
        'categoria' => 'Cascos y Equipo'
    ],
    [
        'id' => '3',
        'titulo' => 'KIT TRANSMISION CADENA 520H',
        'subtitulo' => 'Kit de arrastre reforzado paso 520 con sprockets de acero',
        'precio' => 1250.00,
        'descuento' => 100.00,
        'precio_mayoreo' => 1000.00,
        'min_mayoreo' => 5,
        'imagen' => 'https://images.unsplash.com/photo-1609630875171-b1321377ee65?auto=format&fit=crop&w=600&q=80',
        'industria' => 'Kawasaki, Suzuki',
        'categoria' => 'Transmisión'
    ],
    [
        'id' => '4',
        'titulo' => 'BOMBA FRENO DELANTERO RADIAL',
        'subtitulo' => 'Sistema hidráulico deportivo con palanca de posición ajustable',
        'precio' => 890.00,
        'descuento' => 0.00,
        'precio_mayoreo' => 750.00,
        'min_mayoreo' => 5,
        'imagen' => 'https://images.unsplash.com/photo-1599819811279-d5ad9cccf838?auto=format&fit=crop&w=600&q=80',
        'industria' => 'Universal',
        'categoria' => 'Frenos'
    ],
    [
        'id' => '5',
        'titulo' => 'JUEGO LLANTAS MICHELIN PILOT',
        'subtitulo' => 'Neumáticos de alto agarre para calle y pista (120/70 + 180/55)',
        'precio' => 4200.00,
        'descuento' => 400.00,
        'precio_mayoreo' => 3600.00,
        'min_mayoreo' => 2,
        'imagen' => 'https://images.unsplash.com/photo-1589148938909-4d241c9117f0?auto=format&fit=crop&w=600&q=80',
        'industria' => 'BMW, Ducati',
        'categoria' => 'Llantas'
    ],
    [
        'id' => '6',
        'titulo' => 'FILTRO DE AIRE ALTO FLUJO K&N',
        'subtitulo' => 'Filtro lavable y reutilizable para mejor aceleración',
        'precio' => 650.00,
        'descuento' => 50.00,
        'precio_mayoreo' => 550.00,
        'min_mayoreo' => 6,
        'imagen' => 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=600&q=80',
        'industria' => 'Yamaha, Honda',
        'categoria' => 'Motor'
    ]
];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>MOTO PERFORMANCE 🏍️ | Refacciones y Piezas de Moto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="styles/sidenav.css">
    <link rel="stylesheet" href="styles/slickslider.css">
    
    <!-- Carga CSS Azul con bypass de caché -->
    <link rel="stylesheet" href="estilo-global.css?v=<?php echo time(); ?>">
</head>

<body>
    <?php 
    if (file_exists('menu.php')) {
        include 'menu.php'; 
    }
    ?>
    <div class="container-fluid">
        <div class="row mb-5 mt-5 justify-content-start" style="margin-top: 100px !important;padding:0px 10px;">
            
            <div class="col-12 p-0 mb-3">
                <div class="slickcard">
                    <div class="slickimg" data-aos="zoom-in">
                        <a style="width: 100%;" href="#">
                            <img src="https://dummyimage.com/1200x300/0f2b48/0066cc.png&text=🏍️+REFACCIONES+Y+PIEZAS+DE+ALTO+RENDIMIENTO" alt="promo motos">
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filtros Laterales de Moto -->
            <div class="col-12 col-md-2 category_list">
                <div class="form-floating mt-1 mb-3">
                    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar refacción...">
                    <label style="padding-left: 0px;" for="searchInput">Buscar pieza...</label>
                </div>

                <p class="mt-0 mb-0"><small>Marcas de Moto:</small></p>
                <label><input type="checkbox" name="all" class="all_item" value="all"> Todas</label>
                <label><input type="checkbox" name="industry[]" class="industry_item" value="Yamaha"> Yamaha</label>
                <label><input type="checkbox" name="industry[]" class="industry_item" value="Honda"> Honda</label>
                <label><input type="checkbox" name="industry[]" class="industry_item" value="Kawasaki"> Kawasaki</label>
                <label><input type="checkbox" name="industry[]" class="industry_item" value="Suzuki"> Suzuki</label>

                <p class="mt-3 mb-1"><small>Sistemas:</small></p>
                <label><input type="checkbox" name="category[]" class="category_item" value="Escapes"> Escapes</label>
                <label><input type="checkbox" name="category[]" class="category_item" value="Frenos"> Frenos</label>
                <label><input type="checkbox" name="category[]" class="category_item" value="Transmisión"> Transmisión</label>
                <label><input type="checkbox" name="category[]" class="category_item" value="Cascos y Equipo"> Cascos y Equipo</label>
                <label><input type="checkbox" name="category[]" class="category_item" value="Llantas"> Llantas</label>
            </div>

            <!-- Productos (Renderizado forzado de Motos) -->
            <div class="col-12 col-md-10 card-contain">
                <div class="row justify-content-start" id="productList">
                    <?php
                    foreach ($catalogo_motos as $registro) {
                        $precio_con_descuento_base = $registro['precio'] - $registro['descuento'];
                        $precio_final = $precio_con_descuento_base;
                        $precio_original = $registro['precio'];
                    ?>
                        <div class="col-6 col-md-3 product-item d-flex"
                            data-unitario="<?= $registro['precio']; ?>"
                            data-mayoreo="<?= $registro['precio_mayoreo']; ?>"
                            data-minmayoreo="<?= $registro['min_mayoreo']; ?>"
                            data-comision="0"
                            data-descuento="<?= $registro['descuento']; ?>"
                            id="product-card-<?= $registro['id']; ?>"
                            data-industry="<?= $registro['industria']; ?>"
                            data-category="<?= $registro['categoria']; ?>"
                            data-subcategory="">

                            <div class="card img-card-container w-100">
                                <a style="text-decoration: none; color: inherit;" href="ver-producto.php?id=<?= $registro['id']; ?>">
                                    <img src="<?= $registro['imagen']; ?>" class="card-img-top" alt="<?= $registro['titulo']; ?>">

                                    <div class="card-body" style="padding-bottom: 0px !important;">
                                        <h5 class="card-title text-uppercase"><?= $registro['titulo']; ?></h5>
                                        <p class="card-text text-truncate"><?= $registro['subtitulo']; ?></p>
                                        
                                        <p class="mb-1">
                                            <span id="price-display-<?= $registro['id']; ?>" class="fw-bold">
                                                $<?= number_format($precio_final, 2); ?>
                                            </span>

                                            <span id="old-price-display-<?= $registro['id']; ?>"
                                                style="text-decoration: line-through; font-size: 13px; margin-left: 8px; <?= ($registro['descuento'] <= 0) ? 'display:none;' : ''; ?>">
                                                <b>$<?= number_format($precio_original, 2); ?></b>
                                            </span>
                                        </p>

                                        <?php if ($registro['min_mayoreo'] > 0 && $registro['precio_mayoreo'] > 0): ?>
                                            <div style="font-size: 11px; color: #0066cc; font-weight: 600;" class="mb-2">
                                                <i class="bi bi-tags-fill"></i> Mayoreo desde <?= $registro['min_mayoreo'] ?> pzs.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </a>
                                
                                <div class="d-flex align-items-center p-3 mt-auto">
                                    <button onclick="addCart('<?= $registro['id']; ?>')" class="btn btn-danger w-100" id="btn-add-<?= $registro['id']; ?>">
                                        <small><i class="bi bi-cart-plus-fill"></i><span class="add-text"> Añadir</span></small>
                                    </button>

                                    <div id="counter-<?= $registro['id']; ?>" class="ms-2 align-items-center" style="display: none;">
                                        <button class="btn btn-sm btn-outline-primary" onclick="changeQuantity('<?= $registro['id']; ?>', -1)">−</button>
                                        <span id="qty-<?= $registro['id']; ?>" class="mx-2 fw-bold">0</span>
                                        <button class="btn btn-sm btn-outline-primary" onclick="changeQuantity('<?= $registro['id']; ?>', 1)">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (file_exists('footer.php')) { include 'footer.php'; } ?>

    <div class="floating-button" id="cartButton" style="display: none;">
        <a href="carrito-de-compras.php">
            <span style="background-color: #ffffff; color: #0f2b48; padding: 4px 8px; border-radius: 50px; margin-right: 8px;">
                <i class="bi bi-cart-check-fill"></i>
                <span id="cartCount" style="font-weight: bold; margin-left: 2px;"></span>
            </span>
            Ver Carrito
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script/filtros.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const cartButton = document.getElementById("cartButton");
            const cartCount = document.getElementById("cartCount");

            function getCart() { return JSON.parse(localStorage.getItem("empresaCart")) || []; }
            function saveCart(cart) {
                localStorage.setItem("empresaCart", JSON.stringify(cart));
                window.dispatchEvent(new Event("cartUpdated"));
            }

            function actualizarBotonCarrito() {
                const cart = getCart();
                if (Array.isArray(cart) && cart.length > 0) {
                    cartButton.style.display = "block";
                    cartCount.textContent = cart.length;
                } else {
                    cartButton.style.display = "none";
                }
            }

            actualizarBotonCarrito();
            window.addEventListener("cartUpdated", actualizarBotonCarrito);

            function addCart(id) {
                let cart = getCart();
                let existing = cart.find(item => item.id === id);
                if (existing) { existing.cantidad++; } else { cart.push({ id: id, cantidad: 1 }); }
                saveCart(cart);
                updateQuantityDisplay(id);
            }

            function changeQuantity(id, change) {
                let cart = getCart();
                let existing = cart.find(item => item.id === id);
                if (existing) {
                    existing.cantidad += change;
                    if (existing.cantidad <= 0) { cart = cart.filter(item => item.id !== id); }
                } else if (change > 0) {
                    cart.push({ id: id, cantidad: 1 });
                }
                saveCart(cart);
                updateQuantityDisplay(id);
            }

            function updateQuantityDisplay(id) {
                const cart = getCart();
                const item = cart.find(i => i.id === id);
                const qty = item ? item.cantidad : 0;
                const qtySpan = document.getElementById(`qty-${id}`);
                const counterDiv = document.getElementById(`counter-${id}`);
                const addBtn = document.getElementById(`btn-add-${id}`);

                if (qty > 0) {
                    if (qtySpan) qtySpan.textContent = qty;
                    if (counterDiv) counterDiv.style.display = "flex";
                    if (addBtn && addBtn.querySelector(".add-text")) addBtn.querySelector(".add-text").style.display = "none";
                } else {
                    if (counterDiv) counterDiv.style.display = "none";
                    if (addBtn && addBtn.querySelector(".add-text")) addBtn.querySelector(".add-text").style.display = "inline";
                }
            }

            getCart().forEach(item => updateQuantityDisplay(item.id));
            window.addCart = addCart;
            window.changeQuantity = changeQuantity;
        });
    </script>
</body>
</html>