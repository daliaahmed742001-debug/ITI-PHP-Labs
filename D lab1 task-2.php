<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Review Page</title>
</head>
<body class="container py-5">
<header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom bg-dark text-white rounded">
    <ul class="nav nav-pills">
        <li class="nav-item"><a href="#" class="nav-link text-white">Dashboard</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-white">Sign Up</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-white">Users</a></li>
    </ul>
</header>

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5 class="card-title">All Registered Students</h5>
        <?php
        $data_list = [
            ["name" => "mahmoud", "age" => 24],
            ["name" => "nada", "age" => 26],
            ["name" => "yara", "age" => 28],
            ["name" => "mohammed", "age" => 22],
        ];

        echo "<table class='table table-striped table-hover'>";
        $keys = array_keys($data_list[0]);
        echo "<tr>";
        foreach($keys as $k) { echo "<th>" . ucfirst($k) . "</th>"; }
        echo "</tr>";

        foreach ($data_list as $row) {
            echo "<tr>";
            $data_vals = array_values($row);
            foreach($data_vals as $v) { echo "<td>$v</td>"; }
            echo "</tr>";
        }
        echo "</table>";
        ?>
    </div>
</div>
<div class="col-lg-6 mx-auto bg-light p-5 border rounded shadow">
    <h3 class="mb-4">Create Account</h3>
    <form>
        <div class="row mb-3">
            <div class="col"><input type="text" class="form-control" placeholder="First name"></div>
            <div class="col"><input type="text" class="form-control" placeholder="Last name"></div>
        </div>
        <div class="mb-3"><input type="email" class="form-control" placeholder="Email address"></div>
        <button class="btn btn-success w-100">Sign Up Now</button>
    </form>
</div>

</body>
</html>