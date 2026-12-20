<?php
include 'db.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $plant_name=$_POST['plant_name'];
    $selling_price=$_POST['selling_price'];
    $plant_category=$_POST['plant_category'];
    $quantity=$_POST['quantity'];

    $sql=$conn->prepare("insert into plant(plant_name,selling_price,plant_category,quantity,user_id)values(?,?,?,?,?)");
    $sql->bind_param("sdsii",$plant_name,$selling_price,$plant_category,$quantity,$id);

    if ($sql->execute()) {
        header("Location:dashboard.php");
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
              <h2 class="text-center my-3">Add Plant !!</h2> 
          <div
            class="container col-7 border rounded shadow p-4"
          >
            <form action="" method="POST">
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="plantname"
                        id="formId1"
                        placeholder="" Required
                    />
                    <label for="formId1">Plant Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="selling_price"
                        id="formId2"
                        placeholder="" Required
                    />
                    <label for="formId2">Selling  Price</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="plant_category"
                        id="formId3"
                        placeholder="" Required
                    />
                    <label for="formId3">Plant Category</label>
                </div>
                <div class="form-floating mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="quantity"
                        id="formId4"
                        placeholder="" Required
                    />
                    <label for="formId4">Quantity</label>
                </div>
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    ➕Add Plant
                </button>
                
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
