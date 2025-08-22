// Auto Logout Script - Hanya untuk user yang sudah login
function initAutoLogout() {
    // Generate unique tab ID
    let tabId = 'tab_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now();
    let isRefreshing = false;
    let isNavigating = false;
    
    function performAutoLogout() {
        // Prepare CSRF data for logout
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const data = new FormData();
        data.append('_token', csrfToken);
        data.append('auto_logout', 'true');
        
        // Gunakan sendBeacon untuk reliability
        if (navigator.sendBeacon) {
            const success = navigator.sendBeacon('/logout', data);
            console.log('SendBeacon result:', success);
        } else {
            // Fallback untuk browser lama
            fetch('/logout', {
                method: 'POST',
                body: data,
                keepalive: true
            }).catch(err => {
                console.log('Auto logout gagal:', err);
            });
        }
    }

    // Deteksi jenis navigasi
    function getNavigationType() {
        if (performance.getEntriesByType) {
            const navigation = performance.getEntriesByType('navigation')[0];
            if (navigation) {
                return navigation.type; // 'reload', 'navigate', 'back_forward'
            }
        }
        return 'navigate';
    }

    // Event listener untuk beforeunload
    window.addEventListener('beforeunload', function(event) {
        const navType = getNavigationType();
        
        // Skip logout jika refresh
        if (navType === 'reload' || isRefreshing) {
            console.log('Refresh terdeteksi - tidak logout');
            return;
        }
        
        // Skip logout jika navigasi internal
        if (isNavigating) {
            console.log('Navigasi internal - tidak logout');
            return;
        }
        
        // Jika sampai sini, berarti tab/browser ditutup
        console.log('Tab/browser ditutup - melakukan auto logout');
        performAutoLogout();
    });

    // Event listener untuk pagehide (lebih reliable)
    window.addEventListener('pagehide', function(event) {
        // Skip jika page masuk ke back/forward cache
        if (event.persisted) {
            console.log('Page masuk cache - tidak logout');
            return;
        }
        
        // Skip jika refresh atau navigasi
        if (isRefreshing || isNavigating) {
            return;
        }
        
        console.log('Page hide terdeteksi - melakukan auto logout');
        performAutoLogout();
    });

    // Deteksi refresh saat page load
    window.addEventListener('load', function() {
        if (getNavigationType() === 'reload') {
            isRefreshing = true;
            console.log('Page dimuat via refresh');
        }
        
        // Reset flag setelah delay
        setTimeout(() => {
            isRefreshing = false;
        }, 2000);
    });

    // Track klik pada link internal
    document.addEventListener('click', function(event) {
        const link = event.target.closest('a[href]');
        if (!link) return;
        
        const href = link.getAttribute('href');
        
        // Skip anchor dan javascript links
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
            return;
        }
        
        // Skip link eksternal
        if (href.startsWith('http') && !href.includes(window.location.hostname)) {
            return;
        }
        
        // Jika link internal, set flag navigating
        if (href.startsWith('/') || href.includes(window.location.hostname)) {
            console.log('Navigasi internal diklik:', href);
            isNavigating = true;
            
            // Reset flag setelah delay (jika navigasi gagal)
            setTimeout(() => {
                isNavigating = false;
            }, 3000);
        }
    });

    // Track form submission
    document.addEventListener('submit', function(event) {
        const form = event.target;
        console.log('Form disubmit:', form.action);
        isNavigating = true;
        
        // Reset flag setelah delay
        setTimeout(() => {
            isNavigating = false;
        }, 3000);
    });

    // Track tombol logout manual
    document.addEventListener('DOMContentLoaded', function() {
        const logoutButtons = document.querySelectorAll('.logout-btn, .btn-logout, [data-action="logout"]');
        logoutButtons.forEach(button => {
            button.addEventListener('click', function() {
                console.log('Manual logout diklik');
                isNavigating = true; // Prevent auto logout
            });
        });
        
        // Track button dengan onclick loadPage
        const navButtons = document.querySelectorAll('.nav-btn[onclick]');
        navButtons.forEach(button => {
            button.addEventListener('click', function() {
                console.log('Navigation button diklik');
                isNavigating = true;
            });
        });
    });

    // Heartbeat untuk menjaga session (opsional)
    setInterval(function() {
        if (document.visibilityState === 'visible' && !isRefreshing) {
            fetch('/check-auth', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }).then(response => {
                if (!response.ok) {
                    console.log('Session tidak valid - redirect ke login');
                    window.location.href = '/login';
                }
            }).catch(err => {
                console.log('Heartbeat check gagal:', err);
            });
        }
    }, 60000); // Check setiap 1 menit
}

// Toggle dropdown function
function toggleDropdown() {
    document.getElementById("profileDropdown").classList.toggle("show");
}

// Close dropdown when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('.profile-btn') && 
        !event.target.matches('.profile-btn *') && 
        !event.target.matches('.profile-image') && 
        !event.target.matches('.dropdown-arrow')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}

// Dark mode toggle function
function toggleDarkMode() {
    const body = document.body;
    const html = document.documentElement;
    const themeIcon = document.getElementById('themeIcon');
    const themeText = document.getElementById('themeText');
    
    body.classList.toggle('dark-mode');
    html.classList.toggle('dark-mode');
    
    // Force update all elements
    const header = document.querySelector('header');
    const topBar = document.querySelector('.top-bar');
    
    if (body.classList.contains('dark-mode')) {
        themeIcon.textContent = '☀️';
        themeText.textContent = 'Terang';
        localStorage.setItem('darkMode', 'enabled');
        
        // Force header styling
        if (header) {
            header.style.backgroundColor = '#2c3e50';
            header.style.background = '#2c3e50';
        }
        if (topBar) {
            topBar.style.backgroundColor = '#2c3e50';
            topBar.style.background = '#2c3e50';
        }
        
        // Force body styling
        body.style.backgroundColor = '#1a1a1a';
        body.style.background = '#1a1a1a';
        
    } else {
        themeIcon.textContent = '🌙';
        themeText.textContent = 'Malam';
        localStorage.setItem('darkMode', 'disabled');
        
        // Reset to light mode
        if (header) {
            header.style.backgroundColor = '';
            header.style.background = '';
        }
        if (topBar) {
            topBar.style.backgroundColor = '';
            topBar.style.background = '';
        }
        
        // Reset body styling
        body.style.backgroundColor = '';
        body.style.background = '';
    }
}

// Load saved theme preference
function loadThemePreference() {
    const savedTheme = localStorage.getItem('darkMode');
    const body = document.body;
    const html = document.documentElement;
    const themeIcon = document.getElementById('themeIcon');
    const themeText = document.getElementById('themeText');
    
    if (savedTheme === 'enabled') {
        body.classList.add('dark-mode');
        html.classList.add('dark-mode');
        themeIcon.textContent = '☀️';
        themeText.textContent = 'Terang';
        
        // Force apply dark styles immediately
        const header = document.querySelector('header');
        const topBar = document.querySelector('.top-bar');
        
        if (header) {
            header.style.backgroundColor = '#2c3e50';
            header.style.background = '#2c3e50';
        }
        if (topBar) {
            topBar.style.backgroundColor = '#2c3e50';
            topBar.style.background = '#2c3e50';
        }
        
        body.style.backgroundColor = '#1a1a1a';
        body.style.background = '#1a1a1a';
        
    } else {
        themeIcon.textContent = '🌙';
        themeText.textContent = 'Malam';
    }
}

// Page loading function
function loadPage(page) {
    // Show loader
    const loader = document.getElementById('loader');
    loader.classList.add('show');
    document.getElementById('content').style.opacity = '0';
    
    // Simulate loading time and redirect
    setTimeout(function() {
        let url = '';
        
        // Define routes for different pages
        switch(page) {
            case 'panduan':
                // URL akan diisi sesuai dengan route Laravel yang sebenarnya
                url = window.location.origin + '/panduan';
                break;
            case 'faq':
                // URL akan diisi sesuai dengan route Laravel yang sebenarnya
                url = window.location.origin + '/faq';
                break;
            default:
                // URL akan diisi sesuai dengan route Laravel yang sebenarnya
                url = window.location.origin + '/home';
        }
        
        window.location.href = url;
    }, 800); // 800ms loading time
}

// Initialize theme and auto logout when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    loadThemePreference();
    
    // Initialize auto logout hanya jika ada meta csrf token (indikator user login)
    if (document.querySelector('meta[name="csrf-token"]')) {
        initAutoLogout();
    }
});