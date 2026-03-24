function validateForm() {
    let name = document.querySelector("#name").value;
    let email = document.querySelector("#email").value;

    if (name === "" || email === "") {
        alert("All fields are required!");
        return false;
    }
    return true;
}