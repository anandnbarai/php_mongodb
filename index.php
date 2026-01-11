<?php
include("connection.php");
require "template/header.php";

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['iPersonId'])) {
    $c1->deleteOne(['iPersonId' => $_GET['iPersonId']]);
    $_SESSION['action'] = "Group has been deleted Successfully!";
    $_SESSION['display'] = 1;
    return header('Location:./');
}

?>

<div class="col-md-3"></div>
<div class="col-md-6">
    <h4 class="text-center mb-3">PHP CRUD MongoDB <a href="add_person.php" class="float-end btn btn-success">Add Person</a>
    </h4>
    <?php
    if (isset($_SESSION['action'])) {
        echo '<div style="display:none"id="action"class="alert alert-success">' . $_SESSION['action'] . '</div>';
    }
    ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($c1->count() >= 1) {
                foreach ($c1->find() as $value) {
                    ?>
                    <tr>
                        <td><?= $value['iPersonId'] ?></td>
                        <td><?= $value['fname'] ?></td>
                        <td><?= $value['lname'] ?></td>
                        <td>
                            <a href="add_person.php?iPersonId=<?= $value['iPersonId'] ?>" class="btn btn-sm btn-warning">Update</a>
                            <a href="?action=delete&iPersonId=<?= $value['iPersonId'] ?>" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="4" class="text-center text-info">No Data Found!</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<div class="col-md-3"></div>

<?php
require './template/footer.php';
?>