<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- title -->
    <title>Workshop</title>

    <!-- boostrap :: css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- bootstrap :: js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <!-- fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- css files -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <div class="container mt-5 d-flex flex-column gap-3">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="fw-bold">Students</h1>
            <a href="add.php" class="btn btn-primary" style="height: 100%;"> <i class="fa fa-plus"></i> Add New Student</a>
        </div>

        <p class="text-secondary">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Nemo sequi, quo numquam
            repellendus labore natus perferendis modi omnis iusto exercitationem adipisci possimus deserunt optio
            corrupti. Culpa ab fuga error dolore dolorum impedit, non ea nihil.</p>

        <!-- table -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Batch</th>
                    <th scope="col">Program</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- data 1 -->
                <tr>
                    <th scope="row">1</th>
                    <td>Bishal Tamang</td>
                    <td>2019</td>
                    <td>BIT</td>
                    <td>
                        <a href="detail.php">
                            <i class="fa fa-eye cursor-pointer"></i>
                        </a>

                        <a href="#">
                            <i class="fa fa-edit cursor-pointer"></i>
                        </a>

                        <a href="#">
                            <i class="fa fa-trash cursor-pointer"></i>
                        </a>
                    </td>
                </tr>

                <!-- data 2 -->
                <tr>
                    <th scope="row">2</th>
                    <td>Bigyan Shrestha</td>
                    <td>2018</td>
                    <td>BIT</td>
                    <td>
                        <a href="detail.php">
                            <i class="fa fa-eye cursor-pointer"></i>
                        </a>

                        <a href="#">
                            <i class="fa fa-edit cursor-pointer"></i>
                        </a>

                        <a href="#">
                            <i class="fa fa-trash cursor-pointer"></i>
                        </a>
                    </td>
                </tr>

                <!-- data 3 -->
                <tr>
                    <th scope="row">3</th>
                    <td>Hemant Sharma</td>
                    <td>2008</td>
                    <td>BCA</td>
                    <td>
                        <a href="detail.php">
                            <i class="fa fa-eye cursor-pointer"></i>
                        </a>

                        <a href="#">
                            <i class="fa fa-edit cursor-pointer"></i>
                        </a>

                        <a href="">
                            <i class="fa fa-trash cursor-pointer"></i>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>