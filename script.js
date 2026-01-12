// ================= LOGIN POPUP =================
const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        event.preventDefault(); // cegah reload halaman
        document.getElementById("loginPopup").style.display = "block";
    });
}

function closeLoginPopup() {
    document.getElementById("loginPopup").style.display = "none";
}



// =============== PEMBAYARAN ===============
// Ambil form
const paymentForm = document.getElementById("paymentForm");

// Saat form disubmit
paymentForm.addEventListener("submit", function (e) {
    e.preventDefault(); // mencegah reload halaman
    showPaymentPopup();
});

// Tampilkan popup
function showPaymentPopup() {
    document.getElementById("paymentPopup").style.display = "flex";
}

// Tutup popup
function closePaymentPopup() {
    document.getElementById("paymentPopup").style.display = "none";
}

// ================= REGISTER POPUP =================
const registerForm = document.getElementById("registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        event.preventDefault(); // cegah reload halaman
        document.getElementById("registerPopup").style.display = "block";
    });
}

function closeRegisterPopup() {
    document.getElementById("registerPopup").style.display = "none";
}


