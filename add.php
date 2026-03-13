<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- title -->
    <title>Add New Student</title>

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
    <div class="container mt-5 p-4 shadow rounded-3" style="max-width: 768px;">
        <div id="top" class="d-flex flex-row align-items-center justify-content-between">
            <h1 class="fw-bold">Add New Student</h1>
            <a href="index.php" class="fa fa-times cursor-pointer"></a>
        </div>

        <form action="" class="d-flex flex-column gap-3">
            <!-- name -->
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control mt-2" placeholder="Fullname" required>
            </div>

            <!-- batch -->
             <div class="form-group">
                <label for="batch">Batch</label>
                <input type="number" min="2000" name="batch" id="batch" class="form-control mt-2" placeholder="batch" required>
             </div>

            <!-- name -->
            <div class="form-group">
                <label for="program">Program</label>
                <select name="program" id="program" class="form-select mt-2" required>
                    <option value="" selected hidden>Select Program</option>
                    <option value="bba">BBA</option>
                    <option value="bca">BCA</option>
                    <option value="bit">BIT</option>
                </select>
            </div>

            <!-- submit -->
             <button class="btn btn-primary">Add</button>
        </form>
    </div>
</body>
</html>