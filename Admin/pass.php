<!DOCTYPE html>
<html lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Title Page</title>

    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <?php include("search.php"); ?>
    <div class="form-group input-group col-md-offset-3 col-md-4" style="float:right">
        <input type="search" name="search" id="search" class="form-control" placeholder="Search Product" onkeyup="return search()">
        <span class="input-group-addon"><i class="glyphicon glyphicon-search"></i></span>
    </div>

    <table class="table table-hover" id="display">
        <thead>
            <tr><th><h1>Login Records</h1></th></tr>
        </thead>
        <tbody>
            <?php
            require "dbcon.php";
            $sql = "SELECT * FROM login";
            $res = mysqli_query($con, $sql);
            while ($r = mysqli_fetch_array($res)) {
                echo "<tr id='t1'>";
                echo "<td>" . $r[0] . "</td>";
                echo "<td>" . $r[1] . "</td>";
                echo "<td>" . $r[2] . "</td>";
                echo "<td>
                        <a href='delpass.php?action=remove&tname=" . urlencode($r[1]) . "' class='btn btn-danger'>
                            <span class='glyphicon glyphicon-trash' aria-hidden='true'></span>
                        </a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Bootstrap JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

</body>
</html>
