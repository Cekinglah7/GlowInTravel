document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".custom-multi-select").forEach(multiSelect => {
        const input = multiSelect.querySelector(".multiSelectInput");
        const dropdown = multiSelect.querySelector(".multiSelectDropdown");
        const selectedItemsContainer = multiSelect.querySelector(".selectedItems");
        const chevronIcon = multiSelect.querySelector(".chevron-icon");
        const wrapper = multiSelect.querySelector(".multi-select-wrapper");

        function updatePlaceholder() {
            if (selectedItemsContainer.children.length) {
                input.style.display = "none";
            } else {
                input.style.display = "inline-block";
            }
            
            // const label = multiSelect.querySelector("label")?.innerText.trim();
            // input.placeholder = selectedItemsContainer.children.length ? "" : `Pilih ${label}...`;
        }
        

        function scrollToEnd() {
            wrapper.scrollLeft = wrapper.scrollWidth;
        }

        window.addBadge = function(name, value, multiSelectElement) {
            const selectedItemsContainer = multiSelectElement.querySelector(".selectedItems");
            const input = multiSelectElement.querySelector(".multiSelectInput");
            const form = document.getElementById("form-main");
        
            if (!value) return;
            if ([...selectedItemsContainer.children].some(badge => badge.dataset.value === value)) return;
        
            let badge = document.createElement("span");
            badge.className = "badge badge-pill badge-light me-1";
            badge.dataset.value = value;
            badge.innerHTML = `${name} <span class="remove" style="cursor:pointer;">&times;</span>`;
        
            // Hidden input untuk form
            const hiddenInput = document.createElement("input");
            hiddenInput.type = "hidden";
            hiddenInput.name = "amenity_ids[]";
            hiddenInput.value = value;
            hiddenInput.dataset.relatedBadge = value;
            form.appendChild(hiddenInput);
        
            badge.querySelector(".remove").addEventListener("click", function () {
                badge.remove();
                input.style.display = selectedItemsContainer.children.length ? "none" : "inline-block";
        
                // Hapus hidden input terkait
                const inputToRemove = form.querySelector(`input[name="amenity_ids[]"][value="${value}"]`);
                if (inputToRemove) inputToRemove.remove();
            });
        
            selectedItemsContainer.appendChild(badge);
            input.style.display = "none";
        
            const wrapper = multiSelectElement.querySelector(".multi-select-wrapper");
            setTimeout(() => {
                wrapper.scrollLeft = wrapper.scrollWidth;
            }, 100);
        };
        
        
        

        chevronIcon.addEventListener("click", function () {
            dropdown.classList.toggle("show");
        });

        dropdown.querySelectorAll(".dropdown-item").forEach(item => {
            item.addEventListener("click", function (e) {
                e.preventDefault();
                addBadge(this.getAttribute("data-value"));
                dropdown.classList.remove("show");
            });
        });

        input.addEventListener("click", function () {
            dropdown.classList.toggle("show");
        });

        document.addEventListener("click", function (event) {
            if (!multiSelect.contains(event.target)) {
                dropdown.classList.remove("show");
            }
        });

        // Tambahkan fitur select semua
        const selectAll = dropdown.querySelector(".select-all");
        if (selectAll) {
            selectAll.addEventListener("click", function (e) {
                e.preventDefault();
                dropdown.querySelectorAll(".dropdown-item:not(.select-all)").forEach(item => {
                    addBadge(item.getAttribute("data-value"));
                });
                dropdown.classList.remove("show");
            });
        }
    });
});
