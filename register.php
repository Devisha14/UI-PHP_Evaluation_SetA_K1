<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $fname=$_POST["fname"];
    $email=$_POST["email"];
    $pass=password_hash($_POST["pass"],PASSWORD_DEFAULT);
    $phone=$_POST["phone"];
    $date_of_birth=$_POST["date_of_birth"];
    $address=$_POST["address"];
    $city=$_POST["city"];
    $account_type=$_POST["account_type"];
    $preferred_contact=$_POST["preferred_contact"];

    $sql=$conn->prepare("insert into user(fname,email,password,phone,date_of_birth,address,city,account_type,preferred_contact) values(?,?,?,?,?,?,?,?,?");
    $sql->bind_param("sssidssss",$fname,$email,$pass,$phone,$date_of_birth,$address,$city,$account_type,$preferred_contact);

    if ($sql->execute()) {
        header("Location:login.php");
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h2 class="text-center">Register Here</h2>
            <div
                class="container col-7 border shadow rounded"
            >
                <form action="" method="POST">
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="fname"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">First Name</label>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="emailHelpId"
                            placeholder="abc@mail.com"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="pass"
                            id=""
                            placeholder=""
                        />
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="phone"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Phone Number</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="date_of_birth"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Date Of Birth</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="address"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">Address</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id="formId1"
                            placeholder=""
                        />
                        <label for="formId1">City</label>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Account Type</label>
                        <select
                            class="form-select form-select-lg"
                            name="account_type"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="">Customer</option>
                            <option value="">Staff</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Preferred Contact</label>
                        <select
                            class="form-select form-select-lg"
                            name="preferred_contact"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="">Phone</option>
                            <option value="">Email</option>
                            <option value="">SMS</option>
                        </select>
                    </div>
                    <a
                        name=""
                        id=""
                        class="btn btn-primary"
                        href="#"
                        role="button"
                        >Register</a
                    >
                    
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
