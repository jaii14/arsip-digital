let suratData = [
    {
        id: 1,
        no_arsip: 'ARS/001/2024',
        no_surat: 'SM/001/2024',
        tanggal_surat: '2024-01-15',
        perihal: 'Undangan Rapat Koordinasi Keuangan',
        dari: 'Dinas Pendidikan',
        tujuan: 'Direktur Keuangan & SDM',
        klasifikasi: 'Internal',
        pic: 'Rangga',
        dokumen: 'document1.pdf'
    },
    {
        id: 2,
        no_arsip: 'ARS/002/2024',
        no_surat: 'SM/002/2024',
        tanggal_surat: '2024-01-16',
        perihal: 'Laporan Keuangan Triwulan I',
        dari: 'BPKP',
        tujuan: 'Direktur Keuangan & SDM',
        klasifikasi: 'Eksternal',
        pic: 'Rangga',
        dokumen: null
    },
    {
        id: 3,
        no_arsip: 'ARS/003/2024',
        no_surat: 'SM/003/2024',
        tanggal_surat: '2024-01-17',
        perihal: 'Surat Rahasia Audit Internal',
        dari: 'Auditor Internal',
        tujuan: 'Direktur Keuangan & SDM',
        klasifikasi: 'Rahasia',
        pic: 'Rangga',
        dokumen: 'document3.pdf'
    }
];

let currentEditId = null;

window.openAddModal = function () {
    currentEditId = null;
    document.getElementById('suratModalLabel').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Tambah Surat Masuk';
    document.getElementById('suratForm').reset();
    document.getElementById('suratId').value = '';

    const modalElement = document.getElementById('suratModal');
    if (typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(modalElement).show();
    } else {
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        backdrop.id = 'modal-backdrop';
        document.body.appendChild(backdrop);
    }
};

window.openImportModal = function () {
    const modalElement = document.getElementById('importModal');
    if (typeof bootstrap !== 'undefined') {
        new bootstrap.Modal(modalElement).show();
    } else {
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
        if (!document.getElementById('modal-backdrop')) {
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            backdrop.id = 'modal-backdrop';
            document.body.appendChild(backdrop);
        }
    }
};

window.closeModal = function (modalId) {
    const modalElement = document.getElementById(modalId);
    if (typeof bootstrap !== 'undefined') {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) modal.hide();
    } else {
        modalElement.style.display = 'none';
        modalElement.classList.remove('show');
        document.body.classList.remove('modal-open');
        const backdrop = document.getElementById('modal-backdrop');
        if (backdrop) backdrop.remove();
    }
};

window.editSurat = function (id) {
    const surat = suratData.find(s => s.id === id);
    if (surat) {
        currentEditId = id;
        document.getElementById('suratModalLabel').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Surat Masuk';
        document.getElementById('suratId').value = surat.id;
        document.getElementById('no_arsip').value = surat.no_arsip || '';
        document.getElementById('no_surat').value = surat.no_surat;
        document.getElementById('tanggal_surat').value = surat.tanggal_surat;
        document.getElementById('perihal').value = surat.perihal;
        document.getElementById('dari').value = surat.dari;
        document.getElementById('tujuan').value = surat.tujuan;
        document.getElementById('klasifikasi').value = surat.klasifikasi;
        document.getElementById('pic').value = surat.pic;

        const modalElement = document.getElementById('suratModal');
        if (typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(modalElement).show();
        } else {
            modalElement.style.display = 'block';
            modalElement.classList.add('show');
            document.body.classList.add('modal-open');
            if (!document.getElementById('modal-backdrop')) {
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.id = 'modal-backdrop';
                document.body.appendChild(backdrop);
            }
        }
    }
};

window.deleteSurat = function (id) {
    if (confirm('Apakah Anda yakin ingin menghapus surat ini?')) {
        suratData = suratData.filter(s => s.id !== id);
        renderTable();
        updateStats();
        showNotification('Surat berhasil dihapus!', 'success');
        setupEventListeners();
    }
};

window.clearSearch = function () {
    document.getElementById('searchInput').value = '';
    renderTable();
    setupEventListeners();
};

window.refreshTable = function () {
    renderTable();
    updateStats();
    showNotification('Data berhasil di-refresh!', 'info');
    setupEventListeners();
};

window.updateKlasifikasi = function (id, newKlasifikasi) {
    const surat = suratData.find(s => s.id === id);
    if (surat) {
        surat.klasifikasi = newKlasifikasi;
        updateStats();
        showNotification(`Klasifikasi surat berhasil diubah menjadi ${newKlasifikasi}!`, 'success');
    }
};

window.viewDocument = function (filename) {
    showNotification(`Membuka dokumen: ${filename}`, 'info');
};

window.downloadTemplate = function () {
    const csvContent = "data:text/csv;charset=utf-8," +
        "no_arsip,no_surat,tanggal_surat,perihal,dari,tujuan,klasifikasi,pic\n" +
        "ARS/001/2024,SM/001/2024,2024-01-15,Contoh Perihal Surat,Contoh Pengirim,Direktur Keuangan & SDM,Internal,Rangga\n";

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "template_surat_masuk.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    showNotification('Template berhasil didownload!', 'success');
};

function renderTable(data = suratData) {
    const tbody = document.getElementById('suratTableBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    data.forEach((surat, index) => {
        const row = document.createElement('tr');
        const formatDate = new Date(surat.tanggal_surat).toLocaleDateString('id-ID');
        row.innerHTML = `
            <td class="text-center"><span class="row-number">${index + 1}</span></td>
            <td><strong>${surat.no_surat}</strong></td>
            <td><span class="date-badge">${formatDate}</span></td>
            <td>${surat.perihal}</td>
            <td>${surat.dari}</td>
            <td>
                <select class="form-select form-select-sm klasifikasi-select klasifikasi-${surat.klasifikasi.toLowerCase()}" 
                        onchange="updateKlasifikasi(${surat.id}, this.value)">
                    <option value="Internal" ${surat.klasifikasi === 'Internal' ? 'selected' : ''}>Internal</option>
                    <option value="Eksternal" ${surat.klasifikasi === 'Eksternal' ? 'selected' : ''}>Eksternal</option>
                    <option value="Rahasia" ${surat.klasifikasi === 'Rahasia' ? 'selected' : ''}>Rahasia</option>
                </select>
            </td>
            <td class="text-center">
                ${surat.dokumen ?
                `<a href="#" class="btn btn-sm btn-outline-danger" onclick="viewDocument('${surat.dokumen}')"><i class="fas fa-file-pdf"></i></a>` :
                `<span class="text-muted"><i class="fas fa-file-slash"></i></span>`}
            </td>
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-warning" onclick="editSurat(${surat.id})" title="Edit"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-outline-danger" onclick="deleteSurat(${surat.id})" title="Hapus"><i class="fas fa-trash"></i></button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });

    document.getElementById('totalRows').textContent = `${data.length} Data`;
}

function updateStats() {
    const total = suratData.length;
    const currentMonth = new Date().getMonth();
    const currentYear = new Date().getFullYear();
    const today = new Date().toDateString();

    const bulanIni = suratData.filter(s => {
        const suratDate = new Date(s.tanggal_surat);
        return suratDate.getMonth() === currentMonth && suratDate.getFullYear() === currentYear;
    }).length;

    const hariIni = suratData.filter(s => {
        const suratDate = new Date(s.tanggal_surat);
        return suratDate.toDateString() === today;
    }).length;

    const rahasiaSurat = suratData.filter(s => s.klasifikasi === 'Rahasia').length;

    document.getElementById('totalSurat').textContent = total;
    document.getElementById('bulanIni').textContent = bulanIni;
    document.getElementById('hariIni').textContent = hariIni;
    document.getElementById('rahasiaSurat').textContent = rahasiaSurat;
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    setTimeout(() => {
        if (notification.parentNode) notification.parentNode.removeChild(notification);
    }, 5000);
}

document.getElementById('searchInput').addEventListener('input', function (e) {
    const searchTerm = e.target.value.toLowerCase();
    const filteredData = suratData.filter(surat =>
        surat.no_surat.toLowerCase().includes(searchTerm) ||
        surat.perihal.toLowerCase().includes(searchTerm) ||
        surat.dari.toLowerCase().includes(searchTerm)
    );
    renderTable(filteredData);
    setupEventListeners();
});

document.getElementById('suratForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const dokumenInput = formData.get('dokumen');
    const suratObj = {
        no_arsip: formData.get('no_arsip'),
        no_surat: formData.get('no_surat'),
        tanggal_surat: formData.get('tanggal_surat'),
        perihal: formData.get('perihal'),
        dari: formData.get('dari'),
        tujuan: formData.get('tujuan'),
        klasifikasi: formData.get('klasifikasi'),
        pic: formData.get('pic'),
        dokumen: dokumenInput && dokumenInput.name ? dokumenInput.name : null
    };

    if (currentEditId) {
        const index = suratData.findIndex(s => s.id === currentEditId);
        if (index !== -1) {
            suratData[index] = { ...suratData[index], ...suratObj };
            showNotification('Surat berhasil diperbarui!', 'success');
        }
    } else {
        const newId = Math.max(...suratData.map(s => s.id)) + 1;
        suratData.push({ id: newId, ...suratObj });
        showNotification('Surat berhasil ditambahkan!', 'success');
    }

    renderTable();
    updateStats();
    closeModal('suratModal');
    setupEventListeners();
});

document.getElementById('importForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const fileInput = document.getElementById('excel_file');
    if (fileInput.files.length > 0) {
        const importBtn = document.getElementById('importBtn');
        const originalText = importBtn.innerHTML;
        importBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Importing...';
        importBtn.disabled = true;

        setTimeout(() => {
            const importedCount = Math.floor(Math.random() * 10) + 1;
            for (let i = 0; i < importedCount; i++) {
                const newId = Math.max(...suratData.map(s => s.id)) + 1;
                suratData.push({
                    id: newId,
                    no_arsip: `IMP/00${newId}/2024`,
                    no_surat: `SM/00${newId}/2024`,
                    tanggal_surat: new Date().toISOString().split('T')[0],
                    perihal: `Surat Import ${newId}`,
                    dari: 'Import Excel',
                    tujuan: 'Direktur Keuangan & SDM',
                    klasifikasi: ['Internal', 'Eksternal', 'Rahasia'][Math.floor(Math.random() * 3)],
                    pic: 'Rangga',
                    dokumen: null
                });
            }

            renderTable();
            updateStats();
            importBtn.innerHTML = originalText;
            importBtn.disabled = false;
            closeModal('importModal');
            showNotification(`Berhasil mengimport ${importedCount} data surat!`, 'success');
            setupEventListeners();
        }, 2000);
    }
});

function setupEventListeners() {
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
        });

        btn.addEventListener('mouseleave', function () {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('tbody tr')) {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => row.classList.remove('table-active'));
            e.target.closest('tr').classList.add('table-active');
        }

        if (e.target.classList.contains('modal-backdrop')) {
            const openModals = document.querySelectorAll('.modal.show');
            openModals.forEach(modal => {
                closeModal(modal.id);
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const initApp = () => {
        renderTable();
        updateStats();
        setupEventListeners();
    };

    if (typeof bootstrap !== 'undefined') {
        initApp();
    } else {
        setTimeout(initApp, 500);
    }
});
