const form = document.getElementById("membershipForm");
const message = document.getElementById("formMessage");
const address = document.getElementById("address");
const addressCount = document.getElementById("addressCount");

address.addEventListener("input", function (){
    addressCount.textContent = address.value.length + "/200 characters";

});

const membershipForm = document.getElementById("membershipForm");

membershipForm.addEventListener("reset", function() {

    addressCount.textContent = "0/200 characters";

});

// Validate form when user submits it
form.addEventListener("submit",function (event){

    console.log("Form submission event detected!");

    //clear any previous message
    message.textContent = "";
    message.style.color = "";

    //Get the values entered by the user
    const fullName = document.getElementById("full_name").value.trim ();
    const phone = document.getElementById("phone").value.trim ();
    const dateOfBirth = document.getElementById("date_of_birth").value;
    const residentialAddress =  address.value.trim ();

    //check that the name is not too short 
    if (fullName.length <2){
        event.preventDefault();
        message.textContent = "Please enter your full name";
        message.style.color = "red";
        return;
    }

    //check that the phone number has 10 to 15 digits
    const phoneDigits = phone.replace(/\D/g,"");

    if (phoneDigits.length <10 || phoneDigits.length >15){
        event.preventDefault();
        message.textContent = "Please enter a valid phone number.";
        message.style.color = "red";
        return;
    }

    //check that date of birth is not in the future
    const today = new Date();
    const selectedDate = new Date(dateOfBirth + "T00:00:00");

    if(selectedDate> today){
        event.preventDefault();
        message.textContent = "Date of birth cannot be in the future. Select different date";
        message.style.color = "red";
        return;
    }
    
    //Check that address is not empty
    if(residentialAddress.length <5){
        event.preventDefault();
        message.textContent = "Please enter a complete residential address.";
        message.style.color = "red";
        return;
    }

    //if everything meets the set criteria
    message.textContent = "Your details look good. Submitting your registration..."
    message.style.color = "green"

});

console.log("JavaScript is connected!");