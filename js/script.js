// =====================================================
// AWAKEN NATION - SHARED SCRIPT
// =====================================================

document.addEventListener('DOMContentLoaded', function () {

    // ---------- Mobile Menu ----------
    const mobileMenu = document.createElement('div');
    mobileMenu.className = 'mobile-menu';
    mobileMenu.id = 'mobileMenu';
    mobileMenu.innerHTML = `
        <span class="close-menu">&times;</span>
        <div class="logo" style="margin-bottom:20px;">
            <img src="m1.jpg" alt="Awaken Nation Logo" style="width:55px;height:55px;border-radius:50%;border:3px solid #FFD700;">
            <div class="logo-text">
                <span class="church-name" style="color:white;font-size:18px;">Awaken Nation</span><br>
                <span class="church-sub" style="color:#FFD700;font-size:9px;letter-spacing:3px;">Rising in Power</span>
            </div>
        </div>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="pastor.html">Our Man of God</a></li>
            <li><a href="ministries.html">Ministries</a></li>
            <li><a href="media.html">Media</a></li>
            <li><a href="live.html">Live Church</a></li>
            <li><a href="events.html">Events</a></li>
            <li><a href="announcements.html">Announcements</a></li>
            <li><a href="kids.html">Kids</a></li>
            <li><a href="youth.html">Youth</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="store.html">Store</a></li>
            <li><a href="giving.html">Give</a></li>
            <li><a href="prayer.html">Prayer</a></li>
            <li><a href="testimonies.html">Testimonies</a></li>
            <li><a href="resources.html">Resources</a></li>
            <li><a href="visit.html">Plan Your Visit</a></li>
            <li><a href="portal.html">Member Portal</a></li>
            <li><a href="contact.html">Contact</a></li>
        </ul>
    `;
    document.body.appendChild(mobileMenu);

    const menuBtn = document.querySelector('.menu-btn');
    const closeBtn = mobileMenu.querySelector('.close-menu');

    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            mobileMenu.classList.add('open');
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            mobileMenu.classList.remove('open');
        });
    }

    // Close on link click
    mobileMenu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            mobileMenu.classList.remove('open');
        });
    });

    // ---------- Live Countdown ----------
    const cd = document.querySelector('.countdown');
    if (cd) {
        // Next Sunday 08:00 AM
        const target = new Date();
        target.setDate(target.getDate() + ((7 - target.getDay()) % 7 || 7));
        target.setHours(8, 0, 0, 0);

        function updateCountdown() {
            const now = new Date().getTime();
            const diff = target.getTime() - now;

            if (diff < 0) {
                target.setDate(target.getDate() + 7);
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const secs = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('cd-days').textContent = days;
            document.getElementById('cd-hours').textContent = hours;
            document.getElementById('cd-mins').textContent = mins;
            document.getElementById('cd-secs').textContent = secs;
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    // ---------- Live Chat ----------
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatMessages = document.getElementById('chatMessages');

    if (chatForm && chatInput && chatMessages) {
        chatForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const msg = chatInput.value.trim();
            if (msg) {
                const div = document.createElement('div');
                div.className = 'chat-msg';
                div.innerHTML = `<span>You:</span> ${msg}`;
                chatMessages.appendChild(div);
                chatInput.value = '';
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });
    }

    // ---------- Search functionality (media page) ----------
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const sermonCards = document.querySelectorAll('.sermon-card');

    function filterSermons() {
        const term = searchInput ? searchInput.value.toLowerCase() : '';
        sermonCards.forEach(function (card) {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(term) ? 'block' : 'none';
        });
    }

    if (searchInput && searchBtn) {
        searchBtn.addEventListener('click', filterSermons);
        searchInput.addEventListener('input', filterSermons);
    }

    // ---------- Cart functionality (store) ----------
    const addToCart = document.querySelectorAll('.add-to-cart');
    const cartCount = document.getElementById('cartCount');
    const orderDetails = document.getElementById('orderDetails');
    let cartItems = [];

    addToCart.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const itemName = btn.closest('.card-body').querySelector('h3').textContent;
            const price = btn.closest('.card-body').querySelector('.price').textContent;
            cartItems.push(itemName + ' (' + price + ')');
            if (cartCount) cartCount.textContent = cartItems.length;
            if (orderDetails) orderDetails.value = cartItems.join(', ');
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:30px;left:50%;transform:translateX(-50%);' +
                'background:#002366;color:white;padding:15px 25px;border-radius:10px;font-weight:600;' +
                'z-index:9999;box-shadow:0 8px 25px rgba(0,0,0,.3);';
            toast.textContent = itemName + ' added to cart!';
            document.body.appendChild(toast);
            setTimeout(function () { toast.remove(); }, 2500);
        });
    });

    // ---------- AJAX Helper ----------
    function submitForm(form, url, onSuccess) {
        const formData = new FormData(form);
        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (onSuccess) onSuccess(data);
            // Show toast-style notification
            const toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;bottom:30px;left:50%;transform:translateX(-50%);' +
                'background:' + (data.success ? '#002366' : '#b30000') + ';' +
                'color:white;padding:18px 30px;border-radius:12px;font-weight:600;z-index:9999;' +
                'box-shadow:0 8px 25px rgba(0,0,0,.3);max-width:90%;text-align:center;';
            toast.textContent = data.message;
            document.body.appendChild(toast);
            setTimeout(function () { toast.remove(); }, 4000);
            if (data.success) form.reset();
        })
        .catch(function () {
            alert('Network error. Please try again.');
        });
    }

    // ---------- Newsletter form ----------
    const newsForm = document.querySelector('.newsletter form');
    if (newsForm) {
        newsForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(newsForm, 'api/subscribe.php');
        });
    }

    // ---------- Contact Form (api/contact.php) ----------
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(contactForm, 'api/contact.php');
        });
    }

    // ---------- Event Registration Form (api/event-register.php) ----------
    const eventForm = document.getElementById('eventForm');
    if (eventForm) {
        eventForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(eventForm, 'api/event-register.php');
        });
    }

    // ---------- Giving Form (api/give.php) ----------
    const giveForm = document.getElementById('giveForm');
    if (giveForm) {
        giveForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(giveForm, 'api/give.php');
        });
    }

    // ---------- Prayer Form (api/prayer.php) ----------
    const prayerForm = document.getElementById('prayerForm');
    if (prayerForm) {
        prayerForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(prayerForm, 'api/prayer.php');
        });
    }

    // ---------- Store Order Form (api/order.php) ----------
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(orderForm, 'api/order.php');
        });
    }

    // ---------- Testimony Form (api/testimony.php) ----------
    const testForm = document.getElementById('testimonyForm');
    if (testForm) {
        testForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(testForm, 'api/testimony.php');
        });
    }

    // ---------- Portal Login Form (api/login.php) ----------
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm(loginForm, 'api/login.php', function (data) {
                if (data.success) {
                    // Redirect or update UI
                    document.getElementById('loginSection').style.display = 'none';
                    document.getElementById('dashboardSection').style.display = 'block';
                    if (document.getElementById('memberName')) {
                        document.getElementById('memberName').textContent = data.name || 'Member';
                    }
                }
            });
        });
    }

});
