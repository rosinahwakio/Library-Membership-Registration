<!DOCTYPE html>
<html lang = "en">

<head>
    <meta charset = "UTF-8">
    <meta name ="viewport"
content ="width=device-width,initial - scale=1.0">
    <title> Library Membership Registration</title>

    <link rel ="stylesheet"
    href ="style.css">
</head>

<body>
    <header>
        <h1> Library Membership Registration</h1>
        <p> Join our library community and enjoy access to learning resources. </p>
    </header>

    <main>
        <section>
            <h2> Member details </h2>
            <p> Kindly complete the form below to apply for library membership. </p>

            <div id="formMessage" role ="status"
            aria-live="polite"></div>

            <form id="membershipForm" action = "register.php"
            method = "POST" >

            <div>
                <label for = "full_name"> Full Name: </label>
                <input type = "text" id = "full_name" name = "full_name" required>
            </div>
            <div>
                <label for = "email"> Email Address: </label>
                <input type = "email" id = "email" name = "email" required>
            </div>
            <div>
                <label for = "phone"> Phone Number: </label>
                <input type = "tel" id = "phone" name = "phone" required>
            </div>
            <div>
                <label for = "date_of_birth"> Date of Birth: </label>
                <input type = "date" id = "date_of_birth" name = "date_of_birth" required>
            </div>

            <div>
                <label
                for = "membership_type">Membership Type :</label>

                <select id = "membership-type"
                name = "membership_type" required>
                <option value =""> Select Membership Type </option>
                <option value ="Student"> Student </option>
                <option value ="Staff"> Staff </option>
                <option value ="Community"> Community Member </option>
                </select>
            </div>

            <div>
                <label for ="address"> Residential Address :</label>
                <textarea id = "address"
                name = "address" rows = "3" maxlength="200" required></textarea>

                <small id="addressCount">0/200 characters</small>
            </div>


            <div class="button-group">

                <button type="reset" 
            class="clear-button">
                    Clear Form
                 </button>

                <button type="submit">
                    Register Now
                </button>

            </div>

            </form>
        </section>
    </main>

    <script src ="script.js" defer></script>





</body>

</html>