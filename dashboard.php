<?php
include 'db.php';
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
}
$id = $_SESSION['id'];
$sql = $conn->prepare("select * from plant where id=?");
$sql->bind_param("i", $id);
$sql->execute();

$result = $sql->get_result();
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
           <nav
            class="navbar navbar-expand-sm navbar-light bg-light"
           >
            <div class="container">
                <a class="navbar-brand" href="#">GreenLeaf</a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php" aria-current="page"
                                >Dashboard
                                <span class="visually-hidden">(current)</span></a
                            >
                            </li>
                        <li class="nav-item">
                            <a class="nav-link" href="home.php">Home</a>
                        </li>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="addPlant.php">➕Add Plant</a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link" href="logout.php">LOGOUT</a>
                        </li>
                    
                    </ul>
                    </form>
                </div>
            </div>
           </nav>
           
        </header>
        <main>
         <!-- Flexbox container for aligning the toasts -->
         <div
            aria-live="polite"
            aria-atomic="true"
            class="d-flex justify-content-center align-items-center"
            style="min-height: 200px"
         >
            <!-- Then put toasts within -->
            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <img
                        src="https://via.placeholder.com/20"
                        class="rounded me-2"
                        alt="Bootstrap"
                    />
                    <strong class="me-auto">GreenLeaf</strong>
                    <small>11 mins ago</small>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="toast"
                        aria-label="Close"
                    ></button>
                </div>
                <div class="toast-body">
                   Welcome, <?php echo $_SESSION['fname'];?>
                </div>
            </div>
         </div>
         
         <script>
            const toastEl = document.querySelector(".toast");
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
         </script>
         
       <div
        class="container col-7"
       >
        <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
            <ol class="carousel-indicators">
                <li
                    data-bs-target="#carouselId"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true"
                    aria-label="First slide"
                ></li>
                <li
                    data-bs-target="#carouselId"
                    data-bs-slide-to="1"
                    aria-label="Second slide"
                ></li>
                <li
                    data-bs-target="#carouselId"
                    data-bs-slide-to="2"
                    aria-label="Third slide"
                ></li>
            </ol>
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <h2>Indoor Plant</h2>
                    <img
                        src="https://media.istockphoto.com/id/1147472170/photo/hand-with-water-can-watering-indoor-plants-on-windowsill.jpg?s=612x612&w=0&k=20&c=ebhi3cBpN-2mdq7x2a_U1VcI6sdZ2uhJDv38Z0AJuYM="
                        class="w-100 d-block"
                        alt="First slide"
                    />
                </div>
                <div class="carousel-item">
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTo8ZTxT5Tg7CjuNzVGm7Ow8z9MhceRKYWxNsO3AicBz76hS2NpZehAgb4&s=10"
                        class="w-100 d-block"
                        alt="Second slide"
                    />
                </div>
                <div class="carousel-item">
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQByGbm89MdJjE7wGGZXN-amOccrxFE5fAXJ-5jOQfakl4Q8HOgLeBdWnNV&s=10"
                        class="w-100 d-block"
                        alt="Third slide"
                    />
                </div>
            </div>
            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselId"
                data-bs-slide="prev"
            >
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#carouselId"
                data-bs-slide="next"
            >
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        
       </div>
        <h2 class="text-center">Plant Dashboard</h2>
           <div
            class="container"
           >
           <div
            class="table-responsive"
           >
            <table
                class="table table-primary"
            >
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Plant Name</th>
                        <th scope="col">Botanical Name</th>
                        <th scope="col">Plant Category</th>
                        <th scope="col">Selling Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Sunlight Requirement</th>
                        <th scope="col">Watering Frequency</th>
                        <th scope="col">Supplier Email</th>
                        <th scope="col">Added Date</th>
                    </tr>
                     <?php while($row=$result->fetch_assoc()){?>
                </thead>
                <tbody>
                   <tr class="">
                        <td><?=$row['id']?></td>
                        <td><?=$row['plant_name']?></td>
                        <td><?=$row['botanical_name']?></td>
                         <td><?=$row['plant_category']?></td>
                          <td><?=$row['selling_price']?></td>
                            <td><?=$row['quantity']?></td>
                              <td><?=$row['sunlight_requirement']?></td>
                                <td><?=$row['watering_frequency']?></td>
                                  <td><?=$row['supplier_email']?></td>
                                    <td><?=$row['added_date']?></td>
                           <td><a
                            name="Edit"
                            id=""
                            class="btn btn-primary"
                            href="edit.php?id=<?=$row['id']?>"
                            role="button"
                            >Edit</a
                           >
                           </td>
                             <td><a
                            name="Delete"
                            id=""
                            class="btn btn-primary"
                            href="delete.php?id=<?=$row['id']?>"
                            role="button"
                            onclick="return confirm('Are you sure you want to delete this product?')"
                            >Delete</a >
                           </td>
                    </tr>
                    <?php }?>
                </tbody>
            </table>
           </div>
           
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
