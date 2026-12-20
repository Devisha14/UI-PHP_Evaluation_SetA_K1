<?php
include 'db.php';
session_start();

if (isset($_GET['id'])) {
    $id=$_GET['id'];
    $sql=$conn->prepare("select * from plant where id=?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $user=$sql->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $id=$_POST['id'];
    $plant_name=$_POST['plant_name'];
    $botanical_name=$_POST['botanical_name'];
    $plant_category=$_POST['plant_category'];
    $selling_price=$_POST["selling_price"];
    $quantity=$_POST['quantity'];
    $sunlight_requirement=$_POST["sunlight_requirement"];
    $watering_frequency=$_POST["watering_frequency"];
    $supplier_email=$_POST["supplier_email"];
    $added_date=$_POST["added_date"];

   $sql=$conn->prepare("update plant set plant_name=?,botanical_name=?,plant_category=?,selling_price=?,quantity=?,sunlight_requirement=?,watering_frequency=?,supplier_email=?,added_date=? where id=?");
$sql->bind_param("sssiisssdi",$plant_name,$botanical_name,$plant_category,$selling_price,$quantity,$sunlight_requirement,$watering_frequency,$supplier_email,$added_date);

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
        <link rel="stylesheet" href="edit.css">
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h2 class="text-center">Edit the details!!</h2>
            <div
                class="container col-6  border rounded shadow p-4"
            >
              <form action="" method="POST">
                <div class="form-floating m-4">
                    <input
                        type="text"
                        class="form-control"
                        name="plant_name"
                        id="formId1"
                         value="<?=$user['plant_name']?>"
                        placeholder=""
                    />
                    <label for="formId1"> Plant Name</label>
                </div>
                 <div class="form-floating m-4">
                    <input
                        type="text"
                        class="form-control"
                        name="botanical_name"
                        id="formId1"
                         value="<?=$user['botanical_name']?>"
                        placeholder=""
                    />
                    <label for="formId1"> Botanical Name</label>
                </div>
             <div class="form-floating m-4">
                    <input
                        type="text"
                        class="form-control"
                        name="plant_category"
                        id="formId1"
                         value="<?=$user['plant_name']?>"
                        placeholder=""
                    />
                    <label for="formId1"> Plant Category</label>
                </div>
                <div class="form-floating m-4">
                    <input
                        type="text"
                        class="form-control"
                        name="selling_price"
                        id="formId1"
                         value="<?=$user['selling_price']?>"
                        placeholder=""
                    />
                    <label for="formId1">Selling price</label>
                </div>
                <div class="form-floating m-4">
                    <input
                        type="text"
                        class="form-control"
                        name="plant_category"
                        id="formId1"
                         value="<?=$user['plant_category']?>"
                        placeholder=""
                    />
                    <label for="formId1"> Plant Category</label>
                </div>
                 <div class="form-floating m-4">
                    <input
                        type="text"
                        class="form-control"
                        name="quantity"
                        id="formId1"
                         value="<?=$user['quantity']?>"
                        placeholder=""
                    />
                    <label for="formId1"> Quantity</label>
                 </div>
                  <div class="form-floating m-4">
                    <input
                        type="text"
                        class="form-control"
                        name="sunlight_requirement"
                        id="formId1"
                         value="<?=$user['sunlight_requirement']?>"
                        placeholder=""
                    />
                    <label for="formId1"> Sunlight Requirement</label>
                </div>
                 <button
                    type="submit"
                    class="btn btn-primary"
                 >
                    Edit
                 </button>
                 <input type="hidden" name="id" value="<?=$user['id']?>">
                 
                 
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
