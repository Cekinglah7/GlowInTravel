document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".example-dropzone").forEach((el) => {
        let dz = new Dropzone(el, {
            url: "#", // tidak dipakai karena submit manual
            autoProcessQueue: false,
            acceptedFiles: "image/*",
            maxFilesize: 2, // MB
            addRemoveLinks: true,
            dictDefaultMessage: "Klik atau drag & drop gambar di sini",
            accept: function(file, done) {
                const img = new Image();
                img.src = URL.createObjectURL(file);

                img.onload = function () {
                    if (img.width > 800 || img.height > 400) {
                        done("Ukuran gambar tidak boleh lebih dari 800x400px");
                        dz.removeFile(file);
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran Melebihi Batas',
                            text: 'Maksimal 800 x 400px',
                        });
                    } else {
                        done();
                    }
                    URL.revokeObjectURL(img.src);
                };
            }
        });
    });
});
