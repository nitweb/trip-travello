/**
 *
 * You can write your JS code here, DO NOT touch the default style file
 * because it will make it harder for you to update.
 * 
 */

"use strict";


$(document).ready(function () {
    // Initialize Parsley
    $('#form').parsley();
});



document.addEventListener('DOMContentLoaded', function () {
    const addButton = document.getElementById('add-policy-btn');
    const policyContainer = document.getElementById('policy-fields');
    let policyIndex = 0;

    // Function to add a new policy field
    const addPolicyField = () => {
        policyIndex++;
        const newField = document.createElement('div');
        newField.classList.add('input-group', 'mb-2');
        newField.innerHTML = `
                <input type="text" name="policies[]" class="form-control" placeholder="Enter policy text" required>
                <div class="input-group-append">
                    <button class="btn btn-danger remove-policy-btn" type="button">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
        policyContainer.appendChild(newField);
    };

    // Add one field to start with
    addPolicyField();

    // Event listener for the "Add Policy" button
    addButton.addEventListener('click', addPolicyField);

    // Event listener for removing a policy field (using event delegation)
    policyContainer.addEventListener('click', function (e) {
        if (e.target && (e.target.matches('.remove-policy-btn') || e.target.closest('.remove-policy-btn'))) {
            e.target.closest('.input-group').remove();
        }
    });

    // Your existing total price calculation script
    const priceInput = document.getElementById('price');
    const discountPriceInput = document.getElementById('discount_price');
    const totalPriceInput = document.getElementById('total_price');

    function calculateTotalPrice() {
        const price = parseFloat(priceInput.value) || 0;
        const discount = parseFloat(discountPriceInput.value) || 0;
        const totalPrice = price - (price * (discount / 100));
        totalPriceInput.value = totalPrice.toFixed(2); // Use toFixed for better formatting
    }

    priceInput.addEventListener('input', calculateTotalPrice);
    discountPriceInput.addEventListener('input', calculateTotalPrice);

    // Initial calculation on page load
    calculateTotalPrice();
});

