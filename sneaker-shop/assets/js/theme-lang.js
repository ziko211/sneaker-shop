/* ============================================================
   SNEAKER SHOP — Theme (Dark Mode) & Language Switcher
   Self-contained module — loads before DOMContentLoaded
   so there is zero flash of wrong theme on page load.
   ============================================================ */

// ============================================================
// 1. THEME — apply immediately (before paint) to prevent FOUC
// ============================================================
(function () {
    const saved = localStorage.getItem('ss_theme');
    if (saved === 'dark') {
        document.documentElement.classList.add('dark-mode');
    }
})();

// ============================================================
// 2. TRANSLATIONS
// ============================================================
const TRANSLATIONS = {
    en: {
        // Top bar
        'topbar.shipping': 'Free shipping on orders over DH 300',
        'topbar.welcome': 'Welcome',
        'topbar.logout': 'Logout',
        'topbar.login': 'Login',
        'topbar.register': 'Register',

        // Nav
        'nav.home': 'Home',
        'nav.shop': 'Shop',
        'nav.cart': 'Cart',
        'nav.login': 'Login',
        'nav.logout': 'Logout',

        // Home hero
        'hero.badge': 'New Arrivals 2025',
        'hero.title1': 'Step Into',
        'hero.title2': 'Your',
        'hero.title3': 'Game',
        'hero.subtitle': 'Premium sneakers for every lifestyle. From track to street, find your perfect pair from our curated collection of elite footwear.',
        'hero.cta.shop': 'Shop Now',
        'hero.cta.view': 'View Collection',
        'hero.stat1': 'Styles',
        'hero.stat2': 'Customers',
        'hero.stat3': 'Rating',

        // Features bar
        'feat.shipping.title': 'Free Shipping',
        'feat.shipping.desc': 'On all orders over DH 300',
        'feat.returns.title': 'Easy Returns',
        'feat.returns.desc': '10-day return policy',
        'feat.secure.title': 'Secure Payment',
        'feat.secure.desc': '100% secure checkout',
        'feat.support.title': '24/7 Support',
        'feat.support.desc': 'Always here to help',

        // Categories section
        'cat.label': 'Browse By',
        'cat.title': 'Shop Categories',
        'cat.running': 'Running',
        'cat.lifestyle': 'Lifestyle',
        'cat.basketball': 'Basketball',
        'cat.retro': 'Retro',
        'cat.perf-gear': 'Performance gear',
        'cat.everyday': 'Everyday style',
        'cat.court': 'Court ready',
        'cat.classic': 'Classic styles',

        // Featured products
        'feat-prod.label': 'Hand Picked',
        'feat-prod.title': 'Featured Products',
        'feat-prod.subtitle': 'Discover our most popular and newest sneakers, curated for you.',
        'feat-prod.btn': 'View All Products',

        // Promo banner
        'promo.title': 'Season Sale — Up to 40% Off',
        'promo.sub': 'Limited time offer on select styles. Don\'t miss out.',
        'promo.btn': 'Shop the Sale',

        // Latest arrivals
        'latest.label': 'Just Dropped',
        'latest.title': 'Latest Arrivals',

        // Buttons
        'btn.add': 'Add to Cart',
        'btn.view': 'View',
        'btn.checkout': 'Proceed to Checkout',
        'btn.place': 'Place Order',
        'btn.shop.now': 'Shop Now',
        'btn.continue': 'Continue Shopping',
        'btn.update': 'Update Cart',
        'btn.subscribe': 'Subscribe',

        // Shop page
        'shop.title': 'Our Store',
        'shop.search': 'Search sneakers...',
        'shop.search.btn': 'Search',
        'shop.all-cats': 'All Categories',
        'shop.sort': 'Sort By',
        'shop.newest': 'Newest First',
        'shop.price-lo': 'Price: Low to High',
        'shop.price-hi': 'Price: High to Low',
        'shop.name-az': 'Name: A to Z',
        'shop.max-price': 'Max Price',
        'shop.apply': 'Apply Filter',
        'shop.clear': '✕ Clear Filters',
        'shop.found': 'products found',
        'shop.no-result': 'No Products Found',
        'shop.no-desc': 'Try adjusting your filters or search terms.',
        'shop.browse': 'Browse All',
        'shop.in': 'in',
        'shop.for': 'for',

        // Cart page
        'cart.title': 'Your Cart',
        'cart.product': 'Product',
        'cart.price': 'Price',
        'cart.qty': 'Quantity',
        'cart.total': 'Total',
        'cart.empty.title': 'Your Cart is Empty',
        'cart.empty.desc': 'Looks like you haven\'t added anything yet. Start shopping!',
        'cart.summary': 'Order Summary',
        'cart.subtotal': 'Subtotal',
        'cart.shipping': 'Shipping',
        'cart.free': 'Free',
        'cart.order-total': 'Total',
        'cart.free-ship-hint': 'more for free shipping!',
        'cart.secure': 'Secure Payment',

        // Checkout page
        'checkout.title': 'Checkout',
        'checkout.ship': 'Shipping Details',
        'checkout.name': 'Full Name',
        'checkout.email': 'Email Address',
        'checkout.address': 'Shipping Address',
        'checkout.payment': 'Payment Info',
        'checkout.card': 'Card Number',
        'checkout.expiry': 'Expiry Date',
        'checkout.cvv': 'CVV',
        'checkout.demo': '🔒 Demo mode — no real payment processed.',
        'checkout.review': 'Order Review',
        'checkout.qty': 'Qty',
        'checkout.success.title': 'Order Placed!',
        'checkout.success.desc': 'Thank you! Your order has been confirmed. You\'ll receive a confirmation shortly.',
        'checkout.success.btn': 'Continue Shopping',

        // Auth pages
        'login.title': 'Welcome Back',
        'login.subtitle': 'Sign in to your account',
        'login.email': 'Email Address',
        'login.password': 'Password',
        'login.btn': 'Sign In',
        'login.no-acc': 'Don\'t have an account?',
        'login.create': 'Create one',

        'register.title': 'Create Account',
        'register.subtitle': 'Join the sneaker community',
        'register.name': 'Full Name',
        'register.email': 'Email Address',
        'register.password': 'Password',
        'register.confirm': 'Confirm Password',
        'register.btn': 'Create Account',
        'register.have-acc': 'Already have an account?',
        'register.signin': 'Sign in',

        // Footer
        'footer.desc': 'The ultimate destination for sneaker enthusiasts. Premium kicks, unbeatable style.',
        'footer.links': 'Quick Links',
        'footer.cats': 'Categories',
        'footer.newsletter': 'Newsletter',
        'footer.news.desc': 'Get the latest drops & exclusive offers.',
        'footer.copy': 'All rights reserved.',
    },

    fr: {
        'topbar.shipping': 'Livraison gratuite pour toute commande supérieure à 300 $',
        'topbar.welcome': 'Bienvenue',
        'topbar.logout': 'Déconnexion',
        'topbar.login': 'Connexion',
        'topbar.register': "S'inscrire",

        'nav.home': 'Accueil',
        'nav.shop': 'Boutique',
        'nav.cart': 'Panier',
        'nav.login': 'Connexion',
        'nav.logout': 'Déconnexion',

        'hero.badge': 'Nouveautés 2025',
        'hero.title1': 'Entrez dans',
        'hero.title2': 'Votre',
        'hero.title3': 'Jeu',
        'hero.subtitle': 'Sneakers premium pour chaque style de vie. De la piste à la rue, trouvez votre paire parfaite.',
        'hero.cta.shop': 'Acheter',
        'hero.cta.view': 'Voir la collection',
        'hero.stat1': 'Styles',
        'hero.stat2': 'Clients',
        'hero.stat3': 'Évaluation',

        'feat.shipping.title': 'Livraison gratuite',
        'feat.shipping.desc': 'Pour toute commande > 300 $',
        'feat.returns.title': 'Retours faciles',
        'feat.returns.desc': 'Politique de retour 10 jours',
        'feat.secure.title': 'Paiement sécurisé',
        'feat.secure.desc': 'Paiement 100 % sécurisé',
        'feat.support.title': 'Support 24/7',
        'feat.support.desc': 'Toujours là pour vous aider',

        'cat.label': 'Parcourir par',
        'cat.title': 'Catégories',
        'cat.running': 'Course',
        'cat.lifestyle': 'Lifestyle',
        'cat.basketball': 'Basketball',
        'cat.retro': 'Rétro',
        'cat.perf-gear': 'Équipement performance',
        'cat.everyday': 'Style quotidien',
        'cat.court': 'Pour le terrain',
        'cat.classic': 'Styles classiques',

        'feat-prod.label': 'Sélection',
        'feat-prod.title': 'Produits en vedette',
        'feat-prod.subtitle': 'Découvrez nos sneakers les plus populaires et les plus récentes.',
        'feat-prod.btn': 'Voir tous les produits',

        'promo.title': 'Soldes — Jusqu\'à 40 % de réduction',
        'promo.sub': 'Offre limitée sur une sélection de styles. Ne manquez pas ça.',
        'promo.btn': 'Voir les soldes',

        'latest.label': 'Vient d\'arriver',
        'latest.title': 'Dernières arrivées',

        'btn.add': 'Ajouter au panier',
        'btn.view': 'Voir',
        'btn.checkout': 'Passer à la caisse',
        'btn.place': 'Passer la commande',
        'btn.shop.now': 'Acheter maintenant',
        'btn.continue': 'Continuer les achats',
        'btn.update': 'Mettre à jour le panier',
        'btn.subscribe': "S'abonner",

        'shop.title': 'Notre boutique',
        'shop.search': 'Rechercher des sneakers...',
        'shop.search.btn': 'Rechercher',
        'shop.all-cats': 'Toutes les catégories',
        'shop.sort': 'Trier par',
        'shop.newest': 'Les plus récents',
        'shop.price-lo': 'Prix : du moins cher',
        'shop.price-hi': 'Prix : du plus cher',
        'shop.name-az': 'Nom : A à Z',
        'shop.max-price': 'Prix maximum',
        'shop.apply': 'Appliquer le filtre',
        'shop.clear': '✕ Effacer les filtres',
        'shop.found': 'produits trouvés',
        'shop.no-result': 'Aucun produit trouvé',
        'shop.no-desc': 'Essayez d\'ajuster vos filtres.',
        'shop.browse': 'Voir tout',
        'shop.in': 'dans',
        'shop.for': 'pour',

        'cart.title': 'Votre panier',
        'cart.product': 'Produit',
        'cart.price': 'Prix',
        'cart.qty': 'Quantité',
        'cart.total': 'Total',
        'cart.empty.title': 'Votre panier est vide',
        'cart.empty.desc': 'Vous n\'avez rien ajouté. Commencez à magasiner !',
        'cart.summary': 'Résumé de la commande',
        'cart.subtotal': 'Sous-total',
        'cart.shipping': 'Livraison',
        'cart.free': 'Gratuit',
        'cart.order-total': 'Total',
        'cart.free-ship-hint': 'de plus pour la livraison gratuite !',
        'cart.secure': 'Paiement sécurisé',

        'checkout.title': 'Paiement',
        'checkout.ship': 'Coordonnées de livraison',
        'checkout.name': 'Nom complet',
        'checkout.email': 'Adresse e-mail',
        'checkout.address': 'Adresse de livraison',
        'checkout.payment': 'Informations de paiement',
        'checkout.card': 'Numéro de carte',
        'checkout.expiry': 'Date d\'expiration',
        'checkout.cvv': 'CVV',
        'checkout.demo': '🔒 Mode démo — aucun vrai paiement traité.',
        'checkout.review': 'Vérification de la commande',
        'checkout.qty': 'Qté',
        'checkout.success.title': 'Commande passée !',
        'checkout.success.desc': 'Merci ! Votre commande a été confirmée.',
        'checkout.success.btn': 'Continuer les achats',

        'login.title': 'Bon retour',
        'login.subtitle': 'Connectez-vous à votre compte',
        'login.email': 'Adresse e-mail',
        'login.password': 'Mot de passe',
        'login.btn': 'Se connecter',
        'login.no-acc': 'Pas encore de compte ?',
        'login.create': 'En créer un',

        'register.title': 'Créer un compte',
        'register.subtitle': 'Rejoignez la communauté sneaker',
        'register.name': 'Nom complet',
        'register.email': 'Adresse e-mail',
        'register.password': 'Mot de passe',
        'register.confirm': 'Confirmer le mot de passe',
        'register.btn': 'Créer un compte',
        'register.have-acc': 'Déjà un compte ?',
        'register.signin': 'Se connecter',

        'footer.desc': 'La destination ultime pour les passionnés de sneakers.',
        'footer.links': 'Liens rapides',
        'footer.cats': 'Catégories',
        'footer.newsletter': 'Newsletter',
        'footer.news.desc': 'Recevez les dernières sorties et offres exclusives.',
        'footer.copy': 'Tous droits réservés.',
    },

    es: {
        'topbar.shipping': 'Envío gratis en pedidos superiores a DH 300',
        'topbar.welcome': 'Bienvenido',
        'topbar.logout': 'Cerrar sesión',
        'topbar.login': 'Iniciar sesión',
        'topbar.register': 'Registrarse',

        'nav.home': 'Inicio',
        'nav.shop': 'Tienda',
        'nav.cart': 'Carrito',
        'nav.login': 'Iniciar sesión',
        'nav.logout': 'Cerrar sesión',

        'hero.badge': 'Novedades 2025',
        'hero.title1': 'Entra en',
        'hero.title2': 'Tu',
        'hero.title3': 'Juego',
        'hero.subtitle': 'Zapatillas premium para cada estilo de vida. Desde la pista hasta la calle, encuentra tu par perfecto.',
        'hero.cta.shop': 'Comprar ahora',
        'hero.cta.view': 'Ver colección',
        'hero.stat1': 'Estilos',
        'hero.stat2': 'Clientes',
        'hero.stat3': 'Valoración',

        'feat.shipping.title': 'Envío gratis',
        'feat.shipping.desc': 'En pedidos superiores a DH 300',
        'feat.returns.title': 'Devoluciones fáciles',
        'feat.returns.desc': 'Política de devolución de 10 días',
        'feat.secure.title': 'Pago seguro',
        'feat.secure.desc': 'Pago 100 % seguro',
        'feat.support.title': 'Soporte 24/7',
        'feat.support.desc': 'Siempre aquí para ayudarte',

        'cat.label': 'Explorar por',
        'cat.title': 'Categorías',
        'cat.running': 'Carrera',
        'cat.lifestyle': 'Lifestyle',
        'cat.basketball': 'Baloncesto',
        'cat.retro': 'Retro',
        'cat.perf-gear': 'Equipamiento de rendimiento',
        'cat.everyday': 'Estilo cotidiano',
        'cat.court': 'Listo para la cancha',
        'cat.classic': 'Estilos clásicos',

        'feat-prod.label': 'Selección',
        'feat-prod.title': 'Productos destacados',
        'feat-prod.subtitle': 'Descubre nuestras zapatillas más populares y recientes.',
        'feat-prod.btn': 'Ver todos los productos',

        'promo.title': 'Rebajas de temporada — Hasta 40 % de descuento',
        'promo.sub': 'Oferta por tiempo limitado en estilos seleccionados. ¡No te lo pierdas!',
        'promo.btn': 'Ver las rebajas',

        'latest.label': 'Recién llegados',
        'latest.title': 'Últimas novedades',

        'btn.add': 'Añadir al carrito',
        'btn.view': 'Ver',
        'btn.checkout': 'Proceder al pago',
        'btn.place': 'Realizar pedido',
        'btn.shop.now': 'Comprar ahora',
        'btn.continue': 'Seguir comprando',
        'btn.update': 'Actualizar carrito',
        'btn.subscribe': 'Suscribirse',

        'shop.title': 'Nuestra tienda',
        'shop.search': 'Buscar zapatillas...',
        'shop.search.btn': 'Buscar',
        'shop.all-cats': 'Todas las categorías',
        'shop.sort': 'Ordenar por',
        'shop.newest': 'Más recientes',
        'shop.price-lo': 'Precio: de menor a mayor',
        'shop.price-hi': 'Precio: de mayor a menor',
        'shop.name-az': 'Nombre: A a Z',
        'shop.max-price': 'Precio máximo',
        'shop.apply': 'Aplicar filtro',
        'shop.clear': '✕ Borrar filtros',
        'shop.found': 'productos encontrados',
        'shop.no-result': 'No se encontraron productos',
        'shop.no-desc': 'Intenta ajustar tus filtros.',
        'shop.browse': 'Ver todo',
        'shop.in': 'en',
        'shop.for': 'para',

        'cart.title': 'Tu carrito',
        'cart.product': 'Producto',
        'cart.price': 'Precio',
        'cart.qty': 'Cantidad',
        'cart.total': 'Total',
        'cart.empty.title': 'Tu carrito está vacío',
        'cart.empty.desc': '¡Aún no has añadido nada! Empieza a comprar.',
        'cart.summary': 'Resumen del pedido',
        'cart.subtotal': 'Subtotal',
        'cart.shipping': 'Envío',
        'cart.free': 'Gratis',
        'cart.order-total': 'Total',
        'cart.free-ship-hint': 'más para envío gratis!',
        'cart.secure': 'Pago seguro',

        'checkout.title': 'Pago',
        'checkout.ship': 'Detalles de envío',
        'checkout.name': 'Nombre completo',
        'checkout.email': 'Correo electrónico',
        'checkout.address': 'Dirección de envío',
        'checkout.payment': 'Información de pago',
        'checkout.card': 'Número de tarjeta',
        'checkout.expiry': 'Fecha de vencimiento',
        'checkout.cvv': 'CVV',
        'checkout.demo': '🔒 Modo demo — no se procesa ningún pago real.',
        'checkout.review': 'Revisión del pedido',
        'checkout.qty': 'Cant.',
        'checkout.success.title': '¡Pedido realizado!',
        'checkout.success.desc': 'Gracias. Tu pedido ha sido confirmado.',
        'checkout.success.btn': 'Seguir comprando',

        'login.title': 'Bienvenido de nuevo',
        'login.subtitle': 'Inicia sesión en tu cuenta',
        'login.email': 'Correo electrónico',
        'login.password': 'Contraseña',
        'login.btn': 'Iniciar sesión',
        'login.no-acc': '¿No tienes cuenta?',
        'login.create': 'Crear una',

        'register.title': 'Crear cuenta',
        'register.subtitle': 'Únete a la comunidad sneaker',
        'register.name': 'Nombre completo',
        'register.email': 'Correo electrónico',
        'register.password': 'Contraseña',
        'register.confirm': 'Confirmar contraseña',
        'register.btn': 'Crear cuenta',
        'register.have-acc': '¿Ya tienes cuenta?',
        'register.signin': 'Iniciar sesión',

        'footer.desc': 'El destino definitivo para los entusiastas de las zapatillas.',
        'footer.links': 'Enlaces rápidos',
        'footer.cats': 'Categorías',
        'footer.newsletter': 'Boletín',
        'footer.news.desc': 'Recibe los últimos lanzamientos y ofertas exclusivas.',
        'footer.copy': 'Todos los derechos reservados.',
    }
};

// Language meta info
const LANGS = {
    en: { flag: '🇺🇸', label: 'English' },
    fr: { flag: '🇫🇷', label: 'Français' },
    es: { flag: '🇪🇸', label: 'Español' }
};

// ============================================================
// 3. CORE UTILITIES
// ============================================================

function getSavedLang() {
    return localStorage.getItem('ss_lang') || 'en';
}

function t(key, lang) {
    lang = lang || getSavedLang();
    const map = TRANSLATIONS[lang] || TRANSLATIONS['en'];
    return map[key] || TRANSLATIONS['en'][key] || key;
}

// ============================================================
// 4. APPLY TRANSLATIONS
// Looks for data-i18n="key" on any element and sets textContent.
// Also handles data-i18n-placeholder and data-i18n-aria-label.
// ============================================================

function applyTranslations(lang) {
    // Text content
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        const val = t(key, lang);
        if (val) el.textContent = val;
    });

    // Placeholder attribute
    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        const val = t(key, lang);
        if (val) el.placeholder = val;
    });

    // aria-label attribute
    document.querySelectorAll('[data-i18n-aria]').forEach(el => {
        const key = el.getAttribute('data-i18n-aria');
        const val = t(key, lang);
        if (val) el.setAttribute('aria-label', val);
    });

    // HTML lang attribute
    document.documentElement.lang = lang;

    // Save
    localStorage.setItem('ss_lang', lang);
}

// ============================================================
// 5. DARK MODE TOGGLE
// ============================================================

function initThemeToggle() {
    const btn = document.getElementById('themeToggleBtn');
    if (!btn) return;

    btn.addEventListener('click', function () {
        const isDark = document.documentElement.classList.toggle('dark-mode');
        localStorage.setItem('ss_theme', isDark ? 'dark' : 'light');

        // Brief rotate animation on click
        btn.style.transform = 'rotate(360deg)';
        setTimeout(() => { btn.style.transform = ''; }, 400);
    });
}

// ============================================================
// 6. LANGUAGE SWITCHER UI
// ============================================================

function initLangSwitcher() {
    const switcher = document.getElementById('langSwitcher');
    const toggleBtn = document.getElementById('langToggleBtn');
    const dropdown = document.getElementById('langDropdown');
    const currentFlag = document.getElementById('langCurrentFlag');
    const currentLabel = document.getElementById('langCurrentLabel');

    if (!switcher || !toggleBtn || !dropdown) return;

    const currentLang = getSavedLang();

    // Set initial display
    function refreshDisplay(lang) {
        const info = LANGS[lang] || LANGS['en'];
        if (currentFlag) currentFlag.textContent = info.flag;
        if (currentLabel) currentLabel.textContent = lang.toUpperCase(); // compact: EN/FR/ES

        // Mark active option
        dropdown.querySelectorAll('.lang-option').forEach(opt => {
            const isActive = opt.dataset.lang === lang;
            opt.classList.toggle('active', isActive);
        });
    }

    refreshDisplay(currentLang);

    // Open / close dropdown
    toggleBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        switcher.classList.toggle('open');
    });

    // Close on outside click
    document.addEventListener('click', function () {
        switcher.classList.remove('open');
    });

    dropdown.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    // Language option click
    dropdown.querySelectorAll('.lang-option').forEach(opt => {
        opt.addEventListener('click', function () {
            const lang = this.dataset.lang;
            applyTranslations(lang);
            refreshDisplay(lang);
            switcher.classList.remove('open');
        });
    });
}

// ============================================================
// 7. BOOT — runs after DOM is ready
// ============================================================

document.addEventListener('DOMContentLoaded', function () {
    const lang = getSavedLang();

    // Apply translations
    applyTranslations(lang);

    // Init controls
    initThemeToggle();
    initLangSwitcher();
});
