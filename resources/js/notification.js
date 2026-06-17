import Swal from "sweetalert2";

const baseStyle = {
    background: "#ffffff",
    color: "#111827",
    width: 500,
    padding: "25px",
    confirmButtonColor: "#16a34a", // hijau
    iconColor: "#16a34a",
    customClass: {
        popup: "app-swal-popup",
        title: "app-swal-title",
        htmlContainer: "app-swal-text",
        confirmButton: "app-swal-confirm",
    },
};

window.AppNotify = {
    success(message = "Berhasil") {
        Swal.fire({
            ...baseStyle,
            icon: "success",
            title: "Berhasil",
            text: message,
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
        });
    },

    error(message = "Terjadi kesalahan") {
        Swal.fire({
            ...baseStyle,
            icon: "error",
            title: "Gagal",
            text: message,
            confirmButtonText: "OK",
        });
    },

    warning(message = "Peringatan") {
        Swal.fire({
            ...baseStyle,
            icon: "warning",
            title: "Peringatan",
            text: message,
            confirmButtonText: "Mengerti",
        });
    },

    loading(message = "Memproses...") {
        Swal.fire({
            ...baseStyle,
            title: message,
            html: `<p style="margin-top:8px;font-size:14px;color:#6b7280;">
                    Mohon tunggu sebentar...
                   </p>`,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            },
        });
    },

    close() {
        Swal.close();
    },
};

// Loader otomatis ketika submit form
document.addEventListener("submit", function (e) {
    if (e.target.tagName === "FORM") {
        AppNotify.loading("Menyimpan data...");
    }
});
