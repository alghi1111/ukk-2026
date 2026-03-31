// ===== REALTIME CLOCK =====
function updateClock() {
    var now = new Date();
    var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    var months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    
    var day   = days[now.getDay()];
    var date  = now.getDate();
    var month = months[now.getMonth()];
    var year  = now.getFullYear();
    var hour  = String(now.getHours()).padStart(2, '0');
    var min   = String(now.getMinutes()).padStart(2, '0');
    var sec   = String(now.getSeconds()).padStart(2, '0');
    
    var el = document.getElementById('realtime-clock');
    if (el) {
        el.textContent = day + ', ' + date + ' ' + month + ' ' + year + ' | ' + hour + ':' + min + ':' + sec + ' WIB';
    }
}

setInterval(updateClock, 1000);
updateClock();

// ===== MODAL =====
function openModal(id) {
    var modal = document.getElementById(id);
    if (modal) {
        modal.classList.add('show');
    }
}

function closeModal(id) {
    var modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('show');
    }
}

// Tutup modal kalau klik overlay
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('show');
    }
});

// ===== ALERT AUTO HIDE =====
document.addEventListener('DOMContentLoaded', function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 3500);
    });
});

// ===== KONFIRMASI HAPUS =====
function konfirmasiHapus(pesan) {
    return confirm(pesan || 'Yakin mau hapus data ini?');
}
