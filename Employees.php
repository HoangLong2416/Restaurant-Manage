<?php
session_start();

if(!isset($_SESSION['employees'])){
    $_SESSION['employees'] = [
        ["name"=>"Nguyen Van A","role"=>"Manager"],
        ["name"=>"Tran Thi B","role"=>"Cashier"],
    ];
}

/* ADD */
if(isset($_POST['add'])){
    $_SESSION['employees'][] = [
        "name"=>$_POST['name'],
        "role"=>$_POST['role']
    ];
}

/* DELETE */
if(isset($_GET['delete'])){
    unset($_SESSION['employees'][$_GET['delete']]);
    $_SESSION['employees'] = array_values($_SESSION['employees']);
}

/* UPDATE */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $_SESSION['employees'][$id] = [
        "name"=>$_POST['name'],
        "role"=>$_POST['role']
    ];
}

$employees = $_SESSION['employees'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Employees</title>

<style>

/* BODY */
body{
    margin:0;
    font-family:Arial;
    background:#f5f5f5;
}

/* TOPBAR */
.topbar {
    background: #fff;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #ddd;
    font-family: Arial, sans-serif;
}

.menu a {
    margin-right: 20px;
    text-decoration: none;
    color: #333;
    font-weight: bold;
    padding-bottom: 5px;
    transition: 0.3s;
}

.menu a.active {
    color: orange;
    border-bottom: 2px solid orange;
}

.menu a:hover {
    color: orange;
}

.topbar-right {
    color: #666;
    font-size: 14px;
}

/* CONTAINER */
.container{
    padding:20px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* ADD BUTTON */
.add-btn{
    background:orange;
    color:white;
    padding:8px 12px;
    border:none;
    cursor:pointer;
    border-radius:5px;
}

/* CARD */
.employee{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-top:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* ACTIONS */
.actions button, .actions a{
    margin-left:10px;
    cursor:pointer;
}

.edit{
    color:blue;
}

.delete{
    color:red;
    text-decoration:none;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:white;
    padding:20px;
    border-radius:10px;
    width:300px;
}

.modal input{
    width:100%;
    padding:8px;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="topbar">
    <div class="menu">
        <a href="tables.php">Tables</a>
        <a href="Waiting line.php">Waiting line</a>
        <a href="Revenue.php">Revenue</a>
        <a class="active">Employees</a>
    </div>

    <div>Admin</div>
</div>

<div class="container">

<div class="header">
    <h2>Employees</h2>
    <button class="add-btn" onclick="openAdd()">+ Add</button>
</div>

<!-- LIST -->
<?php foreach($employees as $index => $e): ?>
<div class="employee">

    <div>
        <b><?= $e['name'] ?></b><br>
        <span><?= $e['role'] ?></span>
    </div>

    <div class="actions">
        <button class="edit" onclick="openEdit(<?= $index ?>,'<?= $e['name'] ?>','<?= $e['role'] ?>')">Edit</button>
        <a class="delete" href="?delete=<?= $index ?>">Delete</a>
    </div>

</div>
<?php endforeach; ?>

</div>

<!-- MODAL ADD -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <form method="post">
            <h3>Add Employee</h3>
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="role" placeholder="Role" required>
            <button name="add">Save</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <form method="post">
            <h3>Edit Employee</h3>
            <input type="hidden" name="id" id="editId">
            <input type="text" name="name" id="editName">
            <input type="text" name="role" id="editRole">
            <button name="update">Update</button>
        </form>
    </div>
</div>

<script>

function openAdd(){
    document.getElementById("addModal").style.display="flex";
}

function openEdit(id,name,role){
    document.getElementById("editModal").style.display="flex";
    document.getElementById("editId").value=id;
    document.getElementById("editName").value=name;
    document.getElementById("editRole").value=role;
}

window.onclick = function(e){
    if(e.target.classList.contains("modal")){
        e.target.style.display="none";
    }
}

</script>

</body>
</html>