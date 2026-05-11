Dropzone.autoDiscover = false;

$(function () {
    "use strict";

    const dropzoneElements = document.querySelectorAll(".example-dropzone");

    if (!dropzoneElements.length) {
        console.error(
            "Tidak ada elemen dengan kelas .example-dropzone ditemukan."
        );
        return;
    }

    dropzoneElements.forEach((dropzoneElement) => {
        const isMultiple =
            dropzoneElement.getAttribute("data-multiple") === "true";
        const isImage = dropzoneElement.getAttribute("data-image") === "true";
        const fieldName = dropzoneElement.getAttribute("data-field-name"); // Pastikan fieldName didefinisikan di sini
        const myDropzone = new Dropzone(dropzoneElement, {
            url: "#", // Tidak dipakai karena pakai fetch manual
            maxFilesize: isImage ? 5 : 100, // dalam MB
            acceptedFiles: isImage
                ? ".jpeg,.jpg,.png"
                : ".mp4,.mp3,.wav,.avi,.mkv,.mov,.flv,.wmv",
            addRemoveLinks: true,
            dictRemoveFile: "", // kosongkan teks, akan diganti dengan ikon Feather
            autoProcessQueue: false, // pastikan file tidak otomatis diproses
            maxFiles: isMultiple ? null : 1, // Maksimal 10 file untuk multiple, 1 untuk single
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            init: function () {
                this.on("success", function (file, response) {
                    console.log("✅ Respons server:", response);
                });

                const setupVideoPreview = (file, videoUrl) => {
                    if (file.previewElement) {
                        // Jika file adalah video dan fieldName sesuai
                        if (
                            (!isImage || file.type.startsWith("video/")) &&
                            fieldName === "gallery_video"
                        ) {
                            file.previewElement.classList.add(
                                "dz-success",
                                "dz-complete"
                            );

                            // Buat elemen video
                            const videoPreview =
                                document.createElement("video");
                            videoPreview.controls = true;
                            videoPreview.src = videoUrl;
                            videoPreview.style.width = "auto";
                            videoPreview.style.height = "auto";

                            const previewElement =
                                file.previewElement.querySelector(".dz-image");
                            if (previewElement) {
                                // Clear existing preview content
                                previewElement.innerHTML = "";

                                // Ubah gaya preview untuk centering
                                previewElement.style.width = "480px";
                                previewElement.style.height = "300px";
                                previewElement.style.overflow = "hidden";
                                previewElement.style.display = "flex";
                                previewElement.style.alignItems = "center";
                                previewElement.style.justifyContent = "center";

                                previewElement.appendChild(videoPreview);
                            }

                            // Center the whole container
                            file.previewElement.style.margin = "0 auto";
                            file.previewElement.style.display = "flex";
                            file.previewElement.style.justifyContent = "center";
                            file.previewElement.style.alignItems = "center";
                            file.previewElement.style.flexDirection = "column";
                        }
                    }
                };

                this.on("removedfile", function (file) {
                    console.log("🗑️ File dihapus dari UI:", file);
                });

                this.on("addedfile", function (file) {
                    const removeButton =
                        file.previewElement?.querySelector(".dz-remove");
                    if (removeButton) {
                        removeButton.innerHTML = '<i data-feather="trash"></i>';
                        if (typeof feather !== "undefined") feather.replace();
                    }

                    // Custom preview untuk video - akan dijalankan saat file baru ditambahkan
                    if (
                        fieldName === "gallery_video" &&
                        file.type.startsWith("video/")
                    ) {
                        // Gunakan file.src jika file berasal dari server
                        const videoUrl = file.src || URL.createObjectURL(file);
                        setupVideoPreview(file, videoUrl);
                    }
                });

                this.on("error", function (file, message) {
                    console.warn("❌ File error:", file.name, message);

                    if (typeof Swal !== "undefined") {
                        Swal.fire({
                            icon: "error",
                            title: "File Error",
                            text: `File "${file.name}" gagal ditambahkan: ${message}`,
                        });
                    }

                    requestAnimationFrame(() => {
                        const removeButton =
                            file.previewElement?.querySelector(".dz-remove");
                        if (removeButton) {
                            removeButton.innerHTML =
                                '<i data-feather="trash"></i>';
                            if (typeof feather !== "undefined")
                                feather.replace();
                        }
                    });
                });

                // Memuat gambar dari API package
                const urlSegments = window.location.pathname.split("/");
                const page = urlSegments[urlSegments.length - 3]; // Ambil segmen destinasi dari URL
                const id = urlSegments[urlSegments.length - 1]; // Ambil segmen ID dari URL
                const editPage = urlSegments[urlSegments.length - 2];

                fetch(`${window.backendUrl}/api/${page}/${id}`, {
                    method: "GET",
                    headers: {
                        Authorization:
                            "Bearer " + sessionStorage.getItem("token"),
                        Accept: "application/json",
                    },
                })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error(
                                `HTTP error! status: ${response.status}`
                            );
                        }
                        return response.json();
                    })
                    .then((data) => {
                        const fieldName =
                            dropzoneElement.getAttribute("data-field-name"); // Ambil nama field dari atribut data-field-name
                        console.log(
                            `Fetching data for field: ${fieldName}`,
                            data
                        );
                        if (
                            fieldName === "images[]" &&
                            Array.isArray(data.data.images)
                        ) {
                            data.data.images.forEach((image) => {
                                const mockFile = {
                                    name: image.image_path.split("/").pop(),
                                    size: 123456, // Placeholder size, replace with actual size if available
                                    type: "image/jpeg", // Assuming all images are JPEG, adjust if necessary
                                    image_id: image.image_id, // Assuming the image object contains an `id` field
                                };
                                const imageUrl = `${window.backendUrl}/storage/${image.image_path}`; // Construct full URL for the image
                                myDropzone.emit("addedfile", mockFile);
                                myDropzone.emit(
                                    "thumbnail",
                                    mockFile,
                                    imageUrl
                                ); // URL gambar dari API
                                myDropzone.emit("complete", mockFile);
                                if (mockFile.previewElement) {
                                    mockFile.previewElement.classList.add(
                                        "dz-success",
                                        "dz-complete"
                                    );

                                    // Add trash icon for removing the image
                                    const removeButton =
                                        mockFile.previewElement.querySelector(
                                            ".dz-remove"
                                        );
                                    if (removeButton) {
                                        removeButton.innerHTML =
                                            '<i data-feather="trash"></i>';
                                        removeButton.addEventListener(
                                            "click",
                                            function () {
                                                // Optional: Add logic to remove the image from the server if needed
                                                console.log(
                                                    `Removing image: ${mockFile.name}`
                                                );

                                                // Extract the image ID from the file object if available
                                                const imageId =
                                                    mockFile.image_id; // Assuming `imageId` is set when loading images from the server
                                                if (imageId) {
                                                    // Find or create the hidden input field for remove_image_ids[]
                                                    let removeImageInput =
                                                        document.querySelector(
                                                            'input[name="remove_image_ids[]"]'
                                                        );
                                                    if (!removeImageInput) {
                                                        removeImageInput =
                                                            document.createElement(
                                                                "input"
                                                            );
                                                        removeImageInput.type =
                                                            "hidden";
                                                        removeImageInput.name =
                                                            "remove_image_ids[]";
                                                        removeImageInput.value =
                                                            imageId;
                                                        document.body.appendChild(
                                                            removeImageInput
                                                        );
                                                    } else {
                                                        // Create a new input for each image ID
                                                        const newInput =
                                                            document.createElement(
                                                                "input"
                                                            );
                                                        newInput.type =
                                                            "hidden";
                                                        newInput.name =
                                                            "remove_image_ids[]";
                                                        newInput.value =
                                                            imageId;
                                                        document.body.appendChild(
                                                            newInput
                                                        );
                                                    }

                                                    console.log(
                                                        `Image ID ${imageId} added to remove_image_ids[]`
                                                    );
                                                }
                                            }
                                        );
                                        if (typeof feather !== "undefined")
                                            feather.replace();
                                    }
                                }
                            });
                        } else if (
                            data.success &&
                            Object.keys(data.data).some((key) =>
                                key.includes("_image")
                            )
                        ) {
                            const mockFile = {
                                name: data.data[
                                    Object.keys(data.data).find((key) =>
                                        key.includes("_image")
                                    )
                                ]
                                    .split("/")
                                    .pop(),
                                size: 123456, // Placeholder size, replace with actual size if available
                                type: "image/jpeg", // Assuming all images are JPEG, adjust if necessary
                                image_id: null, // No specific image ID available in this case
                            };
                            const imageUrl = `${window.backendUrl}/storage/${
                                data.data[
                                    Object.keys(data.data).find((key) =>
                                        key.includes("_image")
                                    )
                                ]
                            }`; // Construct full URL for the image
                            myDropzone.emit("addedfile", mockFile);
                            myDropzone.emit("thumbnail", mockFile, imageUrl); // URL gambar dari API
                            myDropzone.emit("complete", mockFile);
                            if (mockFile.previewElement) {
                                mockFile.previewElement.classList.add(
                                    "dz-success",
                                    "dz-complete"
                                );

                                // Add trash icon for removing the image
                                const removeButton =
                                    mockFile.previewElement.querySelector(
                                        ".dz-remove"
                                    );
                                if (removeButton) {
                                    removeButton.innerHTML =
                                        '<i data-feather="trash"></i>';
                                    removeButton.addEventListener(
                                        "click",
                                        function () {
                                            // Optional: Add logic to remove the image from the server if needed
                                            console.log(
                                                `Removing image: ${mockFile.name}`
                                            );

                                            // Extract the image ID from the file object if available
                                            const imageId = mockFile.image_id; // Assuming `imageId` is set when loading images from the server
                                            if (imageId) {
                                                // Find or create the hidden input field for remove_image_ids[]
                                                let removeImageInput =
                                                    document.querySelector(
                                                        'input[name="remove_image_ids[]"]'
                                                    );
                                                if (!removeImageInput) {
                                                    removeImageInput =
                                                        document.createElement(
                                                            "input"
                                                        );
                                                    removeImageInput.type =
                                                        "hidden";
                                                    removeImageInput.name =
                                                        "remove_image_ids[]";
                                                    removeImageInput.value =
                                                        imageId;
                                                    document.body.appendChild(
                                                        removeImageInput
                                                    );
                                                } else {
                                                    // Create a new input for each image ID
                                                    const newInput =
                                                        document.createElement(
                                                            "input"
                                                        );
                                                    newInput.type = "hidden";
                                                    newInput.name =
                                                        "remove_image_ids[]";
                                                    newInput.value = imageId;
                                                    document.body.appendChild(
                                                        newInput
                                                    );
                                                }

                                                console.log(
                                                    `Image ID ${imageId} added to remove_image_ids[]`
                                                );
                                            }
                                        }
                                    );
                                    if (typeof feather !== "undefined")
                                        feather.replace();
                                }
                            }
                        } else if (
                            data.success &&
                            Object.keys(data.data).some((key) =>
                                key.includes("partnership_logo")
                            )
                        ) {
                            const mockFile = {
                                name: data.data[
                                    Object.keys(data.data).find((key) =>
                                        key.includes("partnership_logo")
                                    )
                                ]
                                    .split("/")
                                    .pop(),
                                size: 123456, // Placeholder size, replace with actual size if available
                                type: "image/jpeg", // Assuming all images are JPEG, adjust if necessary
                                image_id: null, // No specific image ID available in this case
                            };
                            const imageUrl = `${window.backendUrl}/storage/${
                                data.data[
                                    Object.keys(data.data).find((key) =>
                                        key.includes("partnership_logo")
                                    )
                                ]
                            }`; // Construct full URL for the image
                            myDropzone.emit("addedfile", mockFile);
                            myDropzone.emit("thumbnail", mockFile, imageUrl); // URL gambar dari API
                            myDropzone.emit("complete", mockFile);
                            if (mockFile.previewElement) {
                                mockFile.previewElement.classList.add(
                                    "dz-success",
                                    "dz-complete"
                                );

                                // Add trash icon for removing the image
                                const removeButton =
                                    mockFile.previewElement.querySelector(
                                        ".dz-remove"
                                    );
                                if (removeButton) {
                                    removeButton.innerHTML =
                                        '<i data-feather="trash"></i>';
                                    removeButton.addEventListener(
                                        "click",
                                        function () {
                                            // Optional: Add logic to remove the image from the server if needed
                                            console.log(
                                                `Removing image: ${mockFile.name}`
                                            );

                                            // Extract the image ID from the file object if available
                                            const imageId = mockFile.image_id; // Assuming `imageId` is set when loading images from the server
                                            if (imageId) {
                                                // Find or create the hidden input field for remove_image_ids[]
                                                let removeImageInput =
                                                    document.querySelector(
                                                        'input[name="remove_image_ids[]"]'
                                                    );
                                                if (!removeImageInput) {
                                                    removeImageInput =
                                                        document.createElement(
                                                            "input"
                                                        );
                                                    removeImageInput.type =
                                                        "hidden";
                                                    removeImageInput.name =
                                                        "remove_image_ids[]";
                                                    removeImageInput.value =
                                                        imageId;
                                                    document.body.appendChild(
                                                        removeImageInput
                                                    );
                                                } else {
                                                    // Create a new input for each image ID
                                                    const newInput =
                                                        document.createElement(
                                                            "input"
                                                        );
                                                    newInput.type = "hidden";
                                                    newInput.name =
                                                        "remove_image_ids[]";
                                                    newInput.value = imageId;
                                                    document.body.appendChild(
                                                        newInput
                                                    );
                                                }

                                                console.log(
                                                    `Image ID ${imageId} added to remove_image_ids[]`
                                                );
                                            }
                                        }
                                    );
                                    if (typeof feather !== "undefined")
                                        feather.replace();
                                }
                            }
                        } else if (
                            fieldName === "thumbnail" &&
                            data.data.thumbnail
                        ) {
                            const imagePath = data.data.thumbnail;
                            console.log("thumbnail:", imagePath);
                            const mockFile = {
                                name: imagePath.split("/").pop(),
                                size: 123456, // Placeholder size, replace with actual size if available
                                type: "image/jpeg", // Assuming all images are JPEG, adjust if necessary
                                image_id: null, // No specific image ID available for thumbnail
                            };
                            const imageUrl = `${window.backendUrl}/storage/${imagePath}`; // Construct full URL for the image
                            myDropzone.emit("addedfile", mockFile);
                            myDropzone.emit("thumbnail", mockFile, imageUrl); // URL gambar dari API
                            myDropzone.emit("complete", mockFile);
                            if (mockFile.previewElement) {
                                mockFile.previewElement.classList.add(
                                    "dz-success",
                                    "dz-complete"
                                );

                                // Add trash icon for removing the image
                                const removeButton =
                                    mockFile.previewElement.querySelector(
                                        ".dz-remove"
                                    );
                                if (removeButton) {
                                    removeButton.innerHTML =
                                        '<i data-feather="trash"></i>';
                                    removeButton.addEventListener(
                                        "click",
                                        function () {
                                            console.log(
                                                `Removing thumbnail: ${mockFile.name}`
                                            );
                                        }
                                    );
                                    if (typeof feather !== "undefined")
                                        feather.replace();
                                }
                            }
                        } else if (
                            fieldName === "gallery_video" &&
                            data.data.gallery_video
                        ) {
                            const videoPath = data.data.gallery_video;
                            console.log("gallery video:", videoPath);

                            if (!videoPath) {
                                console.warn(
                                    "Video path is missing or invalid."
                                );
                                return;
                            }

                            const videoUrl = `${window.backendUrl}/storage/${videoPath}`; // Construct full URL for the video
                            console.log("Video URL:", videoUrl);

                            const mockFile = {
                                name: videoPath.split("/").pop(),
                                size: 123456, // Placeholder size, replace with actual size if available
                                type: "video/mp4", // Assuming the video is MP4, adjust if necessary
                                src: videoUrl, // Tambahkan properti src untuk menyimpan URL video
                                video_id: null, // No specific video ID available for gallery video
                            };

                            myDropzone.emit("addedfile", mockFile);
                            myDropzone.emit("complete", mockFile);

                            console.log("Mock file after addedfile:", mockFile);

                            if (mockFile.previewElement) {
                                console.log(
                                    "Preview element found:",
                                    mockFile.previewElement
                                );

                                mockFile.previewElement.classList.add(
                                    "dz-success",
                                    "dz-complete"
                                );

                                // Add a video preview element
                                const videoPreview =
                                    document.createElement("video");
                                videoPreview.controls = true; // Menambahkan kontrol pemutaran
                                videoPreview.src = videoUrl; // Gunakan URL video langsung
                                videoPreview.style.width = "auto"; // Sesuaikan ukuran
                                videoPreview.style.height = "auto";
                                videoPreview.setAttribute(
                                    "preload",
                                    "metadata"
                                ); // Preload metadata untuk memastikan video siap diputar

                                const previewElement =
                                    mockFile.previewElement.querySelector(
                                        ".dz-image"
                                    );
                                if (previewElement) {
                                    console.log(
                                        "Appending video to preview element:",
                                        previewElement
                                    );

                                    // Clear existing preview content
                                    previewElement.innerHTML = "";

                                    // Style the preview for centering
                                    previewElement.style.width = "480px";
                                    previewElement.style.height = "300px";
                                    previewElement.style.overflow = "hidden";
                                    previewElement.style.display = "flex";
                                    previewElement.style.alignItems = "center";
                                    previewElement.style.justifyContent =
                                        "center";

                                    previewElement.appendChild(videoPreview);
                                } else {
                                    console.warn(
                                        "Preview element (.dz-image) not found."
                                    );
                                }

                                // Center the whole container
                                mockFile.previewElement.style.margin = "0 auto";
                                mockFile.previewElement.style.display = "flex";
                                mockFile.previewElement.style.justifyContent =
                                    "center";
                                mockFile.previewElement.style.alignItems =
                                    "center";
                                mockFile.previewElement.style.flexDirection =
                                    "column";

                                // Add trash icon for removing the video
                                const removeButton =
                                    mockFile.previewElement.querySelector(
                                        ".dz-remove"
                                    );
                                if (removeButton) {
                                    removeButton.innerHTML =
                                        '<i data-feather="trash"></i>';
                                    removeButton.addEventListener(
                                        "click",
                                        function () {
                                            console.log(
                                                `Removing video: ${mockFile.name}`
                                            );
                                        }
                                    );
                                    if (typeof feather !== "undefined")
                                        feather.replace();
                                }
                            } else {
                                console.warn(
                                    "Preview element not found for the mock file."
                                );
                            }
                        } else {
                            console.warn(
                                "No videos found in the response or data format is invalid."
                            );
                        }
                    })
                    .catch((error) => {
                        console.error("Error fetching package images:", error);
                    });
            },
        });

        // Jika kamu ingin akses myDropzone dari luar file ini
        window.myDropzone = myDropzone;
    });
});
