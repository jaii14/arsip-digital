// Generate dan simpan tab_id jika belum ada
if (!sessionStorage.getItem('tab_id')) {
    const uniqueTabId = Date.now().toString() + Math.random().toString(36).substring(2);
    sessionStorage.setItem('tab_id', uniqueTabId);
}
const tabId = sessionStorage.getItem('tab_id');

// Tambahkan tab_id ke semua link dan form
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a[href^="/"]').forEach(link => {
        const url = new URL(link.href, window.location.origin);
        url.searchParams.set('tab_id', tabId);
        link.href = url.toString();
    });

    document.querySelectorAll('form').forEach(form => {
        if (!form.querySelector('input[name="tab_id"]')) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'tab_id';
            input.value = tabId;
            form.appendChild(input);
        }
    });
});

// Tambahkan tab_id ke permintaan fetch pada loadPage
function loadPage(page) {
    const loader = document.getElementById('loader');
    const content = document.getElementById('content');

    loader.style.display = 'flex';

    fetch(`/page/${page}?tab_id=${tabId}`)
        .then(res => res.text())
        .then(html => {
            content.innerHTML = html;
            loader.style.display = 'none';
            window.scrollTo(0, 0);
        })
        .catch(err => {
            content.innerHTML = '<p>Gagal memuat halaman.</p>';
            loader.style.display = 'none';
        });
}

// Animasi saat scroll (reveal)
document.addEventListener("DOMContentLoaded", () => {
    const revealElements = document.querySelectorAll('.scroll-reveal');

    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        revealElements.forEach((el) => {
            const elementTop = el.getBoundingClientRect().top;
            if (elementTop < windowHeight - 50) {
                el.classList.add('visible');
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // jalankan saat pertama kali load
});
       // Toggle dropdown function
        function toggleDropdown() {
            document.getElementById("profileDropdown").classList.toggle("show");
        }

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.profile-btn') && !event.target.matches('.profile-btn span')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

function openAddModal() {
    console.log("openAddModal dipanggil");

    const modalEl = document.getElementById('suratModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}


function openImportModal() {
    console.log("openImportModal dipanggil");
    // Tambahkan logika untuk membuka modal import
}

function refreshTable() {
    console.log("refreshTable dipanggil");
    // Tambahkan logika untuk refresh data tabel
}

function clearSearch() {
    console.log("clearSearch dipanggil");
    // Tambahkan logika untuk reset pencarian
}

function deleteSurat(id) {
    console.log("deleteSurat dipanggil untuk ID:", id);
    // Tambahkan logika untuk hapus surat berdasarkan id
}

function editSurat(id) {
    console.log("editSurat dipanggil untuk ID:", id);
    // Tambahkan logika untuk edit surat berdasarkan id
}
