let selectedPlan = null; 
let total = 0;
function addToCart(planName, planPrice) {

    // EXTRA SECURITY — JS version
    if (!window.isLoggedIn) {
        alert("Please log in first to select a subscription plan.");
        window.location.href = "login.html";
        return;
    }

    // --- existing single-plan logic ---
    selectedPlan = { name: planName, price: planPrice };
    total = planPrice;

    document.getElementById("selected-plan").innerHTML =
        `<strong>Selected Plan:</strong> ${planName} – USD ${planPrice}`;

    document.getElementById("cart-items").innerHTML =
        `<p>${planName} – USD ${planPrice} <button type="button" onclick="removeFromCart()">Remove</button></p>`;

    document.getElementById("cart-total").innerHTML =
        `<strong>Total:</strong> USD ${planPrice}`;

    document.getElementById("plan_name").value = planName;
    document.getElementById("plan_price").value = planPrice;
}

function addToCart(planName, planPrice) {

    // Only 1 plan allowed — replace previous selection
    selectedPlan = { name: planName, price: planPrice };
    total = planPrice;

    // Update display
    document.getElementById("selected-plan").innerHTML =
        `<strong>Selected Plan:</strong> ${planName} – USD ${planPrice}`;

    // Update cart area
    document.getElementById("cart-items").innerHTML =
        `<p>${planName} – USD ${planPrice} <button type="button" onclick="removeFromCart()">Remove</button></p>`;

    document.getElementById("cart-total").innerHTML =
        `<strong>Total:</strong> USD ${planPrice}`;

    // Update hidden inputs (DB)
    document.getElementById("plan_name").value = planName;
    document.getElementById("plan_price").value = planPrice;

    alert(planName + " selected!");
}

function removeFromCart() {
    selectedPlan = null;
    total = 0;

    document.getElementById("selected-plan").innerHTML = "<p>No plan selected yet.</p>";
    document.getElementById("cart-items").innerHTML = "<p>No items in the cart.</p>";
    document.getElementById("cart-total").innerHTML = "<strong>Total:</strong> USD 0";

    // Clear hidden inputs
    document.getElementById("plan_name").value = "";
    document.getElementById("plan_price").value = "";
}

function clearCart() {
    removeFromCart();
}

// Check login status on page load
document.addEventListener('DOMContentLoaded', function() {
    checkLoginStatus();
});

function checkLoginStatus() {
    // Check if user session exists
    fetch('check_session.php')
        .then(response => response.json())
        .then(data => {
            if (data.isLoggedIn) {
                // Show logout button, hide login/signup
                document.getElementById('login-btn').style.display = 'none';
                document.getElementById('signup-btn').style.display = 'none';
                document.getElementById('logout-btn').style.display = 'inline-block';
            } else {
                // Show login/signup, hide logout
                document.getElementById('login-btn').style.display = 'inline-block';
                document.getElementById('signup-btn').style.display = 'inline-block';
                document.getElementById('logout-btn').style.display = 'none';
            }
        })
        .catch(error => console.log('Session check failed:', error));
}

let cartItems = [];

function addToCart(planName, planPrice) {

    // Only 1 plan allowed — replace previous selection
    selectedPlan = { name: planName, price: planPrice };
    total = planPrice;

    // Update display
    document.getElementById("selected-plan").innerHTML =
        `<strong>Selected Plan:</strong> ${planName} – USD ${planPrice}`;

    // Update cart area
    document.getElementById("cart-items").innerHTML =
        `<p>${planName} – USD ${planPrice} <button type="button" onclick="removeFromCart()">Remove</button></p>`;

    document.getElementById("cart-total").innerHTML =
        `<strong>Total:</strong> USD ${planPrice}`;

    // Update hidden inputs (DB)
    document.getElementById("plan_name").value = planName;
    document.getElementById("plan_price").value = planPrice;

    alert(planName + " selected!");
}

function removeFromCart(index) {
    // Remove item at index from cartItems
    cartItems.splice(index, 1);
    total = cartItems.reduce((sum, item) => sum + item.price, 0);

    renderCart();
}

function renderCart() {
    const cartItemsContainer = document.getElementById("cart-items");
    const cartTotalContainer = document.getElementById("cart-total");

    // Clear existing items
    cartItemsContainer.innerHTML = "";
    cartTotalContainer.innerHTML = "";

    if (cartItems.length === 0) {
        cartItemsContainer.innerHTML = "<p>No items in the cart.</p>";
        cartTotalContainer.innerHTML = "<strong>Total:</strong> USD 0";
        return;
    }

    // Render each item in cartItems
    cartItems.forEach((item, index) => {
        const itemElement = document.createElement("p");
        itemElement.innerHTML = `${item.name} – USD ${item.price} <button type="button" onclick="removeFromCart(${index})">Remove</button>`;
        cartItemsContainer.appendChild(itemElement);
    });

    // Update total
    cartTotalContainer.innerHTML = `<strong>Total:</strong> USD ${total}`;
}

function clearCart() {
    cartItems = [];
    total = 0;

    renderCart();

    // Clear hidden inputs
    document.getElementById("plan_name").value = "";
    document.getElementById("plan_price").value = "";
}

function updateHiddenInputs() {
    if (cartItems.length === 0) {
        document.getElementById("plan_name").value = "";
        document.getElementById("plan_price").value = "";
        return;
    }

    // Assuming only 1 item in cart for now
    const item = cartItems[0];
    document.getElementById("plan_name").value = item.name;
    document.getElementById("plan_price").value = item.price;
}

function prepareSubmit() {
    updateHiddenInputs();

    // Optionally, you can also validate or process data here before form submission
    alert("Preparing to submit: " + document.getElementById("plan_name").value);
}
