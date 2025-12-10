// script.js
console.log("GreeD Store Loaded");

// Modal Functions
function openModal(title, desc, price, imgUrl, id) {
    const modal = document.getElementById('gameModal');

    // Populate Data
    document.getElementById('modalTitle').innerText = title || "Unknown Title";
    document.getElementById('modalDesc').innerText = desc || "No description available for this trending game.";
    document.getElementById('modalPrice').innerText = "$" + price;
    document.getElementById('modalImg').src = imgUrl;

    // Update Hidden Form Inputs
    document.getElementById('input_id').value = id;
    document.getElementById('input_title').value = title;
    document.getElementById('input_price').value = price;

    // Show Modal
    modal.style.display = "flex";
}

function closeModal() {
    document.getElementById('gameModal').style.display = "none";
}

// Close if click outside
window.onclick = function (event) {
    const modal = document.getElementById('gameModal');
    if (event.target == modal) {
        closeModal();
    }
}

// Visual Add to Cart (for regular buttons)
function addToCart(gameTitle, price) {
    // Legacy support for script-based calls if any
    alert(`[ADDED TO CART]\nGame: ${gameTitle}\nPrice: $${price}`);
}
