<?php
session_start();
include "db.php";

$properties = $conn->query("SELECT * FROM properties WHERE status='vacant' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>House Rental System</title>
<style>
body{
    min-height:100vh;
    background-image:url('assets/bahays.jpg');
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;
}
/* NAVBAR */
.navbar{
    background:#1e1e1e;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.navbar a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    font-weight:bold;
}

/* HERO */
.hero{
    height:350px;
    background:url('assets/bahay.jpg');
    background-size:cover;
    background-position:center;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:white;
    text-shadow:1px 1px 5px black;
}
.hero h1{
    font-size:45px;
    margin-bottom:10px;
}
.hero button{
    padding:12px 20px;
    background:#3498db;
    border:none;
    color:white;
    font-size:16px;
    cursor:pointer;
}

/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    padding:40px 0;
}
h2{
    text-align:center;
    margin-bottom:30px;
}

/* PROPERTY CARDS */
.properties{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
}
.card{
    width:300px;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
.card img{
    width:100%;
    height:200px;
    object-fit:cover;
}
.card-body{
    padding:15px;
}
.card-body h3{
    margin:5px 0;
}
.card-body p{
    margin:3px 0;
}
.card-body button{
    margin-top:10px;
    padding:10px;
    width:100%;
    background:#2ecc71;
    border:none;
    color:white;
    cursor:pointer;
}

/* LOGIN POPUP */
.popup{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    justify-content:center;
    align-items:center;
}
.popup-box{
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
    width:300px;
}
.popup-box button{
    margin:5px;
    padding:10px 15px;
    cursor:pointer;
}
</style>
</head>
<body>


<div class="navbar">
    <div style="display:flex; align-items:center; gap:15px;">
        <img src="assets/logo.png" alt="Logo" style="width:80px; height:80px; border-radius:50%; object-fit:cover;">
        <h2 style="margin:0; color:white; font-size:28px;">BBBM RENTAL HOUSE</h2>
    </div>
    <div>
    <?php if(isset($_SESSION['user']) && $_SESSION['user']['role']=='tenant'){ ?>
        <a href="tenant/dashboard.php">Dashboard</a>
        <a href="auth/logout.php">Logout</a>
    <?php } else { ?>
        <a href="auth/login.php">Login</a>
        <a href="auth/register.php">Register</a>
    <?php } ?>
    </div>
</div>

<div class="hero">
<h1>Find Your Perfect Rental Home</h1>
<a href="#properties"><button>View Properties</button></a>
</div>

<div class="container" id="properties">
<h2>Available Properties</h2>
<div class="properties">
<?php
if($properties->num_rows > 0){
    while($p = $properties->fetch_assoc()){
?>
<div class="card">
    <img src="assets/uploads/<?= $p['photo'] ?>">
    <div class="card-body">
        <h3><?= $p['type'] ?></h3>
        <p><b>City:</b> <?= $p['city'] ?></p>
        <p><b>District:</b> <?= $p['district'] ?></p>
        <p><b>Rooms:</b> <?= $p['rooms'] ?></p>
        <p><b>Price:</b> ₱<?= $p['price'] ?></p>
        <button onclick="bookProperty(<?= $p['id'] ?>)">Book Property</button>
    </div>
</div>
<?php
    }
} else {
    echo "<p>No properties available</p>";
}
?>
</div>
</div>


<div class="popup" id="loginPopup">
<div class="popup-box">
<h3>Login Required</h3>
<p>Please login first to book a property.</p>
<a href="auth/login.php"><button>Login</button></a>
<a href="auth/register.php"><button>Register</button></a>
<br><br>
<button onclick="closePopup()">Close</button>
</div>
</div>

<script>
function bookProperty(id){
    <?php if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='tenant'){ ?>
        document.getElementById("loginPopup").style.display="flex";
    <?php } else { ?>
        window.location="tenant/dashboard.php?page=view_property&id="+id;
    <?php } ?>
}

function closePopup(){
    document.getElementById("loginPopup").style.display="none";
}
</script>

</body>
</html>