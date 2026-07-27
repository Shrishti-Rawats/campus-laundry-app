
document.addEventListener('DOMContentLoaded', () => {
    const genderSelect = document.getElementById('genderSelect');
    const hostelSelect = document.getElementById('hostelSelect');
    const itemsContainer = document.getElementById('itemsContainer');
    const itemsList = document.getElementById('itemsList');
    let btn = document.getElementById("placeorder");

    const hostels = {
        male: [
            { value: 'azad', text: 'Azad Hall of Residence' },
            { value: 'bose', text: 'Bose Hall of Residence' },
            { value: 'ambedkar', text: 'Ambedkar Hall of Residence' },
            { value: 'bhabha', text: 'Bhabha Hall of Residence' },
            { value: 'gandhi', text: 'Gandhi Hall of Residence' },
            { value: 'gokhale', text: 'Gokhale Hall of Residence' },
            { value: 'radhakrishnan', text: 'Radhakrishnan Hall of Residence' },
            { value: 'raman', text: 'Raman Hall of Residence' },
            { value: 'nehru', text: 'Nehru Hall of Residence' },
            { value: 'patel', text: 'Patel Hall of Residence' },
            { value: 'tagore', text: 'Tagore Hall of Residence' },
            { value: 'viswesvraya', text: 'Viswesvraya Hall of Residence' },
            { value: 'rajendra', text: 'Rajendra Prasad Hall of Residence' },
            { value: 'vikram', text: 'Vikram Sarabhai Hall of Residence' },
            { value: 'kakatiya', text: 'Kakatiya Hall of Residence' },
            { value: 'ramappa', text: 'Ramappa Hall of Residence' },
            { value: 'inter', text: 'International Students Hall' }
        ],
        female: [
            { value: 'priyadarshini', text: 'Priyadarshini Hall of Residence' },
            { value: 'sarojini', text: 'Sarojini Hall of Residence' },
            { value: 'lha', text: 'New LH-A Hall of Residence' },
            { value: 'lhb', text: 'New LH-B Hall of Residence' },
            { value: 'lhc', text: 'New LH-C Hall of Residence' }
        ]
    };

    // gender-specific items
    const itemsByGender = {
        male: [
            { name: 'Shirt', price: 25 },
            { name: 'T-Shirt', price: 20 },
            { name: 'Pants / Jeans', price: 30 },
            { name: 'Shorts', price: 18 },
            { name: 'Towel', price: 15 },
            { name: 'Bed Sheet', price: 40 },
            { name: 'Pillow Cover', price: 10 },
            { name: 'Sweater', price: 45 },
            { name: 'Blazer', price: 60 }
        ],
        female: [
            { name: 'Kurti', price: 25 },
            { name: 'Leggings / Salwar', price: 20 },
            { name: 'Dupatta', price: 15 },
            { name: 'Saree (Cotton)', price: 40 },
            { name: 'Saree (Silk)', price: 60 },
            { name: 'Top', price: 22 },
            { name: 'Skirt', price: 25 },
            { name: 'Bed Sheet', price: 40 },
            { name: 'Pillow Cover', price: 10 },
            { name: 'Sweater / Shawl', price: 45 },
            { name: 'Pants / Jeans', price: 30 }
        ]
    };

    function populateHostelOptions(gender) {
        hostelSelect.innerHTML = '<option value="">-- Select Hostel --</option>';
        if (gender && hostels[gender]) {
            hostels[gender].forEach(hostel => {
                const option = document.createElement('option');
                option.value = hostel.value;
                option.textContent = hostel.text;
                hostelSelect.appendChild(option);
                
            });
        }
    }

    function populateItemsList(gender) {
        itemsList.innerHTML = '';
        (itemsByGender[gender] || []).forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <div class="checkbox-with-qty">
                        <input type="checkbox" class="itemCheck" value="${item.name}" data-price="${item.price}">
                        <div class="qty-box hidden">
                            <button class="qty-btn minus">−</button>
                            <span class="qty-value">1</span>
                            <button class="qty-btn plus">+</button>
                        </div>
                    </div>
                </td>
                <td>${item.name}</td>
                <td style="text-align:right;">${item.price}</td>
            `;
            itemsList.appendChild(row);
        });
        attachQuantityEvents();
    }

    function attachQuantityEvents() {
        const checkboxes = document.querySelectorAll(".itemCheck");

        checkboxes.forEach(checkbox => {
            const qtyBox = checkbox.parentElement.querySelector(".qty-box");
            const qtyValue = qtyBox.querySelector(".qty-value");

            // Initially hide quantity box
            qtyBox.classList.add("hidden");

            checkbox.addEventListener("change", () => {
                if (checkbox.checked) {
                    qtyBox.classList.remove("hidden");
                } else {
                    qtyBox.classList.add("hidden");
                    qtyValue.textContent = 1; // reset quantity
                }
            });
        });

        // Handle + and - buttons
        document.querySelectorAll(".qty-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                const qtyValue = btn.parentElement.querySelector(".qty-value");
                let qty = parseInt(qtyValue.textContent);

                if (btn.classList.contains("plus")) qty++;
                else if (btn.classList.contains("minus") && qty > 1) qty--;

                qtyValue.textContent = qty;
            });
        });
    }

    genderSelect.addEventListener('change', () => {
        const selectedGender = genderSelect.value;
        populateHostelOptions(selectedGender);
        itemsContainer.style.display = 'none';
    });

    hostelSelect.addEventListener('change', () => {
        const selectedGender = genderSelect.value;
        if (hostelSelect.value && selectedGender) {
            populateItemsList(selectedGender);
            itemsContainer.style.display = 'block';
        } else {
            itemsContainer.style.display = 'none';
        }
        
    });

    btn.addEventListener('click', () => {
        const genderValue = genderSelect.value;
        const hostelValue = hostelSelect.value;

        if (!genderValue) {
            alert("Please select your gender!");
        } else if (!hostelValue) {
            alert("Please select your hostel!");
        } else {
            openSummaryPopup();
        }
    });

    // Modal elements
    const orderModal = document.getElementById("orderModal");
    const closeModal = document.getElementById("closeModal");
    const summaryBody = document.getElementById("summaryBody");
    const totalAmount = document.getElementById("totalAmount");
    const finalBtn = document.getElementById("finalPlaceOrderBtn");

    function populateHostelOptions(gender) {
        hostelSelect.innerHTML = '<option value="">-- Select Hostel --</option>';
        if (gender && hostels[gender]) {
            hostels[gender].forEach(hostel => {
                const option = document.createElement('option');
                option.value = hostel.value;
                option.textContent = hostel.text;
                hostelSelect.appendChild(option);
            });
        }
    }

    genderSelect.addEventListener('change', () => {
        populateHostelOptions(genderSelect.value);
        itemsContainer.style.display = 'none';
    });

    hostelSelect.addEventListener('change', () => {
        if (hostelSelect.value && genderSelect.value) {
            populateItemsList(genderSelect.value);
            itemsContainer.style.display = 'block';
        } else {
            itemsContainer.style.display = 'none';
        }
    });

    /* ====================== PLACE ORDER POPUP LOGIC ====================== */

    btn.addEventListener('click', () => {
        const checkedItems = document.querySelectorAll(".itemCheck:checked");
        if (checkedItems.length === 0) return alert("Please select at least one item!");

        summaryBody.innerHTML = "";
        let total = 0;

        checkedItems.forEach(item => {
            const price = parseInt(item.dataset.price);
            const qty = parseInt(item.parentElement.querySelector(".qty-value").textContent);
            const subtotal = price * qty;

            total += subtotal;

            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${item.value}</td>
                <td style="text-align:right;">₹${price}</td>
                <td style="text-align:center;">${qty}</td>
                <td style="text-align:right;">₹${subtotal}</td>
            `;
            summaryBody.appendChild(row);
        });

        totalAmount.innerHTML = `<strong>₹${total}</strong>`;
        orderModal.style.display = "block";
    });

    closeModal.onclick = () => (orderModal.style.display = "none");
    window.onclick = e => { if (e.target === orderModal) orderModal.style.display = "none"; };

    /* Final confirmation */
    finalBtn.addEventListener('click', () => {
        const proceed = confirm("Are you sure you want to place this order?");
        if (proceed) {
            alert("Order placed successfully!");

            // Reset the entire pricing page
            resetPricingPage();
        }
    });

    function resetPricingPage() {
        // Reset dropdowns
        genderSelect.value = "";
        hostelSelect.innerHTML = '<option value="">-- Select Hostel --</option>';

        // Hide the items container
        itemsContainer.style.display = "none";

        // Clear the items list
        itemsList.innerHTML = "";

        // Close popup modal
        orderModal.style.display = "none";
    }
});
