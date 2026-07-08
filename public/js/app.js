console.log("App loaded!");

// Get references to the form and input elements
const form = document.querySelector("#userForm");
const firstnameInput = document.querySelector("#firstName");
const lastnameInput = document.querySelector("#lastName");
const emailInput = document.querySelector("#email");
const ageInput = document.querySelector("#age");
const searchInput = document.querySelector("#search");

const tableBody = document.querySelector("#user-table-body");
const messageDiv = document.querySelector("#message");

let editingUserId = null;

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

    users.forEach(function(user) {

        const row = document.createElement("tr");

        const firstNameCell = document.createElement("td");
        firstNameCell.textContent = user.firstName;
        const lastNameCell = document.createElement("td");
        lastNameCell.textContent = user.lastName;
        const emailCell = document.createElement("td");
        emailCell.textContent = user.email;
        const ageCell = document.createElement("td");
        ageCell.textContent = user.age;

        row.appendChild(firstNameCell);
        row.appendChild(lastNameCell);
        row.appendChild(emailCell);
        row.appendChild(ageCell);

        tableBody.appendChild(row);

        // Create action cell with Edit and Delete buttons
        const actioncell = document.createElement("td");
        const editButton = document.createElement("button");
        editButton.textContent = "Edit";
        editButton.addEventListener("click", function () {

            editingUserId = user.id;
            firstnameInput.value = user.firstName;
            lastnameInput.value = user.lastName;
            emailInput.value = user.email;
            ageInput.value = user.age;

        });
        actioncell.appendChild(editButton);
        row.appendChild(actioncell);


        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Delete";

        deleteButton.addEventListener("click", async function () {
            const confirmed = confirm(`Are you sure you want to delete this user ${user.firstName} ${user.lastName}?`);
            if (!confirmed) {
                // You can add your delete logic here, e.g., sending a DELETE request to the server.
                return;
            }
            const response = await fetch(`/api/users/${user.id}`, { method: "DELETE" });
            const result = await response.json();
            if (response.ok) {
                showMessage(result.message);
                loadUsers(); // Reload the users after deletion
            }else {
                shwMessage(result.message);
            }
        });
        actioncell.appendChild(deleteButton);
        row.appendChild(actioncell);
    });

}
