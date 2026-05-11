// ===== GLOBAL STATE =====
window.currentPage = 1;
window.perPage =
    parseInt(document.getElementById("perPageSelect")?.value) || 10;
window.totalCount = 0;

/**
 * Recursively collect all values at a nested path,
 * even jika ada array di sepanjang jalan.
 */
function collectValues(current, segments) {
    if (current == null) return [];
    if (segments.length === 0) {
        return [current];
    }
    const [head, ...rest] = segments;

    // Jika current adalah array, lakukan collect untuk tiap elem
    if (Array.isArray(current)) {
        return current.flatMap((item) => collectValues(item, segments));
    }

    // properti bisa camelCase atau snake_case
    const snake = head.replace(/([A-Z])/g, "_$1").toLowerCase();
    const next =
        current[head] !== undefined
            ? current[head]
            : current[snake] !== undefined
            ? current[snake]
            : null;

    return collectValues(next, rest);
}

async function fetchFilterOptions(url, field) {
    try {
        // 1) Fetch data (index API)
        const params = new URLSearchParams();
        if (field) params.append("field", field);
        const res = await fetch(`${url}?${params}`, {
            headers: {
                Authorization: `Bearer ${sessionStorage.getItem("token")}`,
            },
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const json = await res.json();

        // 2) rawData bisa dari json.data (wrapper) atau langsung json (array)
        const raw = Array.isArray(json.data)
            ? json.data
            : Array.isArray(json)
            ? json
            : [];

        // 3) Kalau sudah format {value,label}, kembalikan langsung
        if (
            raw.length &&
            raw[0].value !== undefined &&
            raw[0].label !== undefined
        ) {
            return raw;
        }

        // 4) Kalau kita punya field, collect tiap nilai
        let all = [];
        if (field) {
            const segments = field.split(".");
            raw.forEach((item) => {
                all.push(...collectValues(item, segments));
            });
        } else {
            // tanpa field, anggap tiap item adalah nilai langsung
            all = raw;
        }

        // 5) unique & filter null/empty
        const seen = new Set();
        const opts = all
            .filter((v) => v != null && v !== "")
            .filter((v) => !seen.has(v) && seen.add(v))
            .map((v) => ({ value: v, label: v }));

        return opts;
    } catch (err) {
        console.error("Error fetching filter options:", err);
        return [];
    }
}

async function populateFilter(filter) {
    const wrapper = document.querySelector(
        `.option-select[data-select-id="${filter.id}"]`
    );
    if (!wrapper) return;
    const menu = wrapper.querySelector(".dropdown-menu");
    const input = wrapper.querySelector(`input[type="hidden"]`);
    const label = wrapper.querySelector(".selected-label");
    menu.innerHTML = "";

    // Placeholder
    menu.insertAdjacentHTML(
        "beforeend",
        `<li><a class="dropdown-item disabled text-muted" href="#">${filter.placeholder}</a></li>`
    );

    if (filter.id !== "PackageTypeFilter") {
        const def = document.createElement("li");
        if (filter.id === "sortFilter") {
            def.innerHTML = `<a class="dropdown-item" data-value="">Default</a>`;
        } else if (filter.id === "monthFilter" || filter.id === "yearFilter") {
            // Set default to current month or year
            const now = new Date();
            let defaultValue, defaultLabel;
            if (filter.id === "monthFilter") {
            defaultValue = (now.getMonth() + 1).toString();
            const monthNames = [
                "", "January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"
            ];
            defaultLabel = monthNames[now.getMonth() + 1];
            } else {
            defaultValue = now.getFullYear().toString();
            defaultLabel = defaultValue;
            }
            input.value = defaultValue;
            label.textContent = defaultLabel;
            label.style.color = "#000";
            setTimeout(() => fetchData(1), 0);
        } else {
            def.innerHTML = `<a class="dropdown-item" data-value="">Semua</a>`;
        }
        def.onclick = () => {
            input.value = "";
            label.textContent = filter.placeholder;
            label.style.color = "#adb5bd";
            fetchData(1);
            // Update export links if year/month filter
            if (filter.id === "monthFilter" || filter.id === "yearFilter") {
                setTimeout(updateExportLinks, 100);
            }
        };
        menu.append(def);
    }

    let opts = filter.options || [];
    if (filter.dynamicSource) {
        opts = await fetchFilterOptions(
            filter.dynamicSource,
            filter.field || filter.id
        );
    }
    opts.forEach((o) => {
        const li = document.createElement("li");
        li.innerHTML = `<a class="dropdown-item" data-value="${o.value}">${o.label}</a>`;
        li.onclick = () => {
            input.value = o.value;
            label.textContent = o.label;
            label.style.color = "#000";
            fetchData(1);
            // Update export links if year/month filter
            if (filter.id === "monthFilter" || filter.id === "yearFilter") {
                setTimeout(updateExportLinks, 100);
            }
        };
        menu.append(li);
    });

    if (filter.id === "PackageTypeFilter") {
        const pkgItem = menu.querySelector(
            'a.dropdown-item[data-value="Package"]'
        );
        if (pkgItem) {
            pkgItem.click();
        }
    }
    if (filter.id === "monthFilter") {
        // Cari item dengan value integer (misal: 1, 2, dst)
        const monthNames = [
            "", // dummy index 0
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December",
        ];
        // Ambil semua <a> dengan data-value numerik
        const monthItems = Array.from(
            menu.querySelectorAll("a.dropdown-item[data-value]")
        ).filter((a) => {
            const val = parseInt(a.getAttribute("data-value"));
            return !isNaN(val) && val >= 1 && val <= 12;
        });
        // Urutkan berdasarkan value (terkecil ke terbesar)
        monthItems.sort((a, b) => {
            const va = parseInt(a.getAttribute("data-value"));
            const vb = parseInt(b.getAttribute("data-value"));
            return va - vb;
        });
        // Hapus semua <a> bulan dari menu, lalu tambahkan kembali urut
        monthItems.forEach((a) => a.parentElement.removeChild(a));
        const menuList = menu.querySelectorAll("li");
        // Sisipkan setelah placeholder & "Semua"/"Default"
        let insertAfter = menuList[1] || menuList[0];
        monthItems.forEach((a) => {
            const li = document.createElement("li");
            const monthVal = parseInt(a.getAttribute("data-value"));
            a.textContent = monthNames[monthVal];
            // Tambahkan handler agar set input.value dan label, lalu fetchData dengan param month
            a.onclick = () => {
                input.value = monthVal;
                label.textContent = monthNames[monthVal];
                label.style.color = "#000";
                // Set filter khusus untuk month
                window.selectedMonth = monthVal;
                // Modifikasi fetchData agar menambahkan ?month= ke URL
                fetchDataWithMonth(1, monthVal);
                // Update export links
                setTimeout(updateExportLinks, 100);
            };
            li.appendChild(a);
            insertAfter.after(li);
            insertAfter = li;
            menu.append(li);
        });
        // Pilih bulan sesuai bulan sekarang secara default
        const now = new Date();
        const currentMonth = now.getMonth() + 1; // getMonth() 0-based
        const currentItem = menu.querySelector(`a.dropdown-item[data-value="${currentMonth}"]`);
        if (currentItem) {
            currentItem.click();
        }
    }

    // Helper: fetchDataWithMonth
    window.fetchDataWithMonth = function (page = 1, month) {
        // Simpan selectedMonth ke global (optional)
        window.selectedMonth = month;
        // Panggil fetchData, lalu tambahkan param month ke URL
        // Override fetchData agar menambah param month jika ada
        // Simpan referensi fetchData asli
        if (!window._originalFetchData) {
            window._originalFetchData = window.fetchData;
        }
        window.fetchData = function (pageOverride) {
            // Panggil fetchData asli, lalu intercept fetch URL
            // (Override sementara window.tableConfig.url jika perlu)
            // Atur param month di global
            window.selectedMonth = month;
            // Panggil fetchData asli
            window._originalFetchData(pageOverride || page);
        };
        // Panggil fetchData pertama kali
        window.fetchData(page);
    };
    if (filter.id === "bookingDateFilter") {
        const dateRangeInput = document.createElement("input");
        dateRangeInput.id = "daterange";
        dateRangeInput.className = "form-control";
        dateRangeInput.placeholder = "Pilih Tanggal";
        menu.innerHTML = "";
        const li = document.createElement("li");
        const inputGroup = document.createElement("div");
        inputGroup.className = "input-group";

        const calendarIcon = document.createElement("span");
        calendarIcon.className = "input-group-text input-group-addon";
        calendarIcon.innerHTML = '<i data-feather="calendar"></i>';

        inputGroup.appendChild(dateRangeInput);
        inputGroup.appendChild(calendarIcon);
        li.appendChild(inputGroup);
        menu.appendChild(li);

        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "Y-m-d",
            onClose: function (selectedDates) {
                if (selectedDates.length === 2) {
                    const formatDate = (date) =>
                        date.toLocaleDateString("en-CA"); // Format as YYYY-MM-DD
                    const startDate = formatDate(selectedDates[0]);
                    const endDate = formatDate(selectedDates[1]);
                    input.value = `${startDate} to ${endDate}`;
                    label.textContent = `${startDate} to ${endDate}`;
                    label.style.color = "#000";
                    fetchData(1);
                }
            },
        });

        // Initialize Feather icons
        if (typeof feather !== "undefined") {
            feather.replace();
        }

        // Add "Clear" and "Select All" options
        const clearOption = document.createElement("li");
        clearOption.innerHTML = `<a class="dropdown-item text-danger" href="#">Clear</a>`;
        clearOption.onclick = () => {
            input.value = "";
            label.textContent = filter.placeholder;
            label.style.color = "#adb5bd";
            fetchData(1);
        };
        menu.appendChild(clearOption);
    }

    // --- Tambahkan kode update export links untuk year/month filter ---
    if (filter.id === "monthFilter" || filter.id === "yearFilter") {
        // Attach event to all dropdown items in this filter to update export links
        setTimeout(() => {
            menu.querySelectorAll(".dropdown-item").forEach((el) => {
                el.addEventListener("click", () => {
                    setTimeout(updateExportLinks, 100);
                });
            });
        }, 0);
    }
}

// Tambahkan function global untuk mengambil selected year & month dari filter
window.getSelectedYearMonth = function () {
    // Coba cari filter year dan month di DOM
    let year = "";
    let month = "";
    // Cek hidden input untuk yearFilter
    const yearInput = document.querySelector(
        '.option-select[data-select-id="yearFilter"] input[type="hidden"]'
    );
    if (yearInput && yearInput.value) {
        year = yearInput.value;
    }
    // Cek hidden input untuk monthFilter
    const monthInput = document.querySelector(
        '.option-select[data-select-id="monthFilter"] input[type="hidden"]'
    );
    if (monthInput && monthInput.value) {
        month = monthInput.value;
    }
    return { year, month };
};

// Update export links based on selected year/month
function updateExportLinks() {
    // Always use the fixed backend URL as requested
    const backendUrl = window.tableConfig.backendUrl;

    if (typeof window.getSelectedYearMonth !== "function") {
        console.warn("getSelectedYearMonth is not defined.");
        return;
    }

    const { year, month } = window.getSelectedYearMonth();
    const params = new URLSearchParams();

    if (month) params.append("filters[month]", month);
    if (year) params.append("filters[year]", year);

    const query = params.toString() ? `?${params.toString()}` : "";
    let pdfUrl, xlsxUrl;

    const check = window.tableConfig.page;
    if (check === "revenue-month") {
        pdfUrl = `${backendUrl}/api/export/revenue-month.pdf${query}`;
        xlsxUrl = `${backendUrl}/api/export/revenue-month.xlsx${query}`;
    } else if (check === "revenue-year") {
        pdfUrl = `${backendUrl}/api/export/revenue-year.pdf${query}`;
        xlsxUrl = `${backendUrl}/api/export/revenue-year.xlsx${query}`;
    }

    // Set hrefs
    const pdfEl = document.getElementById("export-pdf");
    const xlsxEl = document.getElementById("export-xlsx");
    if (pdfEl) pdfEl.href = pdfUrl;
    if (xlsxEl) xlsxEl.href = xlsxUrl;

    // --- Add download with token via click handler ---
    function handleExportClick(url) {
        // Use fetch to get the file with Authorization header
        fetch(url, {
            headers: {
                Authorization: `Bearer ${sessionStorage.getItem("token")}`,
            },
        })
        .then(async res => {
            if (!res.ok) {
                Swal && Swal.fire && Swal.fire("Gagal", "Gagal mengunduh file", "error");
                return;
            }
            const blob = await res.blob();
            const contentDisposition = res.headers.get("content-disposition");
            let filename = "export";
            if (contentDisposition) {
                const match = contentDisposition.match(/filename="?([^"]+)"?/);
                if (match) filename = match[1];
            } else if (url.endsWith(".pdf")) {
                filename += ".pdf";
            } else if (url.endsWith(".xlsx")) {
                filename += ".xlsx";
            }
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            setTimeout(() => {
                URL.revokeObjectURL(link.href);
                link.remove();
            }, 100);
        })
        .catch(err => {
            Swal && Swal.fire && Swal.fire("Gagal", "Gagal mengunduh file", "error");
        });
    }

    // Remove previous click handlers to avoid stacking
    if (pdfEl) {
        pdfEl.onclick = (e) => {
            e.preventDefault();
            if (pdfUrl) handleExportClick(pdfUrl);
        };
    }
    if (xlsxEl) {
        xlsxEl.onclick = (e) => {
            e.preventDefault();
            if (xlsxUrl) handleExportClick(xlsxUrl);
        };
    }
}

// Panggil saat filter berubah
document.addEventListener("DOMContentLoaded", function () {
    updateExportLinks();
    // Update setiap kali filter month/year berubah
    document
        .querySelectorAll(
            '.option-select[data-select-id="monthFilter"] .dropdown-item, .option-select[data-select-id="yearFilter"] .dropdown-item'
        )
        .forEach((el) => {
            el.addEventListener("click", () => {
                setTimeout(updateExportLinks, 100); // delay agar input terupdate
            });
        });
});

// Tambahkan function global untuk mengambil selected year & month dari filter
window.getSelectedYearMonth = function () {
    // Coba cari filter year dan month di DOM
    let year = "";
    let month = "";
    // Cek hidden input untuk yearFilter
    const yearInput = document.querySelector(
        '.option-select[data-select-id="yearFilter"] input[type="hidden"]'
    );
    if (yearInput && yearInput.value) {
        year = yearInput.value;
    }
    // Cek hidden input untuk monthFilter
    const monthInput = document.querySelector(
        '.option-select[data-select-id="monthFilter"] input[type="hidden"]'
    );
    if (monthInput && monthInput.value) {
        month = monthInput.value;
    }
    return { year, month };
};

// Update export links based on selected year/month

async function initFilters() {
    for (const f of window.filterConfig || []) {
        await populateFilter(f);
    }
}

function getNestedValue(obj, path) {
    return path.split(".").reduce((current, part) => {
        if (current == null) return undefined;
        if (/^\d+$/.test(part)) {
            return current[parseInt(part, 10)];
        }
        return current[part];
    }, obj);
}

// ===== 2) FETCH DATA & RENDER =====
async function fetchData(page = 1) {
    window.currentPage = page;
    window.perPage =
        parseInt(document.getElementById("perPageSelect")?.value) ||
        window.perPage;

    // Read search & sort
    const searchTerm =
        document.getElementById("searchName")?.value.trim() || "";
    // read & split sortFilter
    const sortRaw = document.getElementById("sortFilter")?.value || "";
    let sort_by = window.tableConfig.defaultSortBy;
    let sort_order = window.tableConfig.defaultSortOrder;

    if (sortRaw) {
        const parts = sortRaw.split("_");
        sort_order = parts.pop();
        sort_by = parts.join("_");
    } else if (window.sortBy) {
        sort_by = window.sortBy;
        sort_order = window.sortOrder;
    }

    // Read filters (pakai f.field jika ada, fallback ke f.id)
    const filters = {};
    (window.filterConfig || []).forEach((f) => {
        if (f.id === "searchName" || f.id === "sortFilter") return;

        const el = document.getElementById(f.id);
        if (!el) return;
        const val = el.value;
        if (!val) return;

        const key = f.field || f.id;
        filters[key] = val;
    });

    // Build params
    const params = new URLSearchParams();
    params.set("page", page);
    params.set("perPage", window.perPage);
    if (searchTerm) {
        params.set("search", searchTerm);
    }
    params.set("sort_by", sort_by || window.tableConfig.defaultSortBy);
    params.set("sort_order", sort_order || window.tableConfig.defaultSortOrder);
    Object.keys(filters).forEach((k) =>
        params.append(`filters[${k}]`, filters[k])
    );

    const tbody = document.getElementById(window.tableConfig.tableBodyId);
    tbody.innerHTML = `<tr><td colspan="${
        window.tableConfig.columns.length + 1
    }" class="text-center">Loading...</td></tr>`;
    const typeEl = document.getElementById("PackageTypeFilter");
    if (typeEl) {
        const groupBy = typeEl.value.toLowerCase();
        if (groupBy) {
            params.set("group_by", groupBy);
        }
    }

    try {
        const res = await fetch(
            `${window.tableConfig.url}?${params.toString()}`,
            {
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                },
            }
        );

        const contentType = res.headers.get("content-type");
        if (!contentType || !contentType.includes("application/json")) {
            const html = await res.text();
            console.error("⚠️ Bukan JSON, ini HTML:", html);
            throw new Error("Invalid response (bukan JSON)");
        }

        const json = await res.json();
        window.totalCount = json.meta?.total ?? json.total ?? 0;

        // Check viewMode and call the appropriate render function
        if (window.tableConfig.viewMode === "gallery") {
            renderGalleryData(json.data || json.items);
        } else {
            renderTableData(json.data || json.items);
        }

        updatePagination();
        updateInfoCount();
    } catch (err) {
        console.error("Gagal fetch data:", err);
        tbody.innerHTML = `<tr><td colspan="${
            window.tableConfig.columns.length + 1
        }" class="text-center text-danger">Gagal memuat data</td></tr>`;
    }
}

function debounce(func, delay) {
    let timer;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => func.apply(this, args), delay);
    };
}

// Auto-fetch data setelah user berhenti mengetik selama 500ms
const searchInput = document.getElementById("searchName");
if (searchInput) {
    searchInput.addEventListener(
        "input",
        debounce(() => {
            fetchData(1);
        }, 500)
    );
}

document
    .getElementById("perPageSelect")
    ?.addEventListener("change", function () {
        fetchData(1);
    });

document.querySelectorAll("th[data-sort]").forEach((th) => {
    th.addEventListener("click", function () {
        const sortField = this.getAttribute("data-sort");

        if (window.sortBy === sortField) {
            window.sortOrder = window.sortOrder === "asc" ? "desc" : "asc";
        } else {
            window.sortBy = sortField;
            window.sortOrder = "asc";
        }

        fetchData(1);
    });
});

function renderTableData(items) {
    const tbody = document.getElementById(window.tableConfig.tableBodyId);
    tbody.innerHTML = "";

    if (!items.length) {
        tbody.innerHTML = `<tr><td colspan="${
            window.tableConfig.columns.length + 1
        }" class="text-center text-muted">Data tidak ditemukan</td></tr>`;
        return;
    }
    function formatDateEng(dateString) {
        if (!dateString) return null;
        const d = new Date(dateString);
        return d.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "short",
            year: "numeric",
        });
    }

    function updateColumnVisibilityByReviewType() {
        const type = document.getElementById("PackageTypeFilter")?.value;
        const showPackage = type === "Package";

        document
            .querySelectorAll('td[data-key="packages.package_name"]')
            .forEach((el) => {
                el.style.display = showPackage ? "" : "none";
            });
        document
            .querySelectorAll('td[data-key="destinations.destination_name"]')
            .forEach((el) => {
                el.style.display = showPackage ? "none" : "";
            });

        document
            .querySelectorAll('th[data-key="packages.package_name"]')
            .forEach((el) => {
                el.style.display = showPackage ? "" : "none";
            });
        document
            .querySelectorAll('th[data-key="destinations.destination_name"]')
            .forEach((el) => {
                el.style.display = showPackage ? "none" : "";
            });
    }

    function getStatusBadge(status) {
        const s = (status || "").toLowerCase();
        let classBadge;
        switch (s) {
            case "active":
            case "completed":
                classBadge = "status-badge status-selesai";
                break;
            case "inactive":
            case "on proccess":
                classBadge = "status-badge status-proses";
                break;
            case "expired":
            case "cancelled":
                classBadge = "status-badge status-dibatalkan";
                break;
            case "on going":
                classBadge = "status-badge status-ongoing";
                break;
            case "full paid":
                classBadge = "status-badge status-fullpaid";
                break;
            case "half paid":
                classBadge = "status-badge status-halfpaid";
                break;
            case "up coming":
                classBadge = "status-badge status-upcoming";
                break;
            case "solo trip":
                classBadge = "trip-badge solo-trip";
                break;
            case "open trip":
                classBadge = "trip-badge open-trip";
                break;
            case "private trip":
                classBadge = "trip-badge private-trip";
                break;
            default:
                classBadge = "status-badge status-dibatalkan";
                break;
        }
        const span = document.createElement("span");
        span.className = classBadge;
        span.textContent = status;
        return span.outerHTML;
    }

    function getFormatCurrency(value) {
        const num = parseFloat(value);
        if (isNaN(num)) return "–";
        const formatted = new Intl.NumberFormat("en-US", {
            style: "currency",
            currency: "USD",
            minimumFractionDigits: 2,
        }).format(num);
        return formatted.replace("$", "USD ");
    }

    items.forEach((item, idx) => {
        const tr = document.createElement("tr");

        // Tambahkan di awal file (atau sebelum renderTableData)
        window.selectedIds = window.selectedIds || [];

        // Pada bagian renderTableData, di dalam items.forEach:
        if (
            window.tableConfig.page == "packages" ||
            window.tableConfig.page == "informations"
        ) {
            // Checkbox column
            const checkbox = document.createElement("td");
            const checkboxInput = document.createElement("input");
            checkboxInput.type = "checkbox";
            checkboxInput.className = "row-checkbox";
            checkboxInput.value = item[window.tableConfig.idKey];

            // Perbesar ukuran checkbox dengan CSS style
            checkboxInput.style.width = "14px";
            checkboxInput.style.height = "14px";
            checkboxInput.style.transform = "scale(1.4)";
            checkboxInput.style.margin = "4px";

            // Cek apakah sudah dipilih sebelumnya
            if (window.selectedIds.includes(checkboxInput.value.toString())) {
                checkboxInput.checked = true;
            }

            // Disable jika sudah 10 terpilih dan checkbox ini belum dicentang
            if (
                window.selectedIds.length >= 10 &&
                !window.selectedIds.includes(checkboxInput.value.toString())
            ) {
                checkboxInput.disabled = true;
            }

            // Event handler untuk update array saat dicentang/dilepas
            checkboxInput.addEventListener("change", function () {
                const val = this.value.toString();
                if (this.checked) {
                    if (!window.selectedIds.includes(val)) {
                        window.selectedIds.push(val);
                    }
                } else {
                    window.selectedIds = window.selectedIds.filter(
                        (v) => v !== val
                    );
                }
                // Update disable state semua checkbox jika lebih dari 10
                const allCheckboxes =
                    document.querySelectorAll(".row-checkbox");
                if (window.selectedIds.length >= 10) {
                    allCheckboxes.forEach((cb) => {
                        if (!window.selectedIds.includes(cb.value.toString())) {
                            cb.disabled = true;
                        }
                    });
                } else {
                    allCheckboxes.forEach((cb) => {
                        cb.disabled = false;
                    });
                }
                // Tambahkan console log di sini
                console.log("selectedIds:", window.selectedIds);
            });

            checkbox.appendChild(checkboxInput);
            tr.append(checkbox);
        }

        // No.
        const no = document.createElement("td");
        no.innerText = (currentPage - 1) * perPage + idx + 1;
        tr.append(no);

        // Data columns
        window.tableConfig.columns.forEach((col) => {
            const td = document.createElement("td");
            if (col.keyPayload) {
                td.setAttribute("data-keyPayload", col.keyPayload);
            }
            td.setAttribute("data-key", col.key);
            if (col.type === "image") {
                const backendUrl = col.backendUrl || window.backendUrl;
                if (!backendUrl) {
                    console.error("Backend URL tidak ditemukan.");
                    td.textContent = "–";
                    tr.append(td);
                    return;
                }

                let srcValue = null;
                const raw = item[col.key];

                // 1) Jika sudah URL (http/https), gunakan langsung
                if (typeof raw === "string" && /^https?:\/\//i.test(raw)) {
                    srcValue = raw;
                } else {
                    let filename = null;
                    if (col.relation && col.relationField) {
                        const rel = item[col.relation];
                        if (rel && typeof rel === "object") {
                            filename = rel[col.relationField] || null;
                        }
                    }
                    // 3) Fallback ke string atau array
                    if (!filename) {
                        if (Array.isArray(raw) && raw.length) {
                            filename = raw[0].image_path || null;
                        } else if (
                            typeof raw === "string" &&
                            raw.trim() !== ""
                        ) {
                            filename = raw.trim();
                        }
                    }
                    // 4) Rangkai URL jika ada filename
                    if (filename) {
                        if (/^https?:\/\//i.test(filename)) {
                            srcValue = filename;
                        } else {
                            const folder = col.folderPath
                                ? col.folderPath.replace(/\/$/, "") + "/"
                                : "";
                            srcValue = `${backendUrl}/storage/${folder}${filename}`;
                        }
                    }
                }

                // 5) Render <img> atau fallback “–”
                if (srcValue) {
                    const img = document.createElement("img");
                    img.src = srcValue;
                    img.alt = col.altField
                        ? item[col.altField] || col.label
                        : col.label;
                    img.style.minWidth = "192px";
                    img.style.minHeight = "128px";
                    img.style.maxWidth = "100%"; // Ensure the image fits within the cell
                    img.style.height = "auto"; // Maintain aspect ratio
                    td.style.width = "200px"; // Set a fixed width for the table cell
                    td.style.textAlign = "center"; // Center align the content
                    td.appendChild(img);
                } else {
                    td.textContent = "–";
                }

                tr.append(td);
                return;
            } else {
                if (col.type === "toggle") {
                    td.innerHTML = "";
                    td.classList.add("text-center");

                    const id = item[window.tableConfig.idKey];
                    const raw = item[col.key];
                    const isOn =
                        raw === true ||
                        raw === "Enabled" ||
                        raw === "On" ||
                        raw === 1;
                    const checked = isOn ? "checked" : "";

                    // MARKUP BOOTSTRAP SWITCH
                    td.innerHTML = `
                      <div class="form-check form-switch">
                        <input 
                          class="form-check-input status-toggle" 
                          type="checkbox" 
                          id="switch-${id}" 
                          data-id="${id}" 
                          ${checked}
                        >
                      </div>
                    `;

                    tr.append(td);
                    return;
                } else {
                    let value = col.key.includes(".")
                        ? getNestedValue(item, col.key)
                        : item[col.key];

                    let displayValue;

                    if (
                        typeof value === "number" ||
                        (!isNaN(value) &&
                            value !== "" &&
                            value !== null &&
                            typeof value !== "object" &&
                            typeof value !== "boolean")
                    ) {
                        td.classList.add("text-center");
                    }

                    if (col.key === "coupon_value") {
                        const raw = parseFloat(value) || 0;
                        if (item.coupon_type === "Percentage") {
                            const persen = `${raw} %`;
                            displayValue = getStatusBadge(persen);
                        } else if (item.coupon_type === "Nominal") {
                            const nominal = `$ ${raw}`;
                            displayValue = getStatusBadge(nominal);
                        } else {
                            displayValue = raw;
                        }
                    } else if (col.key === "percentage") {
                        const rawData = parseFloat(value) || 0;
                        const percentage = `${rawData} %`;
                        displayValue = percentage;
                    } else if (col.key === "coupon_quota") {
                        const max = item.coupon_max_usage;
                        const used = item.coupon_usage;

                        if (max === null || max === undefined) {
                            displayValue = "Tidak terbatas";
                        } else {
                            displayValue = Math.max(max - used);
                        }
                    } else if (col.key === "coupon_valid_from") {
                        const from = formatDateEng(item.coupon_valid_from);
                        const until = item.coupon_valid_until
                            ? formatDateEng(item.coupon_valid_until)
                            : "Tidak terbatas";
                        displayValue = from
                            ? `${from} - ${until}`
                            : "Tidak terbatas";
                    } else if (col.key === "season_date_start") {
                        const startDate = formatDateEng(item.season_date_start);
                        const endDate = formatDateEng(item.season_date_end);
                        displayValue = `${startDate} - ${endDate}`;
                    } else if (col.key === "coupon_status") {
                        displayValue = getStatusBadge(item.coupon_status);
                    } else if (col.key === "status") {
                        displayValue = getStatusBadge(item.status);
                    } else if (col.key === "price_adult_low_season" || col.key === "total_revenue" || col.key === "open_trip_revenue" || col.key === "private_trip_revenue" || col.key === "solo_trip_revenue") {
                        displayValue = getFormatCurrency(value);
                        td.style.fontWeight = "bold";
                    } else if (col.key === "created_at") {
                        displayValue = formatDateEng(item.created_at);
                    } else if (col.key === "packages.package_category") {
                        displayValue = getStatusBadge(item.package_category);
                    } else if (col.key === "booking_date") {
                        displayValue = formatDateEng(item.booking_date);
                    } else if (col.key === "seasons.season_name") {
                        displayValue = item.season_name
                            ? item.season_name
                            : "Low Season";
                    } else if (col.key === "rating") {
                        const rating = item.rating;
                        displayValue = `${rating} ⭐`;
                    } else {
                        displayValue =
                            value !== undefined && value !== null ? value : "–";
                    }
                    if (
                        col.key === "coupon_status" ||
                        col.key === "status" ||
                        col.key === "packages.package_category" ||
                        col.key === "coupon_value"
                    ) {
                        td.innerHTML = displayValue;
                    } else {
                        td.innerText = displayValue;
                    }
                    if (
                        col.key === "description" ||
                        col.key === "policy_text" ||
                        col.key.endsWith("_description")
                    ) {
                        const tempDiv = document.createElement("div");
                        tempDiv.innerHTML = value;
                        const textContent =
                            tempDiv.textContent || tempDiv.innerText;
                        td.textContent =
                            textContent.slice(0, 50) +
                            (textContent.length > 50 ? "..." : "");
                    }
                    if (
                        col.key === "information_type_name" &&
                        window.tableConfig.page === "informations"
                    ) {
                        const typeNames = [];
                        if (Array.isArray(item.types)) {
                            item.types.forEach((type) => {
                                if (type.information_type_name) {
                                    typeNames.push(type.information_type_name);
                                }
                            });
                        }
                        td.textContent = typeNames.join(", ");
                    }
                }
            }
            tr.append(td);
        });

        // Actions
        if (
            window.tableConfig.actions.detail ||
            window.tableConfig.actions.edit ||
            window.tableConfig.actions.delete
        ) {
            const td = document.createElement("td");
            td.classList.add("text-center");
            const ul = document.createElement("ul");
            ul.classList.add(
                "list-unstyled",
                "d-flex",
                "justify-content-center",
                "mb-0"
            );

            // Detail
            if (window.tableConfig.actions.detail) {
                const li = document.createElement("li");
                li.classList.add("me-2");
                const a = document.createElement("a");
                if (window.tableConfig.actions.detail_type === "page") {
                    a.href = `${window.location.origin}/admin/${
                        window.tableConfig.page
                    }/detail/${item[window.tableConfig.idKey]}`;
                } else if (window.tableConfig.actions.detail_type === "modal") {
                    if (window.tableConfig.page === "coupons") {
                        a.href = "#";
                        a.onclick = () =>
                            showDetailCouponModal(
                                item[window.tableConfig.idKey]
                            );
                    } else if (window.tableConfig.page === "faqs") {
                        a.href = "#";
                        a.onclick = () =>
                            showDetailFaq(
                                item[window.tableConfig.idKey]
                            );
                    } else if (window.tableConfig.page === "seasons") {
                        a.href = "#";
                        a.onclick = () =>
                            showDetailSeasonModal(
                                item[window.tableConfig.idKey]
                            );
                    } else if (window.tableConfig.page === "carousels") {
                        a.href = "#";
                        a.onclick = () =>
                            showCarouselPreview(
                                item[window.tableConfig.idKey]
                            );
                    } else if (window.tableConfig.page === "information-types") {
                        a.href = "#";
                        a.onclick = () =>
                            showDetailInformationType(
                                item[window.tableConfig.idKey]
                            );
                    }
                }
                a.innerHTML = `<i data-feather="eye" style="color: blue; opacity: 0.6;"></i>`;
                li.append(a);
                ul.append(li);
            }

            // Edit
            if (window.tableConfig.actions.edit) {
                const li = document.createElement("li");
                li.classList.add("me-2");
                const a = document.createElement("a");

                if (window.tableConfig.actions.edit_type === "page") {
                    a.href = `${window.location.origin}/admin/${
                        window.tableConfig.page
                    }/edit/${item[window.tableConfig.idKey]}`;
                } else if (window.tableConfig.actions.edit_type === "modal") {
                    if (window.tableConfig.page === "information-types") {
                        a.href = "#";
                        a.onclick = () =>
                            editInformationType(item[window.tableConfig.idKey]);
                    } else if (
                        window.tableConfig.page ===
                        "additional-service-categories"
                    ) {
                        a.href = "#";
                        a.onclick = () =>
                            editAdditionalServiceCategory(
                                item[window.tableConfig.idKey]
                            );
                    } else if (window.tableConfig.page === "seasons") {
                        a.href = "#";
                        a.onclick = () =>
                            editSeason(item[window.tableConfig.idKey]);
                    } else if (
                        window.tableConfig.page === "preview-destinations"
                    ) {
                        a.href = "#";
                        a.onclick = () =>
                            editDestinationPreview(
                                item[window.tableConfig.idKey]
                            );
                    }
                } else {
                    a.href = `${window.location.origin}/admin/${
                        window.tableConfig.page
                    }/edit/${item[window.tableConfig.idKey]}`;
                }

                a.innerHTML = `<i data-feather="edit" style="color: orange; opacity: 0.6;"></i>`;
                li.append(a);
                ul.append(li);
            }

            // Delete
            if (window.tableConfig.actions.delete) {
                const li = document.createElement("li");
                const a = document.createElement("a");
                a.href = "#";
                a.dataset.id = item[window.tableConfig.idKey];
                a.innerHTML = `<i data-feather="trash"></i>`;
                a.onclick = (ev) => {
                    ev.preventDefault();
                    Swal.fire({
                        title: "Apakah Anda yakin?",
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Ya, hapus!",
                    }).then((res) => {
                        if (res.isConfirmed) {
                            fetch(`${window.tableConfig.url}/${a.dataset.id}`, {
                                method: "DELETE",
                                headers: {
                                    Authorization: `Bearer ${sessionStorage.getItem(
                                        "token"
                                    )}`,
                                },
                            })
                                .then((r) =>
                                    r.status === 204
                                        ? { success: true }
                                        : r.json()
                                )
                                .then((r) => {
                                    if (r.success) {
                                        Swal.fire(
                                            "Terhapus!",
                                            "Data telah dihapus.",
                                            "success"
                                        );
                                        fetchData(currentPage);
                                    } else {
                                        Swal.fire(
                                            "Error!",
                                            "Gagal menghapus data.",
                                            "error"
                                        );
                                    }
                                });
                        }
                    });
                };
                li.append(a);
                ul.append(li);
            }

            td.append(ul);
            tr.append(td);
        }

        tbody.append(tr);
    });

    feather.replace();
    updateColumnVisibilityByReviewType();

    document.querySelectorAll(".status-toggle").forEach((input) => {
        input.addEventListener("change", async function () {
            const id = this.dataset.id;
            const td = this.closest("td");
            const dataKey = td.getAttribute("data-keyPayload");
            const newOn = this.checked;
            const payload = { [dataKey]: newOn ? "Enabled" : "Disabled" };
            const url = `${window.tableConfig.url}/${id}`;

            try {
                const res = await fetch(url, {
                    method: "PATCH",
                    headers: {
                        Accept: "application/json",
                        "Content-Type": "application/json",
                        Authorization: `Bearer ${sessionStorage.getItem(
                            "token"
                        )}`,
                    },
                    body: JSON.stringify(payload),
                });

                const json = await res.json();
                if (json.success === false) {
                    throw new Error(json.message || "Unknown error");
                }

                Swal.fire("Berhasil", "Status berhasil diperbarui", "success");
                fetchData(window.currentPage);
            } catch (err) {
                console.error("Update error:", err);
                this.checked = !newOn;
                Swal.fire("Gagal", err.message, "error");
            }
        });
    });
}

// PREVIEW PACKAGES & INFORMATIONS
const previewForm = document.getElementById("preview-form");
if (previewForm) {
    // Helper to update hidden inputs and counter
    function updateSelectedIdsInput() {
        const ids = Array.isArray(window.selectedIds) ? window.selectedIds : [];
        // Remove all previous dynamic inputs
        previewForm
            .querySelectorAll(
                'input[name^="package_ids["],input[name^="information_ids["],input[name="package_ids[]"],input[name="information_ids[]"]'
            )
            .forEach((el) => el.remove());
        // Add indexed hidden inputs for each id
        ids.forEach((id, idx) => {
            if (document.getElementById("package_ids[]")) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = `package_ids[]`;
                input.value = id;
                previewForm.appendChild(input);
            }
            if (document.getElementById("information_ids[]")) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = `information_ids[]`;
                input.value = id;
                previewForm.appendChild(input);
            }
        });
        const countSpan = document.getElementById("selected-count");
        // if (countSpan) {
        //     // Default: count selected in UI
        //     countSpan.textContent = ids.length;
        // }

        // Fetch count from database (preview API) and update countSpan
        // Only run if previewForm.action exists and countSpan exists
        if (countSpan && previewForm && previewForm.action) {
            fetch(previewForm.action, {
                method: "GET",
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    Accept: "application/json",
                },
            })
                .then((res) => res.json())
                .then((data) => {
                    if (
                        data &&
                        Array.isArray(data.data) &&
                        data.data.length > 0 &&
                        Array.isArray(data.data[0].package_ids)
                    ) {
                        countSpan.textContent = data.data[0].package_ids.length;
                    } else if (
                        data &&
                        Array.isArray(data.data) &&
                        data.data.length > 0 &&
                        Array.isArray(data.data[0].information_ids)
                    ) {
                        countSpan.textContent =
                            data.data[0].information_ids.length;
                    }
                })
                .catch(() => {
                    // fallback: do nothing, keep UI count
                });
        }
    }

    updateSelectedIdsInput();
    document.addEventListener("change", (e) => {
        if (e.target.classList.contains("row-checkbox"))
            updateSelectedIdsInput();
    });

    previewForm.addEventListener("submit", async function (e) {
        e.preventDefault();
        // Collect all ids
        const ids = Array.from(
            previewForm.querySelectorAll(
                'input[name="package_ids[]"],input[name="information_ids[]"]'
            )
        )
            .map((input) => input.value)
            .filter(Boolean);

        if (ids.length === 0)
            return Swal.fire("Pilih minimal 1 item!", "", "warning");
        if (ids.length > 10)
            return Swal.fire(
                "Maksimal 10 item yang bisa dipilih!",
                "",
                "warning"
            );

        const btn = document.getElementById("upload-btn");
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm"></span> Mengunggah...`;

        try {
            // Fetch preview IDs from API before submit
            const previewRes = await fetch(previewForm.action, {
                method: "GET",
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    Accept: "application/json",
                },
            });
            const previewData = await previewRes.json();

            // Handle preview ID inputs
            if (
                previewData &&
                Array.isArray(previewData.data) &&
                previewData.data.length > 0
            ) {
                const firstData = previewData.data[0];

                if (firstData.preview_package_id !== undefined) {
                    let input = document.getElementById("preview_package_id");
                    if (!input) {
                        input = document.createElement("input");
                        input.type = "hidden";
                        input.name = "preview_package_id";
                        input.id = "preview_package_id";
                        previewForm.appendChild(input);
                    }
                    input.value = firstData.preview_package_id;
                }

                if (firstData.preview_information_id !== undefined) {
                    let input = document.getElementById(
                        "preview_information_id"
                    );
                    if (!input) {
                        input = document.createElement("input");
                        input.type = "hidden";
                        input.name = "preview_information_id";
                        input.id = "preview_information_id";
                        previewForm.appendChild(input);
                    }
                    input.value = firstData.preview_information_id;
                }

                console.log("Preview data[0]:", firstData);
            }

            const formData = new FormData(previewForm);

            // Debug log all form values
            for (let pair of formData.entries()) {
                console.log(pair[0] + ": " + pair[1]);
            }

            const res = await fetch(previewForm.action, {
                method: "POST",
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    "X-CSRF-TOKEN": document.querySelector(
                        'input[name="_token"]'
                    )?.value,
                    Accept: "application/json",
                },
                body: formData,
            });

            const json = await res.json();
            if (res.ok) {
                Swal.fire(
                    "Berhasil!",
                    json.message || "Data berhasil diunggah.",
                    "success"
                );
                window.selectedIds = [];
                updateSelectedIdsInput();
                fetchData(window.currentPage);
            } else {
                Swal.fire(
                    "Gagal",
                    json.message || "Terjadi kesalahan.",
                    "error"
                );
            }
        } catch (err) {
            console.error("Network error:", err);
            Swal.fire("Gagal", "Terjadi kesalahan jaringan.", "error");
        } finally {
            btn.disabled = false;
            btn.innerHTML = `<i class="link-icon" data-feather="upload"></i> Unggah`;
            if (typeof feather !== "undefined") feather.replace();
        }
    });
}

function renderGalleryData(items) {
    console.log("Rendering gallery data:", items);
    window.backendUrl = "{{ config('app.backendUrl') }}";
    const galleryContainer = document.getElementById("galleryContainer");
    if (!galleryContainer) {
        console.error("Gallery container not found.");
        return;
    }
    galleryContainer.innerHTML = "";

    if (!items.length) {
        galleryContainer.innerHTML = `<p class="text-center text-muted">Data tidak ditemukan</p>`;
        return;
    }

    items.forEach((item) => {
        const cardCol = document.createElement("div");
        cardCol.classList.add("col-md-3", "mb-4");

        const backendUrls = window.tableConfig.columns
            .filter((column) => column.backendUrl) // Hanya elemen dengan backendUrl
            .map((column) => column.backendUrl);

        console.log("Filtered Backend URLs:", backendUrls);

        const imgSrc =
            item.images && item.images.length
                ? `${backendUrls}/storage/${item.images[0].image_path}`
                : `${backendUrls}/storage/gallery/image/default-image.png`;

        // const imgSrc =
        //     item.images && item.images.length
        //         ? `${window.imageApi}/storage/${item.images[0].image_path}`
        //         : `${window.imageApi}/storage/gallery/image/default-image.png`;

        // Preview handler: show image or video in modal when image is clicked
        function showGalleryPreview(item) {
            // Create overlay
            const overlay = document.createElement("div");
            overlay.style.position = "fixed";
            overlay.style.top = "0";
            overlay.style.left = "0";
            overlay.style.width = "100vw";
            overlay.style.height = "100vh";
            overlay.style.background = "rgba(0,0,0,0.7)";
            overlay.style.display = "flex";
            overlay.style.alignItems = "center";
            overlay.style.justifyContent = "center";
            overlay.style.zIndex = "9999";

            // Modal content (bigger size)
            const modal = document.createElement("div");
            modal.style.background = "#fff";
            modal.style.borderRadius = "8px";
            modal.style.maxWidth = "700px";
            modal.style.maxHeight = "80vh";
            modal.style.overflow = "hidden";
            modal.style.position = "relative";
            modal.style.boxShadow = "0 2px 16px rgba(0,0,0,0.2)";
            modal.style.padding = "16px";
            modal.style.display = "flex";
            modal.style.flexDirection = "column";
            modal.style.alignItems = "center";
            modal.style.justifyContent = "center";

            // Header: Detail Galery (left) + close button (right)
            const header = document.createElement("div");
            header.style.display = "flex";
            header.style.justifyContent = "space-between";
            header.style.alignItems = "center";
            header.style.width = "100%";
            header.style.marginBottom = "0px";
            header.style.minHeight = "32px";

            // Title
            const title = document.createElement("div");
            title.textContent = "Detail Galery";
            title.style.fontWeight = "bold";
            title.style.fontSize = "1.1rem";
            title.style.color = "#003DA6";
            title.style.paddingLeft = "2px";

            // Close button
            const closeBtn = document.createElement("button");
            closeBtn.innerHTML = `
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#003DA6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/>
            <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
            `;
            closeBtn.style.width = "32px";
            closeBtn.style.height = "32px";
            closeBtn.style.background = "transparent";
            closeBtn.style.border = "none";
            closeBtn.style.cursor = "pointer";
            closeBtn.style.display = "flex";
            closeBtn.style.alignItems = "center";
            closeBtn.style.justifyContent = "center";
            closeBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
            });

            header.appendChild(title);
            header.appendChild(closeBtn);

            // Prepare media array (images + video)
            let backendUrl = "";
            const colWithBackendUrl = window.tableConfig.columns.find(
                (col) => typeof col.backendUrl === "string" && col.backendUrl
            );
            if (colWithBackendUrl) {
                backendUrl = colWithBackendUrl.backendUrl;
            } else if (typeof window.backendUrl === "string") {
                backendUrl = window.backendUrl;
            }
            let media = [];

            // Add images
            if (
                item.images &&
                Array.isArray(item.images) &&
                item.images.length
            ) {
                media = media.concat(
                    item.images.map((img) => ({
                        type: "image",
                        src: /^https?:\/\//i.test(img.image_path)
                            ? img.image_path
                            : `${backendUrl}/storage/${img.image_path}`,
                    }))
                );
            }

            // Add video (gallery_video)
            if (item.gallery_video) {
                media.push({
                    type: "video",
                    src: /^https?:\/\//i.test(item.gallery_video)
                        ? item.gallery_video
                        : `${backendUrl}/storage/${item.gallery_video}`,
                });
            }

            // If no media, fallback to default image
            if (media.length === 0) {
                media.push({
                    type: "image",
                    src: `${backendUrl}/storage/gallery/image/default-image.png`,
                });
            }

            let currentIndex = 0;

            // Media container (bigger)
            const mediaContainer = document.createElement("div");
            mediaContainer.style.display = "flex";
            mediaContainer.style.alignItems = "center";
            mediaContainer.style.justifyContent = "center";
            mediaContainer.style.width = "600px";
            mediaContainer.style.height = "400px";
            mediaContainer.style.position = "relative";

            // Navigation buttons
            const prevBtn = document.createElement("button");
            prevBtn.innerHTML = `
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            `;
            prevBtn.style.position = "absolute";
            prevBtn.style.left = "0";
            prevBtn.style.top = "50%";
            prevBtn.style.transform = "translateY(-50%)";
            prevBtn.style.background = "#003DA6";
            prevBtn.style.color = "#fff";
            prevBtn.style.border = "none";
            prevBtn.style.fontSize = "1.5rem";
            prevBtn.style.width = "40px";
            prevBtn.style.height = "40px";
            prevBtn.style.padding = "0";
            prevBtn.style.cursor = "pointer";
            prevBtn.style.borderRadius = "50%";
            prevBtn.style.zIndex = "2";
            prevBtn.style.display = "flex";
            prevBtn.style.alignItems = "center";
            prevBtn.style.justifyContent = "center";

            const nextBtn = document.createElement("button");
            nextBtn.innerHTML = `
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
            `;
            nextBtn.style.position = "absolute";
            nextBtn.style.right = "0";
            nextBtn.style.top = "50%";
            nextBtn.style.transform = "translateY(-50%)";
            nextBtn.style.background = "#003DA6";
            nextBtn.style.color = "#fff";
            nextBtn.style.border = "none";
            nextBtn.style.fontSize = "1.5rem";
            nextBtn.style.width = "40px";
            nextBtn.style.height = "40px";
            nextBtn.style.padding = "0";
            nextBtn.style.cursor = "pointer";
            nextBtn.style.borderRadius = "50%";
            nextBtn.style.zIndex = "2";
            nextBtn.style.display = "flex";
            nextBtn.style.alignItems = "center";
            nextBtn.style.justifyContent = "center";

            // Indicator
            const indicator = document.createElement("div");
            indicator.style.textAlign = "center";
            indicator.style.marginTop = "8px";
            indicator.style.fontSize = "0.95rem";
            indicator.style.color = "#666";

            // Render media function
            function renderMedia(idx) {
                mediaContainer.innerHTML = "";
                let el;
                if (media[idx].type === "image") {
                    el = document.createElement("img");
                    el.src = media[idx].src;
                    el.alt = "Gallery Image";
                    el.style.maxWidth = "600px";
                    el.style.maxHeight = "400px";
                    el.style.borderRadius = "8px";
                    el.style.display = "block";
                    el.style.margin = "12px";
                } else if (media[idx].type === "video") {
                    el = document.createElement("video");
                    el.controls = true;
                    el.style.maxWidth = "600px";
                    el.style.maxHeight = "400px";
                    el.style.borderRadius = "8px";
                    el.style.display = "block";
                    el.style.margin = "auto";
                    const source = document.createElement("source");
                    source.src = media[idx].src;
                    source.type = "video/mp4";
                    el.appendChild(source);
                    el.innerHTML +=
                        "Your browser does not support the video tag.";
                }
                mediaContainer.appendChild(el);

                // Show/hide navigation
                if (media.length > 1) {
                    mediaContainer.appendChild(prevBtn);
                    mediaContainer.appendChild(nextBtn);
                }
                indicator.textContent = `${idx + 1} / ${media.length}`;
            }

            prevBtn.onclick = function (e) {
                e.stopPropagation();
                currentIndex = (currentIndex - 1 + media.length) % media.length;
                renderMedia(currentIndex);
            };
            nextBtn.onclick = function (e) {
                e.stopPropagation();
                currentIndex = (currentIndex + 1) % media.length;
                renderMedia(currentIndex);
            };

            // Initial render
            renderMedia(currentIndex);

            // Close on overlay click
            overlay.addEventListener("click", (e) => {
                if (e.target === overlay) {
                    if (overlay.parentNode)
                        overlay.parentNode.removeChild(overlay);
                }
            });

            // Destination info: name left, city/province right, one row
            const infoDiv = document.createElement("div");
            infoDiv.style.marginTop = "12px";
            infoDiv.style.display = "flex";
            infoDiv.style.justifyContent = "space-between";
            infoDiv.style.alignItems = "center";
            infoDiv.style.width = "100%";
            infoDiv.innerHTML = `
            <div style="font-size: 1.1rem; font-weight: bold; color: #003EA6; text-align: left;">
                ${
                    item.destinations?.destination_name ||
                    item.destination_name ||
                    "-"
                }
            </div>
            <div style="font-size: 0.97rem; color: #e15923; text-align: right;">
                ${item.destinations?.city_name || "-"}, ${
                item.destinations?.province_name || "-"
            }
            </div>
            `;

            // Append header, media, info, and indicator (info above indicator)
            modal.appendChild(header);
            modal.appendChild(mediaContainer);
            modal.appendChild(infoDiv);
            if (media.length > 1) modal.appendChild(indicator);

            overlay.appendChild(modal);
            document.body.appendChild(overlay);
        }

        const cardContent = `
        <div class="card h-60 position-relative" style="padding: 12px; overflow: hidden;">
            <div class="card-img-top position-relative">
            <img src="${imgSrc}" alt="${item.destination_id || "Gallery"}" 
                class="img-fluid gallery-preview-trigger" 
                style="height: 200px; object-fit: cover; width: 100%; border-radius: 8px; cursor: pointer;">
            
            <div class="dropdown position-absolute top-0 end-0 m-2" style="z-index: 10;">
                <button class="btn bg-white" type="button" id="dropdownMenuButton${
                    item.gallery_id
                }" 
                data-bs-toggle="dropdown" aria-expanded="false" 
                style="border-radius: 3px; padding: 3px">
                <i class="icon-lg text-muted" data-feather="more-horizontal"></i>
                </button>
                <ul class="dropdown-menu" style="z-index: 1000; max-width: 140px; min-width: 110px;" 
                aria-labelledby="dropdownMenuButton${item.gallery_id}">
                
                <li>
                    <a href="/admin/galleries/edit/${item.gallery_id}" 
                       class="dropdown-item d-flex align-items-center" 
                       style="color: #003ea6;">
                    <i data-feather="edit-2" style="stroke: #003ea6" class="icon-sm me-2"></i> 
                    <span>Edit</span>
                    </a>
                </li>
                <li>
                    <a href="#" 
                       class="dropdown-item d-flex align-items-center text-danger delete-gallery-btn" 
                       data-gallery-id="${item.gallery_id}">
                    <i data-feather="trash" style="stroke: red" class="icon-sm me-2"></i> 
                    <span>Hapus</span>
                    </a>
                </li>
                </ul>
            </div>
            </div>
        
            <div class="card-body" style="padding: 12px;">
            <p class="card-text" style="font-size:20px; color: #003EA6">
                <strong>${item.destinations.destination_name || "N/A"}</strong>
            </p>
            <p class="card-text" style="font-size:14px; color: #e15923">
                <strong>${item.destinations.city_name}, ${
            item.destinations.province_name
        }</strong>
            </p>
            </div>
        </div>
        `;

        // Attach preview handler after card is rendered
        setTimeout(() => {
            const imgEl = cardCol.querySelector(".gallery-preview-trigger");
            if (imgEl) {
                imgEl.addEventListener("click", () => showGalleryPreview(item));
            }
        }, 0);

        document.addEventListener("click", function (e) {
            const target = e.target.closest(".delete-gallery-btn");
            if (target) {
                e.preventDefault();
                const galleryId = target.dataset.galleryId;
                deleteGallery(galleryId);
            }
        });

        function deleteGallery(galleryId) {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Galeri yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal",
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`${window.tableConfig.url}/${galleryId}`, {
                        method: "DELETE",
                        headers: {
                            Authorization: `Bearer ${sessionStorage.getItem(
                                "token"
                            )}`,
                        },
                    })
                        .then((response) => {
                            if (response.ok) {
                                Swal.fire(
                                    "Terhapus!",
                                    "Galeri berhasil dihapus.",
                                    "success"
                                );
                                fetchData(window.currentPage); // reload list
                            } else {
                                Swal.fire(
                                    "Gagal!",
                                    "Gagal menghapus galeri.",
                                    "error"
                                );
                            }
                        })
                        .catch((error) => {
                            console.error("Error deleting gallery:", error);
                            Swal.fire(
                                "Error!",
                                "Terjadi kesalahan saat menghapus galeri.",
                                "error"
                            );
                        });
                }
            });
        }

        cardCol.innerHTML = cardContent;
        galleryContainer.appendChild(cardCol);
    });

    // Initialize Feather icons
    if (typeof feather !== "undefined") {
        feather.replace();
    }
}

function updatePagination() {
    const ul = document.querySelector(".dataTables_paginate ul.pagination");
    ul.innerHTML = "";

    const totalPages = Math.ceil(totalCount / perPage);
    const h = totalPages;
    if (totalPages <= 1) {
        ul.innerHTML = "";
        return;
    }

    // pembuat tombol page/ellipsis
    const mk = (p, txt, disabled = false, active = false) => {
        const li = document.createElement("li");
        li.className = `paginate_button page-item${active ? " active" : ""}${
            disabled ? " disabled" : ""
        }`;
        const span = document.createElement("span");
        span.className = "page-link";
        span.innerText = txt || p;
        if (!disabled && !active) {
            span.style.cursor = "pointer";
            span.onclick = (e) => {
                e.preventDefault();
                fetchData(p);
            };
        }
        li.append(span);
        return li;
    };

    // tombol Sebelum
    ul.append(mk(currentPage - 1, "Sebelum", currentPage === 1));

    // selalu tampilkan page 1 jika totalPages > 1
    if (totalPages > 1 || currentPage === 1) {
        ul.append(mk(1, null, false, currentPage === 1));
    }

    // jika jumlah halaman kecil, tampilkan semua
    if (h <= 5) {
        for (let i = 2; i <= h - 1; i++) {
            ul.append(mk(i, null, false, i === currentPage));
        }
    } else {
        if (currentPage <= 3) {
            // blok 2..5, lalu ellipsis ke 6
            for (let i = 2; i <= 3; i++) {
                ul.append(mk(i, null, false, i === currentPage));
            }
            ul.append(mk(4, "…"));
        } else if (currentPage >= h - 2) {
            // ellipsis ke h-5, blok h-4..h-1
            ul.append(mk(h - 3, "…"));
            for (let i = h - 2; i <= h - 1; i++) {
                ul.append(mk(i, null, false, i === currentPage));
            }
        } else {
            // tengah: ellipsis ke currentPage-2, blok ±2, ellipsis ke currentPage+3
            ul.append(mk(currentPage - 1, "…"));
            for (let i = currentPage - 1; i <= currentPage + 1; i++) {
                ul.append(mk(i, null, false, i === currentPage));
            }
            ul.append(mk(currentPage + 2, "…"));
        }
    }

    // selalu tampilkan halaman terakhir h jika totalPages > 1
    if (totalPages > 1) {
        ul.append(mk(h, null, false, currentPage === h));
    }

    // tombol Selanjutnya
    ul.append(mk(currentPage + 1, "Selanjutnya", currentPage === h));
}

function updateInfoCount() {
    const info = document.querySelector(".info-count");
    if (info) info.textContent = `dari ${totalCount}`;
}

// MODAL EDIT INFORMASI TIPE
function editInformationType(id) {
    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Create modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    // Modal content HTML
    modalContent.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0">Tambah Informasi Tipe</h5>
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>
            <form id="editTypeForm">
                <div class="mb-3">
                    <label for="information_type_name" class="form-label">Nama Tipe<span style="color: red"> *</span></label>
                    <input type="text" class="form-control" name="information_type_name" id="information_type_name" placeholder="Loading..." required>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">Simpan</button>
                </div>
            </form>
        `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Fetch existing category data
    fetch(`${window.tableConfig.url}/${id}`, {
        method: "GET",
        headers: {
            Authorization: "Bearer " + sessionStorage.getItem("token"),
            Accept: "application/json",
        },
    })
        .then((response) => response.json())
        .then((data) => {
            console.log("Fetched data:", data.data.information_type_name);
            const typeNameInput = document.getElementById(
                "information_type_name"
            );
            typeNameInput.value = data.data.information_type_name || "";
        })
        .catch((error) => {
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Gagal memuat data kategori: " + error.message,
            });
        });

    // Handle form submission
    const form = modalContent.querySelector("#editTypeForm");
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const typeName = document.getElementById("information_type_name").value;

        try {
            const response = await fetch(`${window.tableConfig.url}/${id}`, {
                method: "POST",
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-HTTP-Method-Override": "PUT",
                },
                body: JSON.stringify({
                    information_type_name: typeName,
                }),
            });

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Kategori berhasil diperbarui!",
                }).then(() => {
                    document.body.removeChild(modalOverlay);
                    // Optionally, refresh the table or perform other actions
                    location.reload();
                });
            } else {
                const error = await response.json();
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text:
                        "Gagal memperbarui kategori: " +
                        (error.message || "Terjadi kesalahan."),
                });
            }
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Gagal memperbarui kategori: " + error.message,
            });
        }
    });
}

// MODAL ADDITIONAL SERVICE CATEGORY
function editAdditionalServiceCategory(id) {
    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Create modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    // Modal content HTML
    modalContent.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0">Edit Kategori Additional</h5>
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>
            <form id="editTypeForm">
                <div class="mb-3">
                    <label for="information_type_name" class="form-label">Nama Tipe<span style="color: red"> *</span></label>
                    <input type="text" class="form-control" name="additional_service_category_name" id="additional_service_category_name" placeholder="Loading..." required>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">Simpan</button>
                </div>
            </form>
        `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Fetch existing category data
    fetch(`${window.tableConfig.url}/${id}`, {
        method: "GET",
        headers: {
            Authorization: "Bearer " + sessionStorage.getItem("token"),
            Accept: "application/json",
        },
    })
        .then((response) => response.json())
        .then((data) => {
            console.log(
                "Fetched data:",
                data.data.additional_service_category_name
            );
            const typeNameInput = document.getElementById(
                "additional_service_category_name"
            );
            typeNameInput.value =
                data.data.additional_service_category_name || "";
        })
        .catch((error) => {
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Gagal memuat data kategori: " + error.message,
            });
        });

    // Handle form submission
    const form = modalContent.querySelector("#editTypeForm");
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const typeName = document.getElementById(
            "additional_service_category_name"
        ).value;

        try {
            const response = await fetch(`${window.tableConfig.url}/${id}`, {
                method: "POST",
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-HTTP-Method-Override": "PUT",
                },
                body: JSON.stringify({
                    additional_service_category_name: typeName,
                }),
            });

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Kategori berhasil diperbarui!",
                }).then(() => {
                    document.body.removeChild(modalOverlay);
                    // Optionally, refresh the table or perform other actions
                    location.reload();
                });
            } else {
                const error = await response.json();
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text:
                        "Gagal memperbarui kategori: " +
                        (error.message || "Terjadi kesalahan."),
                });
            }
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Gagal memperbarui kategori: " + error.message,
            });
        }
    });
}
// MODAL EDIT SEASON
function editSeason(id) {
    const url = window.tableConfig.url; // e.g. https://.../api/seasons

    // 1) Buat overlay modal
    const overlay = document.createElement("div");
    overlay.classList.add("modal-overlay");
    Object.assign(overlay.style, {
        position: "fixed",
        top: "0",
        left: "0",
        width: "100%",
        height: "100%",
        backgroundColor: "rgba(0,0,0,0.5)",
        display: "flex",
        justifyContent: "center",
        alignItems: "center",
        zIndex: "1000",
    });

    // 2) Buat konten modal
    const modal = document.createElement("div");
    modal.classList.add("modal-content");
    Object.assign(modal.style, {
        backgroundColor: "#fff",
        borderRadius: "8px",
        padding: "20px",
        width: "400px",
        maxWidth: "90%",
        boxShadow: "0 2px 10px rgba(0,0,0,0.1)",
    });

    // 3) HTML form
    modal.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Edit Season</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <form id="editSeasonForm">
            <div class="mb-3">
                <label for="season_description" class="form-label">
                  Nama Season <span style="color:red">*</span>
                </label>
                <input type="text" class="form-control" id="season_description"
                       name="season_description" required>
            </div>
            <div class="mb-3">
                <label for="season_date_range" class="form-label">
                  Tanggal Mulai &amp; Selesai <span style="color:red">*</span>
                </label>
                <div class="input-group">
                  <input type="text" class="form-control" id="season_date_range"
                         placeholder="Pilih rentang tanggal" readonly required>
                  <span class="input-group-text"><i data-feather="calendar"></i></span>
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">Simpan</button>
            </div>
        </form>
    `;

    // 4) Masukkan modal ke DOM
    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    // 5) Close handlers
    modal.querySelector(".btn-close").addEventListener("click", () => {
        document.body.removeChild(overlay);
    });
    overlay.addEventListener("click", (e) => {
        if (e.target === overlay) document.body.removeChild(overlay);
    });

    // 6) Inisialisasi Feather icons (jika ada)
    if (typeof feather !== "undefined") {
        feather.replace();
    }

    // 7) Inisialisasi flatpickr pada field date-range
    const fp = flatpickr("#season_date_range", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

    // 8) Fetch data season yang ada
    fetch(`${url}/${id}`, {
        headers: {
            Authorization: `Bearer ${sessionStorage.getItem("token")}`,
            Accept: "application/json",
        },
    })
        .then((res) => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
        })
        .then((json) => {
            const s = json.data || json;
            // Isi description
            document.getElementById("season_description").value =
                s.season_description || "";
            // Isi date-range
            if (s.season_date_start && s.season_date_end) {
                fp.setDate([s.season_date_start, s.season_date_end]);
            } else if (s.season_date_start) {
                fp.setDate(s.season_date_start);
            }
        })
        .catch((err) => {
            console.error("Gagal memuat data season:", err);
            Swal.fire("Error", "Gagal memuat data season", "error");
        });

    // 9) Handle form submit untuk edit
    const form = document.getElementById("editSeasonForm");
    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        // Baca nilai form
        const description = form.season_description.value.trim();
        const range = document.getElementById("season_date_range").value;
        if (!range.includes(" to ")) {
            return Swal.fire(
                "Peringatan",
                "Pilih rentang tanggal dengan lengkap",
                "warning"
            );
        }
        const [season_date_start, season_date_end] = range.split(" to ");

        const payload = {
            season_name: "High Season",
            season_description: description,
            season_date_start,
            season_date_end,
        };

        try {
            const res = await fetch(`${url}/${id}`, {
                method: "POST", // menggunakan override untuk PUT
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    Accept: "application/json",
                    "X-HTTP-Method-Override": "PUT",
                },
                body: JSON.stringify(payload),
            });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            Swal.fire("Berhasil", "Season berhasil diperbarui", "success").then(
                () => {
                    document.body.removeChild(overlay);
                    fetchData(window.currentPage);
                }
            );
        } catch (err) {
            console.error("Gagal memperbarui season:", err);
            Swal.fire("Gagal", "Tidak dapat memperbarui season", "error");
        }
    });
}

// FAQ MODAL

function showDetailFaq(id) {
    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Create modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "12px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 15px rgba(0, 0, 0, 0.2)";
    modalContent.style.overflow = "hidden"; // Prevent content overflow
    modalContent.style.border = "1px solid #e0e0e0";
    modalContent.style.padding = "0"; // Remove default padding

    // Show loading state first
    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center p-3">
            <h5 class="m-0" style="font-size: 20px; font-weight: bold;">Detail FAQ</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Fetch FAQ details
    fetch(`${window.tableConfig.url}/${id}`, {
        method: "GET",
        headers: {
            Authorization: `Bearer ${sessionStorage.getItem("token")}`,
            Accept: "application/json",
        },
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.json();
        })
        .then((data) => {
            const faq = data.data;
            const categoryName = faq.faq_category_name || "General";

            // Populate modal with FAQ data as a table structure
            modalContent.innerHTML = `
                <div class="d-flex justify-content-between align-items-center p-3" style="border-bottom: 1px solid #e0e0e0;">
                    <h5 class="m-0" style="font-size: 20px; font-weight: bold;">Detail FAQ</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>

                <div style="padding: 15px;">
                    <div style="border: 1px solid #e15923; border-radius: 8px; overflow: hidden;">
                        <table style="width: 100%; border-collapse: separate; border-spacing: 0; border: none;">
                            <thead>
                                <tr>
                                    <th style="background-color: #e15923; color: white; padding: 12px 20px; text-align: center; font-size: 18px;">
                                        ${categoryName}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding: 20px; border-bottom: 1px solid #ccc;">
                                        <h6 class="fw-bold" style="margin-bottom: 10px;"><strong>Pertanyaan</strong></h6>
                                        <p class="mb-0">${
                                            faq.faq_question ||
                                            "Pertanyaan tidak tersedia"
                                        }</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 20px;">
                                        <h6 class="fw-bold" style="margin-bottom: 10px;"><strong>Jawaban</strong></h6>
                                        <p class="mb-0">${
                                            faq.faq_answer ||
                                            "Jawaban tidak tersedia"
                                        }</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            `;

            // Re-attach close event handler
            modalContent
                .querySelector(".btn-close")
                .addEventListener("click", () => {
                    document.body.removeChild(modalOverlay);
                });
        })
        .catch((error) => {
            modalContent.innerHTML = `
                <div class="d-flex justify-content-between align-items-center p-3">
                    <h5 class="m-0" style="font-size: 20px; font-weight: bold;">Detail FAQ</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="alert alert-danger m-3">
                    Gagal memuat data FAQ. Silakan coba lagi nanti.
                </div>
            `;

            modalContent
                .querySelector(".btn-close")
                .addEventListener("click", () => {
                    document.body.removeChild(modalOverlay);
                });
        });
}

//  COUPON MODAL
function showDetailCouponModal(id) {
    const api = window.tableConfig.url.split("/api/")[0]; // This extracts the base URL without the API endpoint
    console.log("Showing detail modal for ID:", id);

    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Create modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    // Show loading state first
    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Detail Kupon</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Instead of fetching individual coupon, use the existing data from the table
    // or fetch all coupons and filter by ID
    // Fetch package data
    fetch(`${api}/api/coupons/${id}`, {
        method: "GET",
        headers: {
            Authorization: "Bearer " + sessionStorage.getItem("token"),
            Accept: "application/json",
        },
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.json();
        })
        .then((data) => {
            // Find the specific coupon by ID
            let couponData = data;

            // Handle different API response structures
            if (Array.isArray(data.data)) {
                couponData = data.data.find((item) => item.coupon_id === id);
            } else if (data.data && Array.isArray(data.data)) {
                couponData = data.data.find((item) => item.coupon_id === id);
            }

            if (!couponData) {
                throw new Error(
                    `Coupon with ID ${id} not found in the response`
                );
            }

            // Calculate used quota and total quota
            const usedQuota =
                couponData.data.coupon_max_usage - couponData.data.coupon_usage;
            const totalQuota = couponData.data.coupon_max_usage;
            const percentUsed = (usedQuota / totalQuota) * 100;

            // Format validity dates
            let validityPeriod;
            if (couponData.data.coupon_valid_until === null) {
                validityPeriod = "Tidak terbatas";
            } else {
                const startDate = couponData.data.coupon_valid_from
                    ? formatDate(couponData.data.coupon_valid_from)
                    : "";
                const endDate = couponData.data.coupon_valid_until
                    ? formatDate(couponData.data.coupon_valid_until)
                    : "";
                validityPeriod =
                    startDate && endDate ? `${startDate} - ${endDate}` : "";
            }

            // Populate modal with coupon data
            modalContent.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0">Detail Kupon</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                
                <div class="text-center mb-3">
                    <div style="background-color: #FFF5E6; width: 70px; height: 70px; border-radius: 50%; display: inline-flex; justify-content: center; align-items: center; margin-bottom: 10px;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#FFA500" stroke-width="2">
                            <path d="M20 12v10H4V12"></path>
                            <path d="M2 7h20v5H2z"></path>
                            <path d="M12 22V7"></path>
                            <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path>
                            <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path>
                        </svg>
                    </div>
                    <h4>${couponData.data.coupon_name || "PastiHemat"}</h4>
                </div>
                
                <div class="mb-3 row">
                    <div class="col-4 fw-bold">Kode</div>
                    <div class="col-6">${couponData.data.coupon_code}</div>
                    <div class="col-2 text-end">
                        <button class="btn btn-sm btn-link p-0" onclick="copyToClipboard('${
                            couponData.data.coupon_code
                        }')">
                            <i data-feather="copy"></i> Salin
                        </button>
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <div class="col-4 fw-bold">Diskon</div>
                    <div class="col-8">
                        ${
                            couponData.data.coupon_type === "Nominal"
                                ? `$ ${couponData.data.coupon_value}`
                                : couponData.data.coupon_type === "Percentage"
                                ? `${couponData.data.coupon_value}%`
                                : couponData.data.coupon_value
                        }
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <div class="col-4 fw-bold">Masa Berlaku</div>
                    <div class="col-8">${validityPeriod}</div>
                </div>
                
                <div class="mb-3 row">
                    <div class="col-4 fw-bold">Status</div>
                    <div class="col-8">
                        <span class="badge ${
                            couponData.data.coupon_status === "Aktif"
                                ? "bg-success"
                                : "bg-danger"
                        }">
                            ${couponData.data.coupon_status || "Aktif"}
                        </span>
                    </div>
                </div>
                
                <div class="mb-4 row">
                    <div class="col-4 fw-bold">Kuota Tersisa</div>
                    <div class="col-8">
                        <div class="d-flex align-items-center">
                            ${
                                totalQuota === null
                                    ? "<span>Tidak terbatas</span>"
                                    : `
                                        <div class="progress" style="height: 10px; width: 120px; margin-right: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: ${percentUsed}%" 
                                                aria-valuenow="${usedQuota}" aria-valuemin="0" aria-valuemax="${totalQuota}"></div>
                                        </div>
                                        <span>${usedQuota} / ${totalQuota}</span>
                                    `
                            }
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mb-3">
                    <button class="btn btn-outline-secondary flex-grow-1 me-2" id="editCouponBtn">Edit Kupon</button>
                    <button class="btn btn-danger flex-grow-1" id="deleteCouponBtn">Hapus Kupon</button>
                </div>
                
                <button class="btn btn-outline-secondary w-100" id="closeModalBtn">Tutup</button>
            `;

            // Re-attach close event handlers
            modalContent
                .querySelector(".btn-close")
                .addEventListener("click", () => {
                    document.body.removeChild(modalOverlay);
                });

            modalContent
                .querySelector("#closeModalBtn")
                .addEventListener("click", () => {
                    document.body.removeChild(modalOverlay);
                });

            // Add edit button handler
            modalContent
                .querySelector("#editCouponBtn")
                .addEventListener("click", () => {
                    document.body.removeChild(modalOverlay);
                    window.location.href = `${window.location.origin}/admin/coupons/edit/${id}`;
                });

            // Add delete button handler
            modalContent
                .querySelector("#deleteCouponBtn")
                .addEventListener("click", () => {
                    if (
                        confirm("Apakah Anda yakin ingin menghapus kupon ini?")
                    ) {
                        fetch(`${window.tableConfig.url}/${id}`, {
                        method: "DELETE",
                        headers: {
                            Authorization: `Bearer ${sessionStorage.getItem(
                                "token"
                            )}`,
                            },
                        })
                            .then((response) => {
                            if (response.ok) {
                                Swal.fire(
                                    "Terhapus!",
                                    "Coupon berhasil dihapus.",
                                    "success"
                                );
                                fetchData(window.currentPage); // reload list
                            }
                                document.body.removeChild(modalOverlay);
                                // Refresh the table
                                if (typeof reloadTable === "function") {
                                    reloadTable();
                                } else {
                                    window.location.reload();
                                }
                            })
                            .catch((error) => {
                                console.error("Error deleting coupon:", error);
                                alert("Gagal menghapus kupon");
                            });
                    }
                });

            // Initialize Feather icons if available
            if (typeof feather !== "undefined") {
                feather.replace();
            }
        })
        .catch((error) => {
            // console.error('Error fetching coupon details:', error);
            modalContent.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0">Detail Kupon</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="alert alert-danger">
                    Gagal memuat data kupon. Silakan coba lagi nanti.
                </div>
                <button class="btn btn-outline-secondary w-100" id="closeModalBtn">Tutup</button>
            `;

            modalContent
                .querySelector(".btn-close")
                .addEventListener("click", () => {
                    document.body.removeChild(modalOverlay);
                });

            modalContent
                .querySelector("#closeModalBtn")
                .addEventListener("click", () => {
                    document.body.removeChild(modalOverlay);
                });
        });
}

// MODAL INFORMATION TYPE
function showDetailInformationType(id) {
    // Overlay model
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    //Container konten model
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    //Loading state
    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Detail Tipe Informasi</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="mb-3">
            <h5 class="visually-hidden">Loading...</h5>
        </div>
    `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Handler tombol close
    modalContent.querySelector(".btn-close").addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) document.body.removeChild(modalOverlay);
    });

    // Fetch detail information type
    fetch(`${window.tableConfig.url}/${id}`, {
        method: "GET",
        headers: {
            Authorization: "Bearer " + sessionStorage.getItem("token"),
            Accept: "application/json",
        },
    })
        .then((response) => response.json())
        .then((data) => {
            const typeNama = data.data.information_type_name || "-";
            modalContent.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="m-0">Detail Tipe Informasi</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="">
                    <h5><strong>Nama Tipe</strong>: ${typeNama}</h5>
                </div>
            `;

            // re-attach close
            modalContent.querySelector(".btn-close").addEventListener("click", () => {
                document.body.removeChild(modalOverlay);
            });
        })
        .catch((error) => {
            modalContent.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="m-0">Detail Tipe Informasi</h5>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                </div>
                <div class="mb-3">
                    <h5 style="color: red;">Gagal memuat data: ${error.message}</h5>
                </div>
            `;

            modalContent.querySelector(".btn-close").addEventListener("click", () => {
                document.body.removeChild(modalOverlay);
            });
        });
}

// MODAL DETAIL SEASON
function showDetailSeasonModal(id) {
    const api = window.tableConfig.url.split("/api/")[0]; // base URL
    // Buat overlay modal
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    Object.assign(modalOverlay.style, {
        position: "fixed",
        top: "0",
        left: "0",
        width: "100%",
        height: "100%",
        backgroundColor: "rgba(0,0,0,0.5)",
        display: "flex",
        justifyContent: "center",
        alignItems: "center",
        zIndex: "1000",
    });

    // Kontainer konten modal
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    Object.assign(modalContent.style, {
        backgroundColor: "white",
        borderRadius: "8px",
        padding: "20px",
        width: "400px",
        maxWidth: "90%",
        boxShadow: "0 2px 10px rgba(0,0,0,0.1)",
    });

    // Loading state
    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0">Detail Season</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="text-center py-4">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Handler tombol close
    modalContent.querySelector(".btn-close").addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) document.body.removeChild(modalOverlay);
    });

    // Fetch detail season
    fetch(`${api}/api/seasons/${id}`, {
        headers: { Authorization: `Bearer ${sessionStorage.getItem("token")}` },
    })
        .then((res) => {
            if (!res.ok) throw new Error("Gagal memuat data");
            return res.json();
        })
        .then((data) => {
            const s = data.data || data; // struktur respons
            // Format tanggal mulai & akhir jika ada
            const fmt = (dateStr) =>
                new Date(dateStr).toLocaleDateString("id-ID", {
                    day: "2-digit",
                    month: "long",
                    year: "numeric",
                });
            const dateDisplay = s.season_date_end
                ? `${fmt(s.season_date_start)} – ${fmt(s.season_date_end)}`
                : fmt(s.season_date_start);

            // Bangun HTML detail
            modalContent.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Detail Season</h5>
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>
            <div class="mb-3">
                <strong>Nama:</strong>
                <p>${s.season_description || "-"}</p>
            </div>
            <div class="mb-3">
                <strong>Tanggal:</strong>
                <p>${dateDisplay}</p>
            </div>
            <button class="btn btn-outline-secondary w-100" id="closeSeasonModal">Tutup</button>
        `;
            // re-attach close
            modalContent
                .querySelector(".btn-close")
                .addEventListener("click", () =>
                    document.body.removeChild(modalOverlay)
                );
            modalContent
                .querySelector("#closeSeasonModal")
                .addEventListener("click", () =>
                    document.body.removeChild(modalOverlay)
                );
        })
        .catch((err) => {
            modalContent.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0">Detail Season</h5>
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>
            <div class="alert alert-danger">Gagal memuat data season.</div>
            <button class="btn btn-outline-secondary w-100" id="closeSeasonModal">Tutup</button>
        `;
            modalContent
                .querySelector(".btn-close")
                .addEventListener("click", () =>
                    document.body.removeChild(modalOverlay)
                );
            modalContent
                .querySelector("#closeSeasonModal")
                .addEventListener("click", () =>
                    document.body.removeChild(modalOverlay)
                );
        });
}

function showCarouselPreview(id) {
    // Get base API URL
    const api =
        (window.tableConfig.url && window.tableConfig.url.split("/api/")[0]) ||
        window.backendUrl ||
        "";

    // Fetch carousel detail by ID
    fetch(`${api}/api/carousels/${id}`, {
        method: "GET",
        headers: {
            Authorization: "Bearer " + sessionStorage.getItem("token"),
            Accept: "application/json",
        },
    })
        .then((response) => {
            if (!response.ok) throw new Error("Gagal memuat data carousel");
            return response.json();
        })
        .then((data) => {
            const item = data.data || data;

            // Create overlay
            const overlay = document.createElement("div");
            overlay.style.position = "fixed";
            overlay.style.top = "0";
            overlay.style.left = "0";
            overlay.style.width = "100vw";
            overlay.style.height = "100vh";
            overlay.style.background = "rgba(0,0,0,0.7)";
            overlay.style.display = "flex";
            overlay.style.alignItems = "center";
            overlay.style.justifyContent = "center";
            overlay.style.zIndex = "9999";

            // Modal content (bigger size)
            const modal = document.createElement("div");
            modal.style.background = "#fff";
            modal.style.borderRadius = "8px";
            modal.style.maxWidth = "700px";
            modal.style.maxHeight = "80vh";
            modal.style.overflow = "hidden";
            modal.style.position = "relative";
            modal.style.boxShadow = "0 2px 16px rgba(0,0,0,0.2)";
            modal.style.padding = "16px";
            modal.style.display = "flex";
            modal.style.flexDirection = "column";
            modal.style.alignItems = "center";
            modal.style.justifyContent = "center";

            // Header: Detail Carousel (left) + close button (right)
            const header = document.createElement("div");
            header.style.display = "flex";
            header.style.justifyContent = "space-between";
            header.style.alignItems = "center";
            header.style.width = "100%";
            header.style.marginBottom = "0px";
            header.style.minHeight = "32px";

            // Title
            const title = document.createElement("div");
            title.textContent = "Detail Carousel";
            title.style.fontWeight = "bold";
            title.style.fontSize = "1.1rem";
            title.style.color = "#003DA6";
            title.style.paddingLeft = "2px";

            // Close button
            const closeBtn = document.createElement("button");
            closeBtn.innerHTML = `
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#003DA6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            `;
            closeBtn.style.width = "32px";
            closeBtn.style.height = "32px";
            closeBtn.style.background = "transparent";
            closeBtn.style.border = "none";
            closeBtn.style.cursor = "pointer";
            closeBtn.style.display = "flex";
            closeBtn.style.alignItems = "center";
            closeBtn.style.justifyContent = "center";
            closeBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
            });

            header.appendChild(title);
            header.appendChild(closeBtn);

            // Prepare image source
            const backendUrl =
                (window.tableConfig.columns.find((col) => col.backendUrl) || {})
                    .backendUrl ||
                window.backendUrl ||
                api ||
                "";
            let imageSrc = "";

            // Use carousel_image if available, otherwise fallback to default image
            if (item.carousel_image) {
                imageSrc = /^https?:\/\//i.test(item.carousel_image)
                    ? item.carousel_image
                    : `${backendUrl}/storage/${item.carousel_image}`;
            } else {
                imageSrc = `${backendUrl}/storage/gallery/image/default-image.png`;
            }

            // Media container (bigger)
            const mediaContainer = document.createElement("div");
            mediaContainer.style.display = "flex";
            mediaContainer.style.alignItems = "center";
            mediaContainer.style.justifyContent = "center";
            mediaContainer.style.width = "600px";
            mediaContainer.style.height = "400px";
            mediaContainer.style.position = "relative";
            mediaContainer.style.background = "#000";

            // Render image
            const img = document.createElement("img");
            img.src = imageSrc;
            img.alt = "Carousel Image";
            img.style.maxWidth = "600px";
            img.style.maxHeight = "400px";
            img.style.width = "100%";
            img.style.height = "100%";
            img.style.objectFit = "cover";
            img.style.borderRadius = "8px";
            img.style.display = "block";
            img.style.margin = "0";
            img.style.position = "absolute";
            img.style.top = "0";
            img.style.left = "0";
            img.style.right = "0";
            img.style.bottom = "0";

            // Overlay text container
            const textOverlay = document.createElement("div");
            textOverlay.style.position = "absolute";
            textOverlay.style.top = "0";
            textOverlay.style.left = "0";
            textOverlay.style.width = "100%";
            textOverlay.style.height = "100%";
            textOverlay.style.display = "flex";
            textOverlay.style.flexDirection = "column";
            textOverlay.style.justifyContent = "center";
            textOverlay.style.alignItems = "center";
            textOverlay.style.pointerEvents = "none";
            textOverlay.style.padding = "32px 24px";
            textOverlay.style.background =
                "linear-gradient(to bottom, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.25) 60%, rgba(0,0,0,0.7) 100%)";

            // Title (atas, kecil)
            const overlayTitle = document.createElement("div");
            overlayTitle.textContent = item.carousel_title || "";
            overlayTitle.style.fontSize = "1rem";
            overlayTitle.style.fontWeight = "bold";
            overlayTitle.style.color = "#fff";
            overlayTitle.style.marginBottom = "8px";
            overlayTitle.style.textShadow = "0 2px 8px rgba(0,0,0,0.3)";
            overlayTitle.style.width = "100%";
            overlayTitle.style.textAlign = "center";

            // Subtitle (tengah, besar)
            const overlaySubtitle = document.createElement("div");
            overlaySubtitle.textContent = item.carousel_subtitle || "";
            overlaySubtitle.style.fontSize = "2rem";
            overlaySubtitle.style.fontWeight = "bold";
            overlaySubtitle.style.color = "#fff";
            overlaySubtitle.style.marginBottom = "10px";
            overlaySubtitle.style.textShadow = "0 2px 12px rgba(0,0,0,0.4)";
            overlaySubtitle.style.width = "100%";
            overlaySubtitle.style.textAlign = "center";

            // Description (bawah, kecil)
            const overlayDesc = document.createElement("div");
            // Remove HTML tags before displaying the description
            const desc = item.carousel_description || "";
            overlayDesc.textContent = desc.replace(/<[^>]*>/g, "");
            overlayDesc.style.fontSize = "0.95rem";
            overlayDesc.style.color = "#fff";
            overlayDesc.style.textShadow = "0 1px 6px rgba(0,0,0,0.3)";
            overlayDesc.style.width = "100%";
            overlayDesc.style.textAlign = "center";
            overlayDesc.style.marginTop = "8px";

            // Add to overlay
            textOverlay.appendChild(overlayTitle);
            textOverlay.appendChild(overlaySubtitle);
            textOverlay.appendChild(overlayDesc);

            // Add image and overlay to container
            mediaContainer.appendChild(img);
            mediaContainer.appendChild(textOverlay);

            // Close on overlay click
            overlay.addEventListener("click", (e) => {
                if (e.target === overlay) {
                    if (overlay.parentNode)
                        overlay.parentNode.removeChild(overlay);
                }
            });

            // Append header, media
            modal.appendChild(header);
            modal.appendChild(mediaContainer);

            overlay.appendChild(modal);
            document.body.appendChild(overlay);
        })
        .catch((err) => {
            Swal.fire("Gagal", "Tidak dapat memuat detail carousel", "error");
        });
}

// Helper function to format dates
function formatDate(dateString) {
    if (!dateString) return "";
    const date = new Date(dateString);
    return date
        .toLocaleDateString("id-ID", {
            day: "2-digit",
            month: "2-digit",
            year: "numeric",
        })
        .replace(/\//g, "/");
}

// Helper function to copy text to clipboard
function copyToClipboard(text) {
    navigator.clipboard
        .writeText(text)
        .then(() => {
            // Show a tooltip or notification
            alert("Kode berhasil disalin");
        })
        .catch((err) => {
            console.error("Failed to copy text: ", err);
        });
}

// ===== INIT =====
document.addEventListener("DOMContentLoaded", async () => {
    await initFilters();
    fetchData(1);
});

// ====== MODAL ======
// MODAL CREATE INFORMATION TYPE
function addInformationsType() {
    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Create modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    // Modal content HTML
    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Tambah Informasi Tipe</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <form id="addCategoryForm">
            <div class="mb-3">
                <label for="information_type_name" class="form-label">Nama Tipe<span style="color: red"> *</span></label>
                <input type="text" class="form-control" name="information_type_name" id="information_type_name" placeholder="Masukkan nama tipe" required>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">Simpan</button>
            </div>
        </form>
    `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Handle form submission
    const form = modalContent.querySelector("#addCategoryForm");
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const typeName = document.getElementById("information_type_name").value;

        // Log form data to console
        console.log("Form Data:", { information_type_name: typeName });

        try {
            const response = await fetch(window.tableConfig.url, {
                method: "POST",
                headers: {
                    Authorization: "Bearer " + sessionStorage.getItem("token"),
                    Accept: "application/json",
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ information_type_name: typeName }),
            });

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Kategori berhasil ditambahkan!",
                }).then(() => {
                    document.body.removeChild(modalOverlay);
                    // Optionally, refresh the table or perform other actions
                    location.reload();
                });
            } else {
                const error = await response.json();
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text:
                        "Gagal menambahkan kategori: " +
                        (error.message || "Terjadi kesalahan."),
                });
            }
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Gagal menambahkan kategori: " + error.message,
            });
        }
    });
}

// MODAL CREATE ADDITIONAL CATEGORIES
function addAdditionalServiceCategories() {
    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Create modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    // Modal content HTML
    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Tambah Informasi Tipe</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <form id="addCategoryForm">
            <div class="mb-3">
                <label for="additional_service_category_name" class="form-label">Nama Tipe<span style="color: red"> *</span></label>
                <input type="text" class="form-control" name="additional_service_category_name" id="additional_service_category_name" placeholder="Masukkan nama tipe" required>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">Simpan</button>
            </div>
        </form>
    `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Handle form submission
    const form = modalContent.querySelector("#addCategoryForm");
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const typeName = document.getElementById("additional_service_category_name").value;

        // Log form data to console
        console.log("Form Data:", { additional_service_category_name: typeName });

        try {
            const response = await fetch(window.tableConfig.url, {
                method: "POST",
                headers: {
                    Authorization: "Bearer " + sessionStorage.getItem("token"),
                    Accept: "application/json",
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ additional_service_category_name: typeName }),
            });

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Kategori berhasil ditambahkan!",
                }).then(() => {
                    document.body.removeChild(modalOverlay);
                    // Optionally, refresh the table or perform other actions
                    location.reload();
                });
            } else {
                const error = await response.json();
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text:
                        "Gagal menambahkan kategori: " +
                        (error.message || "Terjadi kesalahan."),
                });
            }
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Gagal menambahkan kategori: " + error.message,
            });
        }
    });
}

// MODAL CREATE SEASON
function addSeason() {
    const url = window.tableConfig.url;

    const overlay = document.createElement("div");
    overlay.classList.add("modal-overlay");
    Object.assign(overlay.style, {
        position: "fixed",
        top: "0",
        left: "0",
        width: "100%",
        height: "100%",
        backgroundColor: "rgba(0,0,0,0.5)",
        display: "flex",
        justifyContent: "center",
        alignItems: "center",
        zIndex: "1000",
    });

    const modal = document.createElement("div");
    modal.classList.add("modal-content");
    Object.assign(modal.style, {
        backgroundColor: "#fff",
        borderRadius: "8px",
        padding: "20px",
        width: "400px",
        maxWidth: "90%",
        boxShadow: "0 2px 10px rgba(0,0,0,0.1)",
    });

    modal.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Tambah Season</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <form id="createSeasonForm">
            <div class="mb-3">
                <label for="season_description" class="form-label">
                    Nama Season <span style="color:red">*</span>
                </label>
                <input type="text" class="form-control" id="season_description"
                       name="season_description" required>
            </div>
            <div class="mb-3">
                <label for="season_date_range" class="form-label">
                    Tanggal Mulai &amp; Selesai <span style="color:red">*</span>
                </label>
                <div class="input-group">
                    <input type="text" class="form-control" id="season_date_range"
                           placeholder="Pilih rentang tanggal" readonly required>
                    <span class="input-group-text"><i data-feather="calendar"></i></span>
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">Simpan</button>
            </div>
        </form>
    `;

    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    modal
        .querySelector(".btn-close")
        .addEventListener("click", () => document.body.removeChild(overlay));
    overlay.addEventListener("click", (e) => {
        if (e.target === overlay) document.body.removeChild(overlay);
    });

    if (typeof feather !== "undefined") {
        feather.replace();
    }

    flatpickr("#season_date_range", {
        mode: "range",
        dateFormat: "Y-m-d",
    });

    const form = document.getElementById("createSeasonForm");
    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const description = form.season_description.value.trim();
        const range = document.getElementById("season_date_range").value;
        if (!range.includes(" to ")) {
            return Swal.fire(
                "Peringatan",
                "Pilih rentang tanggal dengan lengkap",
                "warning"
            );
        }
        const [season_date_start, season_date_end] = range.split(" to ");

        // Siapkan payload
        const payload = {
            season_name: "High Season",
            season_date_start,
            season_date_end,
            season_description: description,
        };

        try {
            // Kirim POST ke endpoint
            const res = await fetch(url, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                },
                body: JSON.stringify(payload),
            });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            // Sukses
            Swal.fire(
                "Berhasil",
                "Season baru berhasil ditambahkan",
                "success"
            );
            document.body.removeChild(overlay);
            fetchData(window.currentPage); // refresh tabel
        } catch (err) {
            console.error(err);
            Swal.fire("Gagal", "Tidak dapat menambahkan season", "error");
        }
    });
}

// Global state to cache data and reduce API calls
window.previewDestinationState = {
    destinations: null, // Cache for destinations data
    previewData: null, // Cache for preview data
    usedCategories: null, // Cache for used categories
    totalCount: 0, // Current count of preview destinations
    lastFetchTime: 0, // Timestamp of last data fetch
    cacheTTL: 10000, // Cache time-to-live in ms (10 seconds)
};

// Single function to fetch and cache all necessary data
async function fetchAndCachePreviewData(forceRefresh = false) {
    const currentTime = Date.now();
    const cacheExpired =
        currentTime - window.previewDestinationState.lastFetchTime >
        window.previewDestinationState.cacheTTL;

    // Only fetch if data is null, cache expired, or forced refresh
    if (
        !window.previewDestinationState.previewData ||
        cacheExpired ||
        forceRefresh
    ) {
        try {
            // Fetch preview destinations data
            const response = await fetch(window.tableConfig.url, {
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            // Update the cache
            window.previewDestinationState.previewData = data;
            window.previewDestinationState.lastFetchTime = currentTime;

            // Extract and update count
            if (data.data && Array.isArray(data.data)) {
                window.previewDestinationState.totalCount = data.data.length;

                // Update used categories
                window.previewDestinationState.usedCategories = data.data.map(
                    (item) => item.preview_destination_category
                );
            } else if (data.meta && typeof data.meta.total === "number") {
                window.previewDestinationState.totalCount = data.meta.total;
            } else if (typeof data.total === "number") {
                window.previewDestinationState.totalCount = data.total;
            }

            // Update UI based on count
            disableAddButtonIfLimitReached();

            return data;
        } catch (error) {
            console.error("Error fetching preview destinations data:", error);
            throw error;
        }
    }

    return window.previewDestinationState.previewData;
}

// Fetch destinations only when needed and cache them
async function fetchAndCacheDestinations() {
    // If destinations are already cached, return them
    if (window.previewDestinationState.destinations) {
        return window.previewDestinationState.destinations;
    }

    try {
        const baseUrl = window.tableConfig.url.split("/api/")[0];
        const response = await fetch(`${baseUrl}/api/destinations`, {
            headers: {
                Authorization: `Bearer ${sessionStorage.getItem("token")}`,
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        window.previewDestinationState.destinations = data.data;
        return data.data;
    } catch (error) {
        console.error("Error fetching destinations:", error);
        throw error;
    }
}

// Get used categories without additional API call
function getUsedCategories() {
    // Use cached categories if available
    if (window.previewDestinationState.usedCategories) {
        return window.previewDestinationState.usedCategories;
    }

    // If preview data is available but categories aren't extracted yet
    if (
        window.previewDestinationState.previewData &&
        window.previewDestinationState.previewData.data &&
        Array.isArray(window.previewDestinationState.previewData.data)
    ) {
        window.previewDestinationState.usedCategories =
            window.previewDestinationState.previewData.data.map(
                (item) => item.preview_destination_category
            );
        return window.previewDestinationState.usedCategories;
    }

    // Return empty array if no data available
    return [];
}

function disableAddButtonIfLimitReached() {
    const addButton = document.querySelector(
        'button[onclick="addDestinationPreview()"]'
    );
    if (addButton) {
        const isLimitReached = window.previewDestinationState.totalCount >= 6;
        addButton.disabled = isLimitReached;
        addButton.title = isLimitReached
            ? "Jumlah data sudah mencapai batas maksimal."
            : "";
    }
}

// Main function to add destination preview
async function addDestinationPreview() {
    try {
        // First fetch/use cached data to check the limit
        await fetchAndCachePreviewData();

        // Check if the maximum number of entries (6) is reached
        if (window.previewDestinationState.totalCount >= 6) {
            Swal.fire({
                icon: "warning",
                title: "Maksimal Data Tercapai",
                text: "Anda hanya dapat menambahkan hingga 6 data. Silakan edit data yang sudah ada.",
            });
            return;
        }

        // Get used categories from cache
        const usedCategories = getUsedCategories();

        // Define the category options from enum in migration
        const allCategoryOptions = [
            "Destination 1",
            "Destination 2",
            "Destination 3",
            "Destination 4",
            "Destination 5",
            "Destination 6",
        ];

        // Filter out categories that are already used
        const availableCategoryOptions = allCategoryOptions.filter(
            (category) => !usedCategories.includes(category)
        );

        // Create and show the modal
        showAddDestinationModal(availableCategoryOptions);
    } catch (error) {
        console.error("Error preparing add destination modal:", error);
        Swal.fire({
            icon: "error",
            title: "Gagal",
            text: "Terjadi kesalahan saat mempersiapkan form tambah data.",
        });
    }
}

function showAddDestinationModal(availableCategoryOptions) {
    // Create category dropdown items only for available categories
    const categoryDropdownItems = availableCategoryOptions
        .map(
            (category) =>
                `<li><a class="dropdown-item" data-value="${category}">${category}</a></li>`
        )
        .join("");

    // If no categories are available, show a message
    const categoryDropdownContent =
        availableCategoryOptions.length > 0
            ? categoryDropdownItems
            : '<li><span class="dropdown-item text-muted">Semua kategori sudah digunakan</span></li>';

    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Tambah Preview Destinasi</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <form id="addDestinationPreviewForm">
            <div class="mb-3">
                <label class="form-label"><strong>Destinasi <span style="color: red">*</span></strong></label>
                <div class="dropdown custom-dropdown custom">
                    <button class="dropdown-toggle" type="button" id="destinationDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span style="color: #adb5bd">Pilih Destinasi...</span>
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="destinationDropdown">
                        <li><span class="dropdown-item text-muted">Loading...</span></li>
                    </ul>
                    <input type="hidden" id="destination_id" name="destination_id">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label"><strong>Kategori <span style="color: red">*</span></strong></label>
                <div class="dropdown custom-dropdown custom">
                    <button class="dropdown-toggle" type="button" id="categoryDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false" ${
                            availableCategoryOptions.length === 0
                                ? "disabled"
                                : ""
                        }>
                        <span style="color: #adb5bd">Pilih Kategori...</span>
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                        ${categoryDropdownContent}
                    </ul>
                    <input type="hidden" id="preview_destination_category" name="preview_destination_category">
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec" ${
                    availableCategoryOptions.length === 0 ? "disabled" : ""
                }>Simpan</button>
            </div>
        </form>
    `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Populate destinations dropdown (using cached data if available)
    populateDestinationsDropdown();

    // Set up category dropdown event listeners
    setupCategoryDropdown();

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Handle form submission
    const form = modalContent.querySelector("#addDestinationPreviewForm");
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const destinationId = document.getElementById("destination_id").value;
        const category = document.getElementById(
            "preview_destination_category"
        ).value;

        if (!destinationId || !category) {
            Swal.fire({
                icon: "warning",
                title: "Form Tidak Lengkap",
                text: "Harap pilih destinasi dan kategori.",
            });
            return;
        }

        try {
            // Double check that we're still under the limit
            await fetchAndCachePreviewData(true); // Force refresh to get latest data

            if (window.previewDestinationState.totalCount >= 6) {
                Swal.fire({
                    icon: "warning",
                    title: "Maksimal Data Tercapai",
                    text: "Anda hanya dapat menambahkan hingga 6 data. Silakan edit data yang sudah ada.",
                });
                document.body.removeChild(modalOverlay);
                return;
            }

            // Double check that the category is not already used
            const latestUsedCategories = getUsedCategories();
            if (latestUsedCategories.includes(category)) {
                Swal.fire({
                    icon: "warning",
                    title: "Kategori Sudah Digunakan",
                    text: "Kategori ini sudah digunakan untuk preview destinasi lain.",
                });
                return;
            }
            const response = await fetch(window.tableConfig.url, {
                method: "POST",
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    Accept: "application/json",
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    destination_id: destinationId,
                    preview_destination_category: category,
                }),
            });

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Preview destinasi berhasil ditambahkan!",
                }).then(() => {
                    document.body.removeChild(modalOverlay);
                    // Force refresh data after adding
                    fetchAndCachePreviewData(true).then(() => {
                        fetchData(1); // Refresh the table
                    });
                });
            } else {
                const error = await response.json();
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text:
                        error.message ||
                        "Terjadi kesalahan saat menambahkan data.",
                });
            }
        } catch (error) {
            console.error("Error adding destination preview:", error);
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Terjadi kesalahan saat menambahkan data.",
            });
        }
    });
}

async function populateDestinationsDropdown() {
    try {
        // Fetch or use cached destinations
        const destinations = await fetchAndCacheDestinations();

        const dropdownContainer = document.querySelector(
            '.dropdown-menu[aria-labelledby="destinationDropdown"]'
        );

        if (!dropdownContainer) return; // Modal might have been closed

        dropdownContainer.innerHTML = ""; // Clear existing items

        destinations.forEach((destination) => {
            const listItem = document.createElement("li");
            const link = document.createElement("a");
            link.className = "dropdown-item";
            link.setAttribute("data-value", destination.destination_id);
            link.textContent = destination.destination_name;

            link.addEventListener("click", function (e) {
                e.preventDefault();
                const dropdownButton = document.querySelector(
                    "#destinationDropdown span"
                );
                const hiddenInput = document.querySelector("#destination_id");
                dropdownButton.textContent = destination.destination_name;
                dropdownButton.style.color = "#212529"; // Change text color to black
                hiddenInput.value = destination.destination_id;
            });

            listItem.appendChild(link);
            dropdownContainer.appendChild(listItem);
        });
    } catch (error) {
        console.error("Error populating destinations dropdown:", error);
        // Show error in dropdown
        const dropdownContainer = document.querySelector(
            '.dropdown-menu[aria-labelledby="destinationDropdown"]'
        );
        if (dropdownContainer) {
            dropdownContainer.innerHTML =
                '<li><span class="dropdown-item text-muted">Error loading destinations</span></li>';
        }
    }
}

function setupCategoryDropdown() {
    document
        .querySelectorAll(
            '.dropdown-menu[aria-labelledby="categoryDropdown"] .dropdown-item'
        )
        .forEach((item) => {
            item.addEventListener("click", function (e) {
                e.preventDefault();
                const dropdownButton = document.querySelector(
                    "#categoryDropdown span"
                );
                const hiddenInput = document.querySelector(
                    "#preview_destination_category"
                );
                dropdownButton.textContent = this.textContent;
                dropdownButton.style.color = "#212529"; // Change text color to black
                hiddenInput.value = this.getAttribute("data-value");
            });
        });
}

// Initialize state on page load
document.addEventListener("DOMContentLoaded", function () {
    // Initial data fetch to setup the page state
    fetchAndCachePreviewData().catch((error) => {
        console.error("Error during initial data fetch:", error);
    });
});

// Function to edit existing destination preview
async function editDestinationPreview(id) {
    try {
        // Ensure we have the latest data
        await fetchAndCachePreviewData();

        // First fetch the specific preview data to be edited
        const response = await fetch(`${window.tableConfig.url}/${id}`, {
            headers: {
                Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const previewData = await response.json();
        if (!previewData.data) {
            throw new Error("Tidak dapat memuat data preview destinasi");
        }

        // Get the current preview data to edit
        const currentPreview = previewData.data;

        // Handle nested relationships for easier access
        // This allows us to access destination properties directly
        if (currentPreview.destinations) {
            // Create a flattened version with destination properties
            currentPreview.destination_name =
                currentPreview.destinations.destination_name || "";
        }

        // Get all category options and prepare available categories
        const allCategoryOptions = [
            "Destination 1",
            "Destination 2",
            "Destination 3",
            "Destination 4",
            "Destination 5",
            "Destination 6",
        ];

        // For edit, we need to include the current category plus any unused ones
        const usedCategories = getUsedCategories().filter(
            (cat) => cat !== currentPreview.preview_destination_category
        );

        // Available categories are the current one plus any unused ones
        const availableCategoryOptions = allCategoryOptions.filter(
            (category) =>
                category === currentPreview.preview_destination_category ||
                !usedCategories.includes(category)
        );

        // Show the edit modal
        showEditDestinationModal(id, currentPreview, availableCategoryOptions);
    } catch (error) {
        console.error("Error preparing edit destination modal:", error);
        Swal.fire({
            icon: "error",
            title: "Gagal",
            text: "Terjadi kesalahan saat mempersiapkan form edit data.",
        });
    }
}

function showEditDestinationModal(
    id,
    currentPreview,
    availableCategoryOptions
) {
    // Create category dropdown items for available categories
    const categoryDropdownItems = availableCategoryOptions
        .map(
            (category) =>
                `<li><a class="dropdown-item" data-value="${category}">${category}</a></li>`
        )
        .join("");

    // Create modal container
    const modalOverlay = document.createElement("div");
    modalOverlay.classList.add("modal-overlay");
    modalOverlay.style.position = "fixed";
    modalOverlay.style.top = "0";
    modalOverlay.style.left = "0";
    modalOverlay.style.width = "100%";
    modalOverlay.style.height = "100%";
    modalOverlay.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
    modalOverlay.style.display = "flex";
    modalOverlay.style.justifyContent = "center";
    modalOverlay.style.alignItems = "center";
    modalOverlay.style.zIndex = "1000";

    // Modal content
    const modalContent = document.createElement("div");
    modalContent.classList.add("modal-content");
    modalContent.style.backgroundColor = "white";
    modalContent.style.borderRadius = "8px";
    modalContent.style.padding = "20px";
    modalContent.style.width = "450px";
    modalContent.style.maxWidth = "90%";
    modalContent.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";

    modalContent.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Edit Preview Destinasi</h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <form id="editDestinationPreviewForm">
            <div class="mb-3">
                <label class="form-label"><strong>Destinasi <span style="color: red">*</span></strong></label>
                <div class="dropdown custom-dropdown custom">
                    <button class="dropdown-toggle" type="button" id="editDestinationDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span>${currentPreview.destination_name}</span>
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="editDestinationDropdown">
                        <li><span class="dropdown-item text-muted">Loading...</span></li>
                    </ul>
                    <input type="hidden" id="edit_destination_id" name="destination_id" value="${
                        currentPreview.destination_id || ""
                    }">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label"><strong>Kategori <span style="color: red">*</span></strong></label>
                <div class="dropdown custom-dropdown custom">
                    <button class="dropdown-toggle" type="button" id="editCategoryDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span>${
                            currentPreview.preview_destination_category ||
                            "Pilih Kategori..."
                        }</span>
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="editCategoryDropdown">
                        ${categoryDropdownItems}
                    </ul>
                    <input type="hidden" id="edit_preview_destination_category" name="preview_destination_category" value="${
                        currentPreview.preview_destination_category || ""
                    }">
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec">Simpan</button>
            </div>
        </form>
    `;

    modalOverlay.appendChild(modalContent);
    document.body.appendChild(modalOverlay);

    // Populate destinations dropdown and set selected destination
    populateEditDestinationsDropdown(
        currentPreview.destination_id,
        currentPreview.destination_name // Now using the flattened property
    );

    // Set up category dropdown event listeners
    setupEditCategoryDropdown();

    // Close modal when clicking close button
    const closeButton = modalContent.querySelector(".btn-close");
    closeButton.addEventListener("click", () => {
        document.body.removeChild(modalOverlay);
    });

    // Close modal when clicking outside
    modalOverlay.addEventListener("click", (e) => {
        if (e.target === modalOverlay) {
            document.body.removeChild(modalOverlay);
        }
    });

    // Handle form submission
    const form = modalContent.querySelector("#editDestinationPreviewForm");
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const destinationId = document.getElementById(
            "edit_destination_id"
        ).value;
        const category = document.getElementById(
            "edit_preview_destination_category"
        ).value;

        if (!destinationId || !category) {
            Swal.fire({
                icon: "warning",
                title: "Form Tidak Lengkap",
                text: "Harap pilih destinasi dan kategori.",
            });
            return;
        }

        try {
            // Double check that the category is not already used (except by this item)
            const latestUsedCategories = await fetchAndCachePreviewData(true)
                .then(() => getUsedCategories())
                .catch(() => []);

            if (
                category !== currentPreview.preview_destination_category &&
                latestUsedCategories.includes(category)
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Kategori Sudah Digunakan",
                    text: "Kategori ini sudah digunakan untuk preview destinasi lain.",
                });
                return;
            }

            const response = await fetch(`${window.tableConfig.url}/${id}`, {
                method: "POST", // Some backends use POST with X-HTTP-Method-Override
                headers: {
                    Authorization: `Bearer ${sessionStorage.getItem("token")}`,
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-HTTP-Method-Override": "PUT",
                },
                body: JSON.stringify({
                    destination_id: destinationId,
                    preview_destination_category: category,
                }),
            });

            if (response.ok) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil",
                    text: "Preview destinasi berhasil diperbarui!",
                }).then(() => {
                    document.body.removeChild(modalOverlay);
                    // Force refresh data after updating
                    fetchAndCachePreviewData(true).then(() => {
                        fetchData(1); // Refresh the table
                    });
                });
            } else {
                const error = await response.json();
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text:
                        error.message ||
                        "Terjadi kesalahan saat memperbarui data.",
                });
            }
        } catch (error) {
            console.error("Error updating destination preview:", error);
            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Terjadi kesalahan saat memperbarui data.",
            });
        }
    });
}

async function populateEditDestinationsDropdown(
    selectedDestinationId,
    selectedDestinationName
) {
    try {
        // Fetch or use cached destinations
        const destinations = await fetchAndCacheDestinations();

        const dropdownContainer = document.querySelector(
            '.dropdown-menu[aria-labelledby="editDestinationDropdown"]'
        );

        if (!dropdownContainer) return; // Modal might have been closed

        dropdownContainer.innerHTML = ""; // Clear existing items

        // Update dropdown button with currently selected destination
        const dropdownButton = document.querySelector(
            "#editDestinationDropdown span"
        );
        if (dropdownButton && selectedDestinationName) {
            dropdownButton.textContent = selectedDestinationName;
            dropdownButton.style.color = "#212529"; // Change text color to black
        }

        destinations.forEach((destination) => {
            const listItem = document.createElement("li");
            const link = document.createElement("a");
            link.className = "dropdown-item";
            link.setAttribute("data-value", destination.destination_id);
            link.textContent = destination.destination_name;

            // Highlight the currently selected destination
            if (destination.destination_id === selectedDestinationId) {
                link.classList.add("active");
            }

            link.addEventListener("click", function (e) {
                e.preventDefault();
                const dropdownButton = document.querySelector(
                    "#editDestinationDropdown span"
                );
                const hiddenInput = document.querySelector(
                    "#edit_destination_id"
                );
                dropdownButton.textContent = destination.destination_name;
                dropdownButton.style.color = "#212529"; // Change text color to black
                hiddenInput.value = destination.destination_id;
            });

            listItem.appendChild(link);
            dropdownContainer.appendChild(listItem);
        });
    } catch (error) {
        console.error("Error populating destinations dropdown:", error);
        // Show error in dropdown
        const dropdownContainer = document.querySelector(
            '.dropdown-menu[aria-labelledby="editDestinationDropdown"]'
        );
        if (dropdownContainer) {
            dropdownContainer.innerHTML =
                '<li><span class="dropdown-item text-muted">Error loading destinations</span></li>';
        }
    }
}

function setupEditCategoryDropdown() {
    document
        .querySelectorAll(
            '.dropdown-menu[aria-labelledby="editCategoryDropdown"] .dropdown-item'
        )
        .forEach((item) => {
            item.addEventListener("click", function (e) {
                e.preventDefault();
                const dropdownButton = document.querySelector(
                    "#editCategoryDropdown span"
                );
                const hiddenInput = document.querySelector(
                    "#edit_preview_destination_category"
                );
                dropdownButton.textContent = this.textContent;
                dropdownButton.style.color = "#212529"; // Change text color to black
                hiddenInput.value = this.getAttribute("data-value");
            });
        });
}

// ...existing code...
