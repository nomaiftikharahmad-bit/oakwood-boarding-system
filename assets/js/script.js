document.addEventListener("DOMContentLoaded", function () {
    // 1. Home Page par Live Notices Load Karna (Lab 14)
    const noticeBoard = document.getElementById("noticeBoard");
    if (noticeBoard) {
        fetch("api/get_notices.php")
            .then(res => res.json())
            .then(data => {
                if (data.length === 0) {
                    noticeBoard.innerHTML = "<p class='text-muted'>No active notices.</p>";
                    return;
                }
                let html = "";
                data.forEach(n => {
                    html += `
                        <div class="alert alert-light border-start border-4 border-warning shadow-sm mb-2">
                            <span class="badge bg-primary me-2">${n.category}</span>
                            <strong>${n.title}:</strong> ${n.message}
                        </div>`;
                });
                noticeBoard.innerHTML = html;
            })
            .catch(() => {
                noticeBoard.innerHTML = "<p class='text-danger'>Could not load notices.</p>";
            });
    }

    // 2. Hostel A select karne par Room availability show karna (Lab 06)
    const hostelRadios = document.querySelectorAll('input[name="hostel_no"]');
    const roomStatusMsg = document.getElementById("roomStatusMsg");
    hostelRadios.forEach(radio => {
        radio.addEventListener("change", function () {
            if (this.value === "Hostel A") {
                roomStatusMsg.innerHTML = '<div class="alert alert-warning py-1 mt-2">Room 101 - 1 seat left</div>';
            } else {
                roomStatusMsg.innerHTML = '<div class="alert alert-success py-1 mt-2">Hostel B - Multiple seats available</div>';
            }
        });
    });

    // 3. Textarea Live Character Counter - Max 200 (Lab 06)
    const reasonBox = document.getElementById("reasonTextarea");
    const charCount = document.getElementById("charCount");
    if (reasonBox && charCount) {
        reasonBox.addEventListener("input", function () {
            const len = this.value.length;
            charCount.textContent = `${len} / 200 characters`;
            charCount.style.color = len >= 180 ? "red" : "green";
        });
    }

    // 4. Check Today's Mess Menu button Date() ke sath (Lab 06)
    const messBtn = document.getElementById("checkMessBtn");
    const todayMessBox = document.getElementById("todayMessResult");
    if (messBtn && todayMessBox) {
        const weeklyMenus = [
            "Sunday: Nihari & Naan | Club Sandwich | BBQ Chicken",
            "Monday: Paratha & Omelette | Daal Chawal | Chicken Karahi",
            "Tuesday: Bread & Egg | Aloo Gosht | Mix Vegetable",
            "Wednesday: Halwa Puri | Biryani | Daal Mash",
            "Thursday: Cornflakes & Toast | Kari Pakora | Beef Pulao",
            "Friday: Aloo Paratha | Special Biryani | Mutton Korma",
            "Saturday: French Toast | Rajma Chawal | Fried Fish"
        ];
        messBtn.addEventListener("click", function () {
            const dayIndex = new Date().getDay();
            todayMessBox.innerHTML = `<div class="alert alert-info mt-2">${weeklyMenus[dayIndex]}</div>`;
        });
    }

    // 5. Fees Calculator (Lab 07)
    const feeClass = document.getElementById("classApplying");
    const feeOutput = document.getElementById("feeEstimate");
    function calculateFees() {
        if (!feeClass || !feeOutput) return;
        const selectedClass = parseInt(feeClass.value) || 5;
        const selectedHostel = document.querySelector('input[name="hostel_no"]:checked');
        const tuition = 10000 + (selectedClass * 500);
        const hostelFee = selectedHostel && selectedHostel.value === "Hostel A" ? 12000 : 10000;
        const messFee = 8000;
        const total = tuition + hostelFee + messFee;
        feeOutput.innerHTML = `Estimated Monthly Fee: <strong>Rs. ${total}</strong> (Tuition: ${tuition} + Hostel: ${hostelFee} + Mess: ${messFee})`;
    }
    if (feeClass) {
        feeClass.addEventListener("change", calculateFees);
        hostelRadios.forEach(r => r.addEventListener("change", calculateFees));
        calculateFees();
    }

    // 6. Roll No & Email Validation + LocalStorage Table (Lab 07)
    const admissionForm = document.getElementById("admissionForm");
    const localTableBody = document.getElementById("localAdmissionsBody");

    function renderLocalAdmissions() {
        if (!localTableBody) return;
        const records = JSON.parse(localStorage.getItem("oakwood_admissions")) || [];
        localTableBody.innerHTML = "";
        records.forEach(item => {
            localTableBody.innerHTML += `
                <tr>
                    <td>${item.name}</td>
                    <td>${item.roll_no}</td>
                    <td>${item.class_name}</td>
                    <td>${item.hostel}</td>
                    <td>${item.parent_email}</td>
                </tr>`;
        });
    }
    renderLocalAdmissions();

    if (admissionForm) {
        admissionForm.addEventListener("submit", function (e) {
            const rollInput = document.getElementById("rollNo").value.trim();
            const emailInput = document.getElementById("parentEmail").value.trim();
            const rollRegex = /^OAK-\d{4}-\d{3}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!rollRegex.test(rollInput)) {
                alert("Invalid Roll No! Format must be like OAK-2023-001");
                e.preventDefault();
                return;
            }
            if (!emailRegex.test(emailInput)) {
                alert("Please enter a valid Parent Email address.");
                e.preventDefault();
                return;
            }

            const studentName = document.getElementById("studentName").value.trim();
            const className = document.getElementById("classApplying").value;
            const hostelVal = document.querySelector('input[name="hostel_no"]:checked')?.value || "Hostel A";

            const records = JSON.parse(localStorage.getItem("oakwood_admissions")) || [];
            records.push({
                name: studentName,
                roll_no: rollInput,
                class_name: className,
                hostel: hostelVal,
                parent_email: emailInput
            });
            localStorage.setItem("oakwood_admissions", JSON.stringify(records));
            renderLocalAdmissions();
        });
    }
});