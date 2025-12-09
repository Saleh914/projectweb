function validateSignup() {
    let name = document.forms["signupForm"]["name"].value;
    let email = document.forms["signupForm"]["email"].value;
    let pass = document.forms["signupForm"]["pass"].value;
    let phone = document.forms["signupForm"]["phoneNo"].value;

    if (name === "" || email === "" || pass === "" || phone === "") {
        alert("Please fill all required fields.");
        return false;
    }

    return true;
}



function validateSignin() {
    let email = document.forms["signinForm"]["email"].value;
    let pass = document.forms["signinForm"]["pass"].value;

    if (email === "" || pass === "") {
        alert("Please enter your email and password.");
        return false;
    }

    return true;
}



function validateRequest() {
    let location = document.getElementById("location").value;
    let date = document.getElementById("date").value;
    let time = document.getElementById("time").value;
    let address = document.getElementById("address").value;

    if (location === "" || date === "" || time === "" || address === "") {
        alert("Please fill all the required fields.");
        return false;
    }

    window.location.href = "payment.html";
    return true; 
}



function validatePayment() {
    let iban = document.getElementById("iban").value;
    let cvv = document.getElementById("cvv").value;
    let total = document.getElementById("total").value;

    if (iban === "" || cvv === "" || total === "") {
        alert("Please complete your payment info.");
        return false;
    }

    alert("Payment successful!");
}