let date = new Date();
let year = date.getFullYear();
let month = date.getMonth();

const day = document.querySelector(".calendar-dates");
const currdate = document.querySelector(".calendar-current-date");
const prenexIcons = document.querySelectorAll(".calendar-navigation span");
const dropdownMonth = document.querySelector(".dropdown-month");

// Array of month names
const months = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];

// Function to generate the calendar
const manipulate = () => {
    let dayone = new Date(year, month, 1).getDay();
    let lastdate = new Date(year, month + 1, 0).getDate();
    let dayend = new Date(year, month, lastdate).getDay();
    let monthlastdate = new Date(year, month, 0).getDate();
    let lit = "";

    for (let i = dayone; i > 0; i--) {
        lit += `<li class="inactive">${monthlastdate - i + 1}</li>`;
    }

    for (let i = 1; i <= lastdate; i++) {
        let isToday = i === date.getDate() && month === new Date().getMonth() && year === new Date().getFullYear() ? "active" : "";
        lit += `<li class="${isToday}">${i}</li>`;
    }

    for (let i = dayend; i < 6; i++) {
        lit += `<li class="inactive">${i - dayend + 1}</li>`;
    }

    currdate.innerText = `${months[month]} ${year}`;
    day.innerHTML = lit;
};

manipulate();

prenexIcons.forEach(icon => {
    icon.addEventListener("click", () => {
        month = icon.id === "calendar-prev" ? month - 1 : month + 1;
        if (month < 0 || month > 11) {
            date = new Date(year, month, new Date().getDate());
            year = date.getFullYear();
            month = date.getMonth();
        } else {
            date = new Date();
        }
        manipulate();
    });
});

// Dropdown functionality
dropdownMonth.addEventListener("click", (event) => {
    let dropdownHTML = `<ul class='month-dropdown'>`;
    months.forEach((m, index) => {
        dropdownHTML += `<li data-month="${index}" class="dropdown-item">${m}</li>`;
    });
    dropdownHTML += `</ul>`;

    const existingDropdown = document.querySelector(".month-dropdown");
    if (existingDropdown) {
        existingDropdown.remove();
        return;
    }

    dropdownMonth.insertAdjacentHTML("afterend", dropdownHTML);
    
    // Style dropdown
    const dropdown = document.querySelector(".month-dropdown");
    Object.assign(dropdown.style, {
        position: "absolute",
        zIndex: "1000",
        background: "white",
        border: "1px solid #ccc",
        padding: "5px",
        listStyle: "none",
        width: "120px",
        boxShadow: "0px 4px 6px rgba(0,0,0,0.1)",
        borderRadius: "8px",
        top: `${dropdownMonth.offsetTop + dropdownMonth.offsetHeight}px`,
        left: `${dropdownMonth.offsetLeft}px`
    });

    document.querySelectorAll(".month-dropdown li").forEach(item => {
        // Style item
        Object.assign(item.style, {
            color: "#6c757d",
            backgroundColor: "transparent",
            padding: "6px",
            margin: "2px",
            cursor: "pointer",
            borderRadius: "4px"
        });
        
        // Hover effects
        item.addEventListener("mouseover", function() {
            this.style.backgroundColor = "#003DA6";
            this.style.color = "white";
        });
        item.addEventListener("mouseout", function() {
            this.style.backgroundColor = "transparent";
            this.style.color = "#6c757d";
        });

        item.addEventListener("click", (e) => {
            month = parseInt(e.target.getAttribute("data-month"));
            manipulate();
            dropdown.remove();
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", function closeDropdown(e) {
        if (!dropdownMonth.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.remove();
            document.removeEventListener("click", closeDropdown);
        }
    });
});
