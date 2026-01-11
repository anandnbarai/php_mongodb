<?php
include("connection.php");
require './template/header.php';
 
$iPersonId = 0;
if (isset($_REQUEST['iPersonId'])) {
    $iPersonId = intval($_REQUEST['iPersonId']);
}

if (isset($_REQUEST['btnSubmit'])) {
    $iPersonId = $_POST['iPersonId'];
    if ($iPersonId > 0) {
        $id = $mongo->updateGroup($_POST);
    } else {
        $id = $mongo->saveGroup($_POST);
    }
    return header('Location:./');
    exit();
}

$page = 'Create';
if ($iPersonId > 0) {
    $page = 'Update';
    $result = $mongo->getPersonDataById($_GET['iPersonId']);
    if (!$result) {
        return print_r("Error 404");
    } else {
        $fname = $result['fname'];
        $lname = $result['lname'];
        $iPersonId = $result['iPersonId'];
    }
}
?>

<div class="col-md-3"></div>
<div class="col-md-6">
    <h4 class="text-center mb-3"><?= $page ?> Person<a href="index.php" class="float-end btn btn-secondary">Back</a></h4>
    <form action="" method="post">
        <div class="form-goup mb-2">
            <label for="fname">First Name</label>
            <input type="text" class="form-control" id="fname" name="fname" value="<?= $fname ?>" required autocomplete="off">
            <input type="hidden" class="form-control" id="iPersonId" name="iPersonId" value="<?= $iPersonId ?>">
        </div>
        <div class="form-goup mb-2">
            <label for="lname">Last Name</label>
            <input type="text" class="form-control" id="lname" name="lname" value="<?= $lname ?>" required autocomplete="off">
        </div>
        <button type="submit" class="btn btn-success" name="btnSubmit" id="btnSubmit"><?= $page ?></button>
    </form>
</div>
<div class="col-md-3"></div>

<?php
require './template/footer.php';
?>