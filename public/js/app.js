console.log("App loaded!");

// Get references to the form and input elements
const form = document.querySelector("#userForm");
const firstnameInput = document.querySelector("#firstName");
const lastnameInput = document.querySelector("#lastName");
const emailInput = document.querySelector("#email");
const ageInput = document.querySelector("#age");
const searchInput = document.querySelector("#search");
const tableBody = document.querySelector("#user-table tbody");

const messageDiv = document.querySelector("#message");

const table = document.querySelector("#user-table-body");

function showMessage(message) {
    messageDiv.textContent = message;
}

// Add event listener for form submission
form.addEventListener("submit", async function (event) {
    event.preventDefault();

    console.log("Form submitted!");

    // Get the values from the form inputs
    const user = {
    firstName: firstnameInput.value,
    lastName: lastnameInput.value,
    email: emailInput.value,
    age: ageInput.value
    };

    console.log(user);
    // You can add your form submission logic here, e.g., sending data to the server or updating the table.
    // Example: Sending data to the server using fetch
    const response = await fetch("/api/users", {
    method: "POST",headers: {"Content-Type": "application/json"},
    body: JSON.stringify(user)
    });
    // Handle the response from the server
    const result = await response.json();
    if (response.ok) {
        showMessage(result.message);
    }else {
        messageDiv.textContent = "Something went wrong.";
        console.log(result);
        
    }

});

// Add event listener for search input
console.log(userForm);
console.log(firstnameInput);
console.log(lastnameInput);
console.log(emailInput);
console.log(ageInput);
console.log(searchInput);
console.log(tableBody);


async function loadUsers() {
    const response = await fetch("/api/users");
    const users = await response.json();
    renderUsers(users);
}

loadUsers();

function renderUsers(users) {

    comsole.log(users);
}
